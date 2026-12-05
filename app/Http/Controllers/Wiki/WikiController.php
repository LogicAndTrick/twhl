<?php

namespace App\Http\Controllers\Wiki;

use App\Events\WikiRevisionCreated;
use App\Events\WikiTitleRenamed;
use App\Helpers\TypedRouting;
use App\Http\Controllers\Controller;
use App\Models\Accounts\UserSubscription;
use App\Models\Comments\Comment;
use App\Models\Wiki\WikiObject;
use App\Models\Wiki\WikiRevision;
use App\Models\Wiki\WikiRevisionBook;
use App\Models\Wiki\WikiRevisionCredit;
use App\Models\Wiki\WikiRevisionMeta;
use App\Models\Wiki\WikiType;
use App\Models\Wiki\WikiUpload;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use LogicAndTrick\WikiCodeParser\ParseResult;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

#[TypedRouting]
class WikiController extends Controller
{
    public function __construct()
    {
        $this->anonymous(['bookInfo', 'categories', 'embedInfo', 'embed', 'history', 'index', 'page', 'pages', 'uploads', 'viewRevision', 'view']);
        $this->permission(['subscribe', 'unsubscribe'], true);
        $this->permission(['create', 'createUpload'], 'WikiCreate');
        $this->permission(['edit', 'revert'], 'WikiCreate');
        $this->permission(['delete'], 'WikiAdmin');
    }

    public function getIndex(Request $request): View|RedirectResponse
    {
        return $this->getPage($request, 'Home');
    }

    // Listings

    public function getPages(): View
    {
        $revisions = WikiRevision::with(['wiki_object'])
            ->forceIndex('wiki_revisions_deleted_at_is_active_slug_index')
            ->where('wiki_revisions.is_active', '=', 1)->whereNull('wiki_revisions.deleted_at')
            ->leftJoin('wiki_objects as o', 'o.id', '=', 'wiki_revisions.object_id')
            ->where('o.type_id', '=', WikiType::PAGE)
            ->whereNull('o.deleted_at')
            ->orderBy('title')
            ->paginate(50);
        return view('wiki/list/pages', [
            'uploads' => false,
            'revisions' => $revisions
        ]);
    }

    public function getUploads(): View
    {
        $revisions = WikiRevision::with(['wiki_object'])->where('is_active', '=', 1)
            ->leftJoin('wiki_objects as o', 'o.id', '=', 'wiki_revisions.object_id')
            ->where('o.type_id', '=', WikiType::UPLOAD)
            ->whereNull('o.deleted_at')
            ->orderBy('title')
            ->paginate(50);
        return view('wiki/list/uploads', [
            'uploads' => true,
            'revisions' => $revisions
        ]);
    }

    public function getCategories(Request $request): View
    {
        $sql = 'from wiki_revision_metas as m
                inner join wiki_revisions as r on m.revision_id = r.id
                inner join wiki_objects as o on o.id = r.object_id
                where r.is_active = ? and m.key = ? and o.type_id = ?';
        $param = [true, WikiRevisionMeta::CATEGORY, WikiType::PAGE];
        $count = DB::select("select COUNT(distinct m.value) as count $sql", $param)[0]->count;

        $page = intval($request->integer('page')) ?: 1;
        $offset = ($page - 1) * 50;

        $cats = DB::select("select distinct m.value as value $sql order by m.value limit 50 offset $offset", $param);
        $categories = new LengthAwarePaginator($cats, $count, 50, $page, ['path' => Paginator::resolveCurrentPath()]);

        foreach ($cats as $c) {
            $c->title = str_replace('_', ' ', $c->value);
        }

        return view('wiki/list/categories', [
            'categories' => $categories
        ]);
    }

    public function getHistory(string $page): View
    {
        $rev = WikiRevision::where('is_active', '=', 1)->where('slug', '=', $page)->firstOrFail();
        $revisions = WikiRevision::query()->with(['user'])->where('object_id', '=', $rev->object_id)->orderBy('created_at', 'desc')->paginate(50);
        return view('wiki/list/revisions', [
            'revision' => $rev,
            'latest_revision' => $rev,
            'object' => $rev->wiki_object,
            'history' => $revisions,
            'next_id' => $revisions->items()[1]->id ?? 0
        ]);
    }

    // Page viewing

    // Page types: 1; Article; 2: Category, 3: Upload

    public function getView(int $id): RedirectResponse
    {
        $obj = WikiObject::findOrFail($id);
        $rev = WikiRevision::where('is_active', '=', 1)->where('object_id', '=', $id)->firstOrFail();
        return redirect('wiki/page/' . $rev->escaped_slug);
    }

    public function getViewRevision(int $id): RedirectResponse
    {
        $rev = WikiRevision::findOrFail($id);
        return redirect('wiki/page/' . $rev->escaped_slug);
    }

    const int MAX_COMBINED_CATEGORIES_UNAUTHENTICATED = 1;
    const int MAX_COMBINED_CATEGORIES_AUTHENTICATED = 3;

    public function getPage(Request $request, string $page, int $revision = 0): View|RedirectResponse
    {
        $rev = null;
        if (!$revision) {
            $rev = WikiRevision::with(['wiki_revision_metas', 'wiki_revision_books', 'wiki_revision_credits', 'wiki_revision_credits.user', 'wiki_object', 'user'])->where('is_active', '=', 1)->where('slug', '=', $page)->first();
            if (!$rev && !$request->input('no_redirect')) {
                // Try to find a page that had this slug but was renamed
                $redirect = WikiRevision::with(['wiki_object', 'wiki_object.current_revision'])->where('is_active', '=', 0)->where('slug', '=', $page)->first();
                if ($redirect && $redirect->wiki_object && !$redirect->wiki_object->deleted_at && $redirect->wiki_object->current_revision && $redirect->wiki_object->current_revision->is_active) {
                    $request->session()->flash('wiki.redirected', $page);
                    return redirect('wiki/page/' . $redirect->wiki_object->current_revision->escaped_slug);
                }
            }
        } else {
            $rev = WikiRevision::with(['wiki_revision_metas', 'wiki_revision_books', 'wiki_revision_credits', 'wiki_revision_credits.user', 'wiki_object', 'user'])->findOrFail($revision);
        }

        if ($rev && !$rev->wiki_object) {
            // revision exists but object has been deleted.
            return abort(404);
        }
        if ($rev && $page != $rev->slug) {
            // revision exists, but is for a different page
            return abort(404);
        }

        // A category will always have the list of pages at the bottom, even if the page doesn't exist
        $max_combined_cats = Auth::check() ? self::MAX_COMBINED_CATEGORIES_AUTHENTICATED : self::MAX_COMBINED_CATEGORIES_UNAUTHENTICATED;
        $cat_name = null;
        $cat_pages = null;
        $subcats = null;
        if (substr($page, 0, 9) == 'category:') {
            $cat_name = substr($page, 9);

            $all_cats = explode('+', $cat_name);
            if (count($all_cats) > $max_combined_cats) {
                // too many categories, reject request
                abort(422);
            }

            $version = Cache::remember('wiki/category_cache_time', now()->addDays(1), fn() => strval(microtime(true)));
            $pageNum = max(1, $request->integer('page'));
            [$cat_pages, $subcats] = Cache::remember(
                "wiki/getPage:{$pageNum}/categories:{$max_combined_cats}:{$version}/{$cat_name}",
                now()->addDays(1),
                function () use ($cat_name, $max_combined_cats) {
                    $all_cats = explode('+', $cat_name);

                    $cat_names = array_filter($all_cats, function ($c) {
                        return !Str::startsWith($c, '!');
                    });
                    $notcat_names = array_map(function ($c) {
                        return substr($c, 1);
                    }, array_filter($all_cats, function ($c) {
                        return Str::startsWith($c, '!');
                    }));

                    $cats_escaped = implode(',', array_map(function ($x) {
                        return DB::connection()->getPdo()->quote($x);
                    }, $cat_names));

                    $catpage_query = "select id as revision_id from wiki_revisions where is_active = 1";
                    foreach ($cat_names as $cat_name) {
                        $esc_name = DB::connection()->getPdo()->quote($cat_name);
                        $catpage_query .= "\n intersect \n select revision_id from wiki_revision_metas where `key` = 'c' and `value` = {$esc_name}";
                    }
                    foreach ($notcat_names as $notcat_name) {
                        $esc_name = DB::connection()->getPdo()->quote($notcat_name);
                        $catpage_query .= " \n except \n select revision_id from wiki_revision_metas where `key` = 'c' and `value` = {$esc_name}";
                    }

                    // @phpstan-ignore argument.type
                    DB::unprepared('drop temporary table if exists temp_cat_ids; create temporary table temp_cat_ids (primary key (revision_id)) ' . $catpage_query);

                    /** @var \Illuminate\Pagination\LengthAwarePaginator<int, WikiRevision> $cat_pages */
                    $cat_pages = WikiRevision::whereIsActive(true)
                        ->join('wiki_objects as o', 'o.id', '=', 'wiki_revisions.object_id')
                        ->join('temp_cat_ids as tci', 'tci.revision_id', '=', 'wiki_revisions.id')
                        ->where('o.type_id', '=', WikiType::PAGE)
                        ->orderBy('wiki_revisions.title')
                        ->select(['wiki_revisions.slug', 'wiki_revisions.title'])
                        ->paginate(250);

                    $cat_pages = [
                        array_map(fn(WikiRevision $x) => $x->toArray(), $cat_pages->items()),
                        $cat_pages->total(),
                        $cat_pages->perPage(),
                    ];

                    $subcats = count($all_cats) >= $max_combined_cats ? [] : DB::select("
                        select `value` as name, count(*) as num
                        from wiki_revision_metas as mm
                        where mm.`key` = ?
                        " . (strlen($cats_escaped) > 0 ? "and `value` not in ({$cats_escaped})" : '') . "
                        and mm.revision_id in (
                            select r.id from `wiki_revisions` as r
                            inner join wiki_objects o on r.object_id = o.id
                            where r.`is_active` = 1
                            and o.type_id = " . WikiType::PAGE . "
                            and r.id in (select revision_id from temp_cat_ids) and r.deleted_at is null
                        )
                        group by `value`
                    ", [WikiRevisionMeta::CATEGORY]);

                    $subcats = array_map(fn($x) => (array) $x, $subcats);

                    return [$cat_pages, $subcats];
                }
            );

            $cat_pages = new LengthAwarePaginator(
                array_map(fn($x) => (object) $x, $cat_pages[0]),
                $cat_pages[1],
                $cat_pages[2],
                null,
                ['path' => request()->url(), 'query' => request()->query()]
            );
            $subcats = array_map(fn($x) => (object) $x, $subcats);
        }

        $upload = null;
        if ($rev && $rev->wiki_object->type_id == WikiType::UPLOAD) {
            $upload = $rev->getUpload();
        }

        $books = [];
        if ($rev && $rev->wiki_revision_books->count() > 0) {
            $names = $rev->wiki_revision_books->map(function ($c) {
                return $c->book_name;
            })->unique()->toArray();
            $books = DB::table('wiki_revision_books as wrb')
                ->join('wiki_revisions as wr', 'wr.id', '=', 'revision_id')
                ->whereIn('book_name', $names)
                ->where('wr.is_active', '=', 1)
                ->whereNull('wr.deleted_at')
                ->select(['wrb.*', 'wr.slug', 'wr.title'])
                ->get();
        }

        $comments = [];
        $sub = null;
        $obj_sub = null;
        if ($rev) {
            $comments = Comment::with(['comment_metas', 'user'])->whereArticleType(Comment::WIKI)->whereArticleId($rev->object_id)->get();
            $sub = Comment::getSubscription(Auth::user(), Comment::WIKI, $rev->object_id, true);
            $obj_sub = UserSubscription::getSubscription(Auth::user(), UserSubscription::WIKI_REVISION, $rev->object_id, true);
        }

        $latest_rev = $rev;
        if ($rev && $rev->wiki_object->current_revision_id != $rev->id) {
            $latest_rev = $rev->wiki_object->current_revision;
            if (!$latest_rev) $latest_rev = $rev;
        }

        if (app()->isLocal() && $rev && $rev->content_html) {
            // this always trips me up because wiki urls from my backup point to the production site
            $rev->content_text = str_replace('https://twhl.info/', '/', $rev->content_text);
            $rev->content_html = str_replace('https://twhl.info/', '/', $rev->content_html);
        }

        return view('wiki/view/object', [
            'slug' => $page,
            'slug_title' => str_replace('_', ' ', $page),
            'object' => $rev ? $rev->wiki_object : null,
            'revision' => $rev,
            'latest_revision' => $latest_rev,
            'obj_subscription' => $obj_sub,
            'cat_name' => $cat_name,
            'cat_pages' => $cat_pages,
            'subcats' => $subcats,
            'upload' => $upload,
            'comments' => $comments,
            'subscription' => $sub,
            'books' => $books
        ]);
    }

    public function postSubscribe(Request $request): RedirectResponse
    {
        $id = $request->integer('id');
        $sub = UserSubscription::getSubscription(Auth::user(), UserSubscription::WIKI_REVISION, $id);
        if (!$sub) {
            $sub = UserSubscription::Create([
                'user_id' => Auth::id(),
                'article_type' => UserSubscription::WIKI_REVISION,
                'article_id' => intval($id, 10),
                'send_email' => true,
                'send_push_notification' => false
            ]);
        }
        return redirect('wiki/view/' . $id);
    }

    public function postUnsubscribe(Request $request): RedirectResponse
    {
        $id = $request->integer('id');
        $sub = UserSubscription::getSubscription(Auth::user(), UserSubscription::WIKI_REVISION, $id);
        if ($sub) {
            $sub->delete();
        }
        return redirect('wiki/view/' . $id);
    }

    public function getBookInfo(Request $request): JsonResponse
    {
        $book = $request->input('book');
        $books = DB::table('wiki_revision_books as wrb')
            ->join('wiki_revisions as wr', 'wr.id', '=', 'revision_id')
            ->where('book_name', '=', $book)
            ->where('wr.is_active', '=', 1)
            ->whereNull('wr.deleted_at')
            ->select(['wrb.*', 'wr.slug', 'wr.title'])
            ->get();
        return response()->json($books);
    }

    public function getEmbedInfo(string $id): JsonResponse
    {
        $upload = null;
        $rev = null;
        if (substr($id, 0, 4) == 'rev:') {
            $rev = WikiRevision::with(['wiki_revision_metas'])->where('id', '=', substr($id, 4))->first();
        } else if (substr($id, 0, 3) == 'id:') {
            $upload = WikiUpload::where('id', '=', substr($id, 3))->first();
            $rev = $upload ? $upload->revision : null;
        }

        if (!$rev) {
            $upload = null;
            $rev = WikiRevision::with(['wiki_revision_metas'])->where('is_active', '=', 1)->where('slug', '=', 'upload:' . $id)->first();
        }

        if ($rev && !$upload) $upload = $rev->getUpload();

        $res = [
            'exists' => !!$rev && !!$upload,
            'revision' => $rev,
            'upload' => $upload,
            'meta' => $rev ? $rev->wiki_revision_metas : null
        ];
        return response()->json($res);
    }

    public function getEmbed(string $id): BinaryFileResponse
    {
        $upload = null;
        $rev = null;
        if (substr($id, 0, 4) == 'rev:') {
            $rev = WikiRevision::with(['wiki_revision_metas'])->where('id', '=', substr($id, 4))->first();
        } else if (substr($id, 0, 3) == 'id:') {
            $upload = WikiUpload::where('id', '=', substr($id, 3))->first();
            $rev = $upload ? $upload->revision : null;
        }

        if (!$rev) {
            $upload = null;
            $rev = WikiRevision::with(['wiki_revision_metas'])->where('is_active', '=', 1)->where('slug', '=', 'upload:' . $id)->first();
        }

        if ($rev && !$upload) $upload = $rev->getUpload();

        if (!$rev || !$upload) return response()->download(public_path('images/image-not-found.png'));

        return response()->download($upload->getServerFileName(), $rev->title . '.' . $upload->extension);
    }

    // Create/Edit/Delete

    /**
     * @param \LogicAndTrick\WikiCodeParser\ParseResult $result
     * @return \App\Models\Wiki\WikiRevisionBook[]
     */
    public static function wikiBooksFromResult(\LogicAndTrick\WikiCodeParser\ParseResult $result): array
    {
        return Collection::make($result->GetMetadata())
            ->where('key', 'WikiBook')
            ->pluck('value')
            ->map(function (\LogicAndTrick\WikiCodeParser\Models\WikiRevisionBook $book, int $key) {
                return new WikiRevisionBook([
                    'book_name' => $book->BookName,
                    'chapter_name' => $book->ChapterName,
                    'chapter_number' => $book->ChapterNumber,
                    'page_number' => $book->PageNumber
                ]);
            })
            ->all();
    }
    /**
     * @param \LogicAndTrick\WikiCodeParser\ParseResult $result
     * @return \App\Models\Wiki\WikiRevisionCredit[]
     */
    public static function wikiCreditsFromResult(\LogicAndTrick\WikiCodeParser\ParseResult $result): array
    {
        return Collection::make($result->GetMetadata())
            ->where('key', 'WikiCredit')
            ->pluck('value')
            ->map(function (\LogicAndTrick\WikiCodeParser\Models\WikiRevisionCredit $credit) {
                return new WikiRevisionCredit([
                    'type' => $credit->Type,
                    'description' => $credit->Description ?? '',
                    'user_id' => $credit->UserID,
                    'name' => $credit->Name,
                    'url' => $credit->Url,
                    'wayback_url' => $credit->WaybackUrl
                ]);
            })
            ->all();
    }

    /**
     * @return WikiRevisionMeta[]
     */
    public static function wikiMetasFromResult(ParseResult $result): array
    {
        $meta = [];
        foreach ($result->GetMetadata() as $md) {
            $c = $md['key'];
            $v = $md['value'];
            if ($c == 'WikiLink') {
                $meta[] = new WikiRevisionMeta(['key' => WikiRevisionMeta::LINK, 'value' => $v]);
            } else if ($c == 'WikiUpload') {
                $meta[] = new WikiRevisionMeta(['key' => WikiRevisionMeta::LINK, 'value' => 'upload:' . $v]);
            } else if ($c == 'WikiCategory') {
                $meta[] = new WikiRevisionMeta(['key' => WikiRevisionMeta::CATEGORY, 'value' => str_replace(' ', '_', $v)]);
            }
        }
        return $meta;
    }

    /**
     * Creates a revision for the given object from the request data
     * @param WikiObject $object
     * @param WikiRevision|null $existing_revision
     * @return WikiRevision
     */
    public static function createRevision(Request $request, $object, $existing_revision = null): WikiRevision
    {
        $parse_result = bbcode_result($request->input('content_text'));

        // The title can only change for standard/upload pages
        $title = $request->input('title');
        $slug = WikiRevision::CreateSlug($request->input('title'));
        if ($object->type_id == WikiType::UPLOAD) {
            $slug = 'upload:' . $slug;
        }
        if ($object->type_id != WikiType::PAGE && $object->type_id != WikiType::UPLOAD) {
            if ($existing_revision) {
                $title = $existing_revision->title;
                $slug = $existing_revision->slug;
            }
        }

        // Create the revision
        /**
         * @var WikiRevision $revision
         */
        $revision = WikiRevision::Create([
            'object_id' => $object->id,
            'user_id' => Auth::id(),
            'slug' => $slug,
            'title' => $title,
            'content_text' => $request->input('content_text'),
            'content_html' => $parse_result->ToHtml(html_sanitise(...)),
            'content_plain' => $parse_result->ToPlainText(),
            'message' => $request->input('message') ?: ''
        ]);

        // Parse meta from the content
        $meta = WikiController::wikiMetasFromResult($parse_result);

        if ($object->type_id == WikiType::UPLOAD) {
            // Check if we need to upload a new file
            $file = $request->file('file');

            if ($file) {
                $upload = WikiUpload::Create([
                    'object_id' => $object->id,
                    'revision_id' => $revision->id,
                    'extension' => strtolower($file->getClientOriginalExtension())
                ]);

                $dir = public_path($upload->getRelativeDirectoryName());
                $name = $upload->getFileName();
                $file->move($dir, $name);
            } else {
                if (!$existing_revision) abort(404);

                $upload = $existing_revision->getUpload();
                if (!$upload) abort(404);

                $upload->update([
                    'revision_id' => $revision->id
                ]);
            }

            $file_name = $upload->getServerFileName();
            $info = getimagesize($file_name);
            $size = filesize($file_name);

            $revision->wiki_revision_metas()->saveMany([
                new WikiRevisionMeta(['key' => WikiRevisionMeta::UPLOAD_ID, 'value' => $upload->id]),
                new WikiRevisionMeta(['key' => WikiRevisionMeta::FILE_SIZE, 'value' => $size]),
                new WikiRevisionMeta(['key' => WikiRevisionMeta::IMAGE_WIDTH, 'value' => $info ? $info[0] : 0]),
                new WikiRevisionMeta(['key' => WikiRevisionMeta::IMAGE_HEIGHT, 'value' => $info ? $info[1] : 0]),
            ]);
        }

        // Save meta & update the object
        $revision->wiki_revision_metas()->saveMany($meta);
        $revision->wiki_revision_books()->saveMany(WikiController::wikiBooksFromResult($parse_result));
        $revision->wiki_revision_credits()->saveMany(WikiController::wikiCreditsFromResult($parse_result));
        DB::statement('CALL update_wiki_object(?);', [$object->id]);
        $object->touch();

        self::updateCategoryCacheTime();

        if ($existing_revision && $revision->title != $existing_revision->title) {
            event(new WikiTitleRenamed($existing_revision->title, $object, $revision));
        }

        event(new WikiRevisionCreated($revision));

        return $revision;
    }

    public function getCreate(string|null $page = null): View
    {
        return view('wiki/edit/create', [
            'slug' => $page,
            'slug_title' => str_replace('_', ' ', $page ?? '')
        ]);
    }

    public function postCreate(Request $request): RedirectResponse
    {
        Validator::extend('unique_wiki_slug', function ($attribute, $value, $parameters) {
            $s = WikiRevision::CreateSlug($value);
            $rev = WikiRevision::where('is_active', '=', 1)->where('slug', '=', $s)->first();
            return $rev == null;
        });
        Validator::extend('valid_categories', function ($attribute, $value, $parameters) {
            return !preg_match('/\[cat:[^\r\n\]]*[^a-z0-9- _\'\r\n\]][^\r\n\]]*\]/i', $value);
        });
        Validator::extend('category_name_must_exist', function ($attribute, $value, $parameters) {
            if (substr($value, 0, 9) != 'category:') return true;
            $cat_name = WikiRevision::CreateSlug(substr($value, 9));
            $meta = WikiRevisionMeta::where('key', '=', WikiRevisionMeta::CATEGORY)->where('value', '=', $cat_name)->first();
            return $meta !== null;
        });
        Validator::extend('invalid_title', function ($attribute, $value, $parameters) {
            if (WikiRevision::titleContainsDisallowedCharacters($value)) return false;
            return substr($value, 0, 7) != 'upload:';
        });
        $this->validate($request, [
            'title' => 'required|max:200|unique_wiki_slug|category_name_must_exist|invalid_title',
            'content_text' => 'required|max:65536|valid_categories',
            'message' => 'max:200'
        ], [
            'unique_wiki_slug' => 'The URL of this page is not unique, change the title to create a URL that doesn\'t already exist.',
            'valid_categories' => 'Category names must only contain letters, numbers, and spaces. Example: [cat:Name]',
            'invalid_title' => "A page title cannot start with ':upload' and cannot contain any characters: " . WikiRevision::disallowedTitleCharacters(),
            'category_name_must_exist' => 'This category name doesn\'t exist. Apply this category to at least one object before creating the category page.'
        ]);
        $type = WikiType::PAGE;
        if (substr($request->input('title'), 0, 9) == 'category:') $type = WikiType::CATEGORY;
        $object = WikiObject::Create(['type_id' => $type]);
        $revision = $this->createRevision($request, $object);
        return redirect('wiki/page/' . $revision->escaped_slug);
    }

    public function getEdit(string $page): View
    {
        $rev = WikiRevision::with(['wiki_object'])->where('is_active', '=', 1)->where('slug', '=', $page)->first();

        if (!$rev || !$rev->wiki_object || !$rev->wiki_object->canEdit()) return abort(404);

        return view('wiki/edit/page', [
            'revision' => $rev,
            'latest_revision' => $rev
        ]);
    }

    public function postEdit(Request $request): RedirectResponse
    {
        $id = $request->integer('id');
        $rev = WikiRevision::findOrFail($id);
        $obj = WikiObject::findOrFail($rev->object_id);

        if (!$obj->canEdit()) return abort(404);

        Validator::extend('unique_wiki_slug', function ($attribute, $value, $parameters) use ($obj) {
            if ($obj->type_id == WikiType::UPLOAD) {
                $value = 'upload:' . $value;
            }
            $s = WikiRevision::CreateSlug($value);
            $rev = WikiRevision::where('is_active', '=', 1)->where('slug', '=', $s)->where('object_id', '!=', $obj->id)->first();
            return $rev == null;
        });
        Validator::extend('must_change', function ($attribute, $value, $parameters) use ($rev, $obj, $request) {
            return trim($rev->content_text) != trim($request->input('content_text'))
                || trim($rev->title) != trim($request->input('title'))
                || ($obj->type_id == WikiType::UPLOAD && $request->file('file')
                    || (permission('WikiAdmin') && $obj->permission_id != $request->input('permission_id')));
        });
        Validator::extend('valid_categories', function ($attribute, $value, $parameters) {
            return !preg_match('/\[cat:[^\r\n\]]*[^a-z0-9- _\'\r\n\]][^\r\n\]]*\]/i', $value);
        });
        Validator::extend('invalid_title', function ($attribute, $value, $parameters) use ($obj) {
            if (WikiRevision::titleContainsDisallowedCharacters($value)) return false;
            return ($obj->type_id != WikiType::PAGE) ||
                (substr($value, 0, 9) != 'category:' && substr($value, 0, 7) != 'upload:');
        });
        Validator::extend('valid_extension', function ($attribute, $value, $parameters) {
            return in_array(strtolower($value->getClientOriginalExtension()), $parameters);
        });
        $max_size = 1024 * 4;
        $allowed_extensions = 'jpeg,jpg,png,gif,mp3,mp4';
        $allowed_mimes = 'image/jpeg,image/png,image/gif,audio/mpeg,audio/mp3,video/mp4,application/mp4';
        if (permission('WikiAdmin')) {
            $max_size = 1024 * 64;
            $allowed_extensions .= ',zip,rar,7z,exe,msi';
            $allowed_mimes .= ',application/zip,application/x-zip-compressed,application/x-rar-compressed,application/vnd.rar,application/x-7z-compressed,application/x-msdownload,application/x-dosexec,application/x-ole-storage';
        }
        $rules = [
            'file' => "max:$max_size|valid_extension:$allowed_extensions|mimetypes:$allowed_mimes",
            'content_text' => 'required|max:65536|must_change|valid_categories',
            'message' => 'max:200'
        ];
        if ($obj->type_id == WikiType::PAGE || $obj->type_id == WikiType::UPLOAD) {
            $rules['title'] = 'required|max:200|unique_wiki_slug|invalid_title';
        }
        $this->validate($request, $rules, [
            'must_change' => 'At least one field must be changed to apply an edit.',
            'unique_wiki_slug' => 'The URL of this page is not unique, change the title to create a URL that doesn\'t already exist.',
            'valid_categories' => 'Category names must only contain letters, numbers, and spaces. Example: [cat:Name]',
            'invalid_title' => "A page title cannot start with ':category' or ':upload' and cannot contain any characters: " . WikiRevision::disallowedTitleCharacters(),
            'valid_extension' => 'Only the following file formats are allowed: jpg, png, gif'
        ]);
        $revision = $this->createRevision($request, $obj, $rev);

        if (permission('WikiAdmin')) {
            $obj->permission_id = $request->input('permission_id');
            $obj->save();
        }

        return redirect('wiki/page/' . $revision->escaped_slug);
    }

    public function getRevert(int $id): View
    {
        $rev = WikiRevision::with(['wiki_object', 'user'])->where('is_active', '=', false)->findOrFail($id);
        $obj = $rev->wiki_object;

        if (! $obj || !$obj->canEdit()) return abort(404);

        return view('wiki/edit/revert', [
            'object' => $obj,
            'revision' => $rev,
            'latest_revision' => $rev
        ]);
    }

    public function postRevert(Request $request): RedirectResponse
    {
        $id = $request->integer('id');
        $rev = WikiRevision::with(['wiki_object', 'user'])->where('is_active', '=', false)->findOrFail($id);
        $obj = $rev->wiki_object;

        if (!$obj || !$obj->canEdit()) return abort(404);

        $this->validate($request, [
            'reason' => 'max:200'
        ]);

        $current_rev = WikiRevision::query()->where('is_active', '=', 1)->where('object_id', '=', $obj->id)->firstOrFail();
        $same_slug = WikiRevision::query()->where('is_active', '=', 1)->where('slug', '=', $rev->slug)->where('object_id', '!=', $obj->id)->first();

        // Copy the old revision and apply it over the top of the current revision
        $parse_result = bbcode_result($rev->content_text);
        $revision = WikiRevision::Create([
            'object_id' => $obj->id,
            'user_id' => Auth::id(),
            'slug' => $same_slug ? $current_rev->slug : $rev->slug,
            'title' => $same_slug ? $current_rev->title : $rev->title,
            'content_text' => $rev->content_text,
            'content_html' => $parse_result->ToHtml(html_sanitise(...)),
            'content_plain' => $parse_result->ToPlainText(),
            'message' => 'Reverting to revision #' . $rev->id .
                ($rev->message ? " ({$rev->message})" : '') .
                ($request->input('reason') ? ' - ' . $request->input('reason') : '')
        ]);
        $meta = WikiController::wikiMetasFromResult($parse_result);
        foreach ($rev->wiki_revision_metas as $m) {
            if ($m->key == WikiRevisionMeta::CATEGORY || $m->key == WikiRevisionMeta::LINK) continue;
            else $meta[] = new WikiRevisionMeta(['key' => $m->key, 'value' => $m->value]);
        }
        $revision->wiki_revision_metas()->saveMany($meta);
        $revision->wiki_revision_books()->saveMany(WikiController::wikiBooksFromResult($parse_result));
        $revision->wiki_revision_credits()->saveMany(WikiController::wikiCreditsFromResult($parse_result));
        DB::statement('CALL update_wiki_object(?);', [$obj->id]);
        $obj->touch();

        self::updateCategoryCacheTime();

        if ($revision->title != $current_rev->title) {
            event(new WikiTitleRenamed($current_rev->title, $obj, $revision));
        }

        event(new WikiRevisionCreated($revision));

        return redirect('wiki/page/' . $revision->escaped_slug);
    }

    public function getDelete(int $id): View
    {
        $obj = WikiObject::with(['current_revision'])->findOrFail($id);
        if (!$obj->canDelete()) abort(404);

        return view('wiki/edit/delete', [
            'object' => $obj,
            'revision' => $obj->current_revision,
            'latest_revision' => $obj->current_revision
        ]);
    }

    public function postDelete(Request $request): RedirectResponse
    {
        $id = $request->integer('id');
        $obj = WikiObject::findOrFail($id);
        if (!$obj->canDelete()) abort(404);

        $obj->delete();
        DB::statement('CALL update_wiki_object(?);', [$obj->id]);

        self::updateCategoryCacheTime();

        return redirect('wiki');
    }

    // Uploads

    public function getCreateUpload(string|null $name = null): View
    {
        return view('wiki/edit/create-upload', [
            'slug' => $name,
            'slug_title' => str_replace('_', ' ', $name ?? '')
        ]);
    }

    public function postCreateUpload(Request $request): RedirectResponse
    {
        Validator::extend('unique_wiki_slug', function ($attribute, $value, $parameters) {
            $s = WikiRevision::CreateSlug('upload:' . $value);
            $rev = WikiRevision::where('is_active', '=', 1)->where('slug', '=', $s)->first();
            return $rev == null;
        });
        Validator::extend('valid_categories', function ($attribute, $value, $parameters) {
            return !preg_match('/\[cat:[^\r\n\]]*[^a-z0-9- _\'\r\n\]][^\r\n\]]*\]/i', $value);
        });
        Validator::extend('valid_extension', function ($attribute, $value, $parameters) {
            return in_array(strtolower($value->getClientOriginalExtension()), $parameters);
        });

        $max_size = 1024 * 4;
        $allowed_extensions = 'jpeg,jpg,png,gif,mp3,mp4';
        $allowed_mimes = 'image/jpeg,image/png,image/gif,audio/mpeg,audio/mp3,video/mp4,application/mp4';
        if (permission('WikiAdmin')) {
            $max_size = 1024 * 64;
            $allowed_extensions .= ',zip,rar,7z,exe,msi';
            $allowed_mimes .= ',application/zip,application/x-zip-compressed,application/x-rar-compressed,application/vnd.rar,application/x-7z-compressed,application/x-msdownload,application/x-dosexec,application/x-ole-storage';
        }

        $this->validate($request, [
            'title' => 'required|max:200|unique_wiki_slug',
            'file' => "required|max:{$max_size}|valid_extension:{$allowed_extensions}|mimetypes:{$allowed_mimes}",
            'content_text' => 'required|max:65536|valid_categories',
            'message' => 'max:200'
        ], [
            'unique_wiki_slug' => 'The URL of this page is not unique, change the title to create a URL that doesn\'t already exist.',
            'valid_categories' => 'Category names must only contain letters, numbers, and spaces. Example: [cat:Name]',
            'valid_extension' => 'Only the following file formats are allowed: ' . $allowed_extensions
        ]);
        $type = WikiType::UPLOAD;
        $object = WikiObject::Create(['type_id' => $type]);
        $revision = $this->createRevision($request, $object);
        return redirect('wiki/page/' . $revision->escaped_slug);
    }

    private static function updateCategoryCacheTime(): void
    {
        Cache::put('wiki/category_cache_time', strval(microtime(true)), now()->addDays(1));
    }
}
