<?php

namespace App\Http\Controllers\Vault;

use App\Helpers\TypedRouting;
use App\Http\Controllers\Controller;
use App\Models\Comments\Comment;
use App\Models\Comments\CommentMeta;
use App\Models\Vault\VaultItem;
use App\Models\Vault\VaultItemReview;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

#[TypedRouting]
class VaultReviewController extends Controller
{
    public function __construct()
    {
        $this->permission(['create', 'edit', 'delete'], 'VaultCreate');
        $this->permission(['restore'], 'VaultAdmin');
    }

    // Create / edit

    public function getCreate(int $id): View|RedirectResponse
    {

        $existing_review = VaultItemReview::whereUserId(Auth::id())->whereItemId($id)->first();
        if ($existing_review) return redirect('vault-review/edit/' . $existing_review->id);

        $item = VaultItem::with(['user', 'vault_screenshots'])->findOrFail($id);
        if (!$item->canReview()) abort(404);

        return view('vault/review/create', [
            'item' => $item
        ]);
    }

    public function postCreate(Request $request): RedirectResponse
    {
        $existing_review = VaultItemReview::whereUserId(Auth::id())->whereItemId($request->integer('item_id'))->first();
        if ($existing_review) return redirect('vault-review/edit/' . $existing_review->id);

        $id = $request->integer('item_id');
        $item = VaultItem::findOrFail($id);
        if (!$item->canReview()) abort(404);

        $this->validate($request, [
            'item_id' => ['required', 'integer'],
            'content_text' => ['required', 'max:10000'],
            'score_architecture' => ['required', 'numeric', 'between:0,10'],
            'score_texturing' => ['required', 'numeric', 'between:0,10'],
            'score_ambience' => ['required', 'numeric', 'between:0,10'],
            'score_lighting' => ['required', 'numeric', 'between:0,10'],
            'score_gameplay' => ['required', 'numeric', 'between:0,10']
        ]);

        $review = VaultItemReview::Create([
            'item_id' => $request->integer('item_id'),
            'user_id' => Auth::id(),
            'comment_id' => null,

            'content_text' => $request->input('content_text'),
            'content_html' => bbcode($request->input('content_text')),

            'score_architecture' => $request->float('score_architecture'),
            'score_texturing' => $request->float('score_texturing'),
            'score_ambience' => $request->float('score_ambience'),
            'score_lighting' => $request->float('score_lighting'),
            'score_gameplay' => $request->float('score_gameplay')
        ]);

        // See if the user has a comment with a rating
        $existing_rating = DB::selectOne(
            'SELECT COUNT(*) as c
            FROM comment_metas AS m
            LEFT JOIN comments AS c ON c.id = m.comment_id
            WHERE article_type = ? AND article_id = ? AND user_id = ?
            AND c.deleted_at IS NULL',
            [Comment::VAULT, $review->item_id, $review->user_id]
        )->c > 0;

        // Save the placeholder comment
        $comment = Comment::Create([
            'article_type' => Comment::VAULT,
            'article_id' => $review->item_id,
            'user_id' => $review->user_id,
            'content_text' => 'Placeholder for vault item review #' . $review->id,
            'content_html' => 'Placeholder for vault item review #' . $review->id
        ]);

        // Add a star rating if there's no existing one
        $metas = [];
        if (!$existing_rating) $metas[] = new CommentMeta(['key' => CommentMeta::RATING, 'value' => $review->getStarRating()]);
        $metas[] = new CommentMeta(['key' => CommentMeta::TEMPLATE, 'value' => 'vault-item-review']);
        $metas[] = new CommentMeta(['key' => CommentMeta::TEMPLATE_ARTICLE_TYPE, 'value' => 'VaultItemReview']);
        $metas[] = new CommentMeta(['key' => CommentMeta::TEMPLATE_ARTICLE_ID, 'value' => $review->id]);
        $comment->comment_metas()->saveMany($metas);

        DB::statement('CALL update_comment_statistics(?, ?, ?);', [Comment::VAULT, $review->item_id, $comment->user_id]);

        // Update the review with the comment
        $review->update([
            'comment_id' => $comment->id
        ]);

        return redirect('vault/view/' . $review->item_id . '#comment-' . $review->comment_id);
    }

    public function getEdit(Request $request, int $id): View
    {
        $review = VaultItemReview::with(['user'])->findOrFail($id);
        if (!$review->isEditable()) abort(404);

        $item = VaultItem::with(['user', 'vault_screenshots'])->findOrFail($review->item_id);

        $content = $request->old('content_text');
        if (!$content) $content = $review->content_text;

        return view('vault/review/edit', [
            'item' => $item,
            'review' => $review,
            'content' => $content
        ]);
    }

    public function postEdit(Request $request): RedirectResponse
    {
        $review = VaultItemReview::with(['user'])->findOrFail($request->integer('id'));
        if (!$review->isEditable()) abort(404);

        $item = VaultItem::with(['user', 'vault_screenshots'])->findOrFail($review->item_id);

        $this->validate($request, [
            'id' => ['required', 'integer'],
            'content_text' => ['required', 'max:10000'],
            'score_architecture' => ['required', 'numeric', 'between:0,10'],
            'score_texturing' => ['required', 'numeric', 'between:0,10'],
            'score_ambience' => ['required', 'numeric', 'between:0,10'],
            'score_lighting' => ['required', 'numeric', 'between:0,10'],
            'score_gameplay' => ['required', 'numeric', 'between:0,10']
        ]);

        $review->update([
            'content_text' => $request->input('content_text'),
            'content_html' => bbcode($request->input('content_text')),

            'score_architecture' => $request->float('score_architecture'),
            'score_texturing' => $request->float('score_texturing'),
            'score_ambience' => $request->float('score_ambience'),
            'score_lighting' => $request->float('score_lighting'),
            'score_gameplay' => $request->float('score_gameplay')
        ]);

        // Update the comment if it has a rating
        $meta = CommentMeta::whereCommentId($review->comment_id)->whereKey(CommentMeta::RATING)->first();
        if ($meta && $review->comment) {
            $meta->update(['value' => $review->getStarRating()]);
            DB::statement('CALL update_comment_statistics(?, ?, ?);', [Comment::VAULT, $review->item_id, $review->comment->user_id]);
        }

        return redirect('vault/view/' . $review->item_id . '#comment-' . $review->comment_id);
    }

    public function getDelete(int $id): View
    {
        $review = VaultItemReview::findOrFail($id);
        if (!$review->isEditable()) abort(404);

        $item = VaultItem::with(['user', 'vault_screenshots'])->findOrFail($review->item_id);

        return view('vault/review/delete', [
            'item' => $item,
            'review' => $review
        ]);
    }

    public function postDelete(Request $request): RedirectResponse
    {
        $review = VaultItemReview::findOrFail($request->integer('id'));
        if (!$review->isEditable()) abort(404);

        $comment = $review->comment;
        if ($comment) {
            $type = $comment->article_type;
            $id = $comment->article_id;
            $user = $comment->user_id;

            $comment->delete();
            DB::statement('CALL update_comment_statistics(?, ?, ?);', [$type, $id, $user]);
        }

        $review->delete();
        return redirect('vault/view/' . $review->item_id);
    }

    // Administrative Tasks

    /*
    // not implemented
    public function getRestore(int $id)
    {
        $rev = VaultItemReview::onlyTrashed()->findOrFail($id);
        return view('vault-review/restore', [
            'review' => $rev
        ]);
    }

    public function postRestore(Request $request)
    {
        $rev = VaultItemReview::onlyTrashed()->findOrFail($request->integer('id'));
        if (!$rev->isEditable()) abort(404);
        $rev->restore();
        return redirect('vault/view/' . $rev->item_id);
    }
    */
}
