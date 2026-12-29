<?php

namespace App\Http\Controllers\Api;

use App\Events\CommentCreated;
use App\Helpers\Image;
use App\Http\Controllers\Comments\CommentController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Wiki\WikiController;
use App\Models\Accounts\Permission;
use App\Models\Accounts\User;
use App\Models\Comments\Comment;
use App\Models\Comments\CommentDetail;
use App\Models\Comments\CommentMeta;
use App\Models\Competitions\Competition;
use App\Models\Competitions\CompetitionJudgeType;
use App\Models\Competitions\CompetitionRestriction;
use App\Models\Competitions\CompetitionRestrictionGroup;
use App\Models\Competitions\CompetitionStatus;
use App\Models\Competitions\CompetitionType;
use App\Models\Engine;
use App\Models\Forums\Forum;
use App\Models\Forums\ForumPost;
use App\Models\Forums\ForumThread;
use App\Models\Game;
use App\Models\License;
use App\Models\ModelWithExtraTypeInfo;
use App\Models\Shout;
use App\Models\Vault\Motm;
use App\Models\Vault\VaultCategory;
use App\Models\Vault\VaultInclude;
use App\Models\Vault\VaultItem;
use App\Models\Vault\VaultItemReview;
use App\Models\Vault\VaultScreenshot;
use App\Models\Vault\VaultType;
use App\Models\Wiki\WikiObject;
use App\Models\Wiki\WikiPageInformation;
use App\Models\Wiki\WikiRevision;
use App\Models\Wiki\WikiRevisionBook;
use App\Models\Wiki\WikiRevisionCredit;
use App\Models\Wiki\WikiRevisionMeta;
use App\Models\Wiki\WikiType;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * @phpstan-type HttpMethod 'get'|'post'|'put'|'delete'
 * @phpstan-type ApiParameter array{
 *     type: 'string'|'integer'|'array'|'boolean',
 *     description: string,
 *     required?: bool,
 *     enum?: list<int|string>,
 *     format?: string,
 *     items?: array{type: string},
 *     file?: bool|string|list<string>
 * }
 * @phpstan-type ApiAdditionalMethod array{
 *     method: HttpMethod,
 *     operationId: string,
 *     parameters: array<string, ApiParameter>,
 *     response: array{description: string, schema: array<string, mixed>},
 *     multipart?: bool
 * }
 * @phpstan-type ApiDescriptor array{
 *     description: string,
 *     object: class-string,
 *     expand?: list<string>,
 *     methods?: list<HttpMethod>,
 *     auth?: array<HttpMethod, string>,
 *     parameters?: array<HttpMethod, array<string, ApiParameter>>,
 *     multipart?: list<HttpMethod>,
 *     object_names?: array{string, string},
 *     filter_columns?: list<string>,
 *     exact_match_columns?: list<string>,
 *     fulltext_filtering?: bool,
 *     sort_column?: string|list<string>,
 *     sort_descending?: bool,
 *     allowed_sort_columns?: list<string>,
 *     additional_methods?: array<string, ApiAdditionalMethod>,
 *     allow_unauthenticated?: bool
 * }
 * 
 * @phpstan-type SchemaType array<string, mixed>
 * @phpstan-type ObjectSchema array{
 *     type: 'object',
 *     properties: \stdClass|array<string, SchemaType>,
 *     additionalProperties?: bool,
 *     required?: list<string>
 * }
 * 
 * @phpstan-type RequestBody array{
 *     content: array<string, array{schema: ObjectSchema, encoding?: mixed}>,
 *     description: string,
 *     required: bool
 * }
 * 
 * @phpstan-type PagedResult array{items: array<int, mixed>, total: int, pages: int, page: int}
 * 
 * // arrgh there's so many, maybe you can tell I got bored partway through
 */
class ApiController extends Controller
{
    /** @var array<string, ApiDescriptor> */
    private array $descriptors = [
        'engines' => [
            'description' => 'Game Engines',
            'expand' => [],
            'methods' => ['get'],
            'auth' => [],
            'parameters' => [],
            'object' => Engine::class,
            'filter_columns' => ['name'],
            'sort_column' => 'orderindex'
        ],
        'games' => [
            'description' => 'Games',
            'expand' => ['engine'],
            'methods' => ['get'],
            'auth' => [],
            'parameters' => [
                'get' => [
                    'engine_id' => ['type' => 'integer', 'description' => 'The ID of the engine'],
                ],
            ],
            'object' => Game::class,
            'filter_columns' => ['name', 'name_variants', 'abbreviation'],
            'fulltext_filtering' => true,
            'sort_column' => 'orderindex'
        ],
        'licenses' => [
            'description' => 'Content Licenses',
            'expand' => [],
            'methods' => ['get'],
            'auth' => [],
            'object' => License::class,
            'filter_columns' => ['name'],
            'sort_column' => 'orderindex'
        ],
        'posts' => [
            'description' => 'Forum Posts',
            'expand' => ['forum', 'thread', 'user'],
            'methods' => ['get', 'post', 'put'],
            'auth' => [
                'post' => 'ForumCreate',
                'put' => 'ForumCreate'
            ],
            'parameters' => [
                'get' => [
                    'forum_id' => ['type' => 'integer', 'description' => 'The ID of the forum'],
                    'thread_id' => ['type' => 'integer', 'description' => 'The ID of the thread'],
                    'user_id' => ['type' => 'integer', 'description' => 'The ID of the user'],
                ],
                'post' => [
                    'thread_id' => ['required' => true, 'type' => 'integer', 'description' => 'The ID of the thread to post in'],
                    'content_text' => ['required' => true, 'type' => 'string', 'description' => 'The text of the forum post to create']
                ],
                'put' => [
                    'id' => ['required' => true, 'type' => 'integer', 'description' => 'The ID of the forum post to edit'],
                    'content_text' => ['required' => true, 'type' => 'string', 'description' => 'The updated text of the forum post']
                ]
            ],
            'object' => ForumPost::class,
            'filter_columns' => ['content_text'],
            'sort_column' => 'created_at',
            'additional_methods' => [
                'format' => [
                    'method' => 'post',
                    'operationId' => 'formatPost',
                    'parameters' => [
                        'field' => ['required' => false, 'type' => 'string', 'description' => 'If set, the specified field in the post body will be used instead of `text`'],
                        'text' => ['required' => true, 'type' => 'string', 'description' => 'The TWHL WikiCode text to turn into HTML']
                    ],
                    'response' => [
                        'description' => 'HTML string',
                        'schema' => [
                            'type' => 'string'
                        ]
                    ]
                ]
            ]
        ],
        'threads' => [
            'description' => 'Forum Threads',
            'expand' => ['forum', 'user', 'last_post', 'last_post.user'],
            'methods' => ['get', 'post'],
            'auth' => [
                'post' => 'ForumCreate'
            ],
            'parameters' => [
                'get' => [
                    'forum_id' => ['type' => 'integer', 'description' => 'The ID of the forum'],
                    'user_id' => ['type' => 'integer', 'description' => 'The ID of the user'],
                ],
                'post' => [
                    'forum_id' => ['required' => true, 'type' => 'integer', 'description' => 'The ID of the forum to post in'],
                    'title' => ['required' => true, 'type' => 'string', 'description' => 'The title of the thread to create'],
                    'content_text' => ['required' => true, 'type' => 'string', 'description' => 'The text of the first post in the thread']
                ]
            ],
            'object' => ForumThread::class,
            'filter_columns' => ['title'],
            'sort_column' => ['is_sticky', 'updated_at']
        ],
        'forums' => [
            'description' => 'Forums',
            'expand' => ['last_post', 'last_post.thread', 'last_post.user'],
            'methods' => ['get'],
            'auth' => [],
            'object' => Forum::class,
            'filter_columns' => ['name'],
            'sort_column' => 'order_index'
        ],
        'users' => [
            'description' => 'Users',
            'expand' => [],
            'methods' => ['get'],
            'auth' => [],
            'object' => User::class,
            'filter_columns' => ['name'],
            'sort_column' => 'id',
            'exact_match_columns' => ['name']
        ],
        'permissions' => [
            'description' => 'User Permissions',
            'expand' => [],
            'methods' => ['get'],
            'auth' => [],
            'object' => Permission::class,
            'filter_columns' => ['name'],
            'sort_column' => 'name'
        ],
        'comments' => [
            'description' => 'Comments',
            'expand' => ['comment_metas', 'user'],
            'methods' => ['get', 'post', 'put'],
            'auth' => [
                'post' => 'NewsComment, VaultComment, JournalComment, PollComment, WikiComment',
                'put' => 'NewsComment, VaultComment, JournalComment, PollComment, WikiComment'
            ],
            'parameters' => [
                'get' => [
                    'article_type' => ['type' => 'string', 'enum' => ['n', 'j', 'v', 'p', 'w'], 'description' => 'The article type ([n]ews, [j]ournal, [v]ault, [p]oll, [w]iki)'],
                    'article_id' => ['type' => 'integer', 'description' => 'The ID of the article'],
                    'user_id' => ['type' => 'integer', 'description' => 'The ID of the user'],
                ],
                'post' => [
                    'article_type' => ['required' => true, 'type' => 'string', 'enum' => ['n', 'j', 'v', 'p', 'w'], 'description' => 'The article type to add a comment to ([n]ews, [j]ournal, [v]ault, [p]oll, [w]iki)'],
                    'article_id' => ['required' => true, 'type' => 'integer', 'description' => 'The ID of the article to comment in'],
                    'content_text' => ['required' => true, 'type' => 'string', 'description' => 'The text of the comment to create'],
                    'meta_rating' => ['required' => false, 'type' => 'integer', 'description' => '[Vault only] If supported, the rating attached to the comment.'],
                ],
                'put' => [
                    'id' => ['required' => true, 'type' => 'integer', 'description' => 'The ID of the comment to edit'],
                    'content_text' => ['required' => true, 'type' => 'string', 'description' => 'The updated text of the comment'],
                    'meta_rating' => ['required' => false, 'type' => 'integer', 'description' => '[Vault only] If supported, the rating attached to the comment.'],
                ]
            ],
            'object' => CommentDetail::class,
            'filter_columns' => ['content_text'],
            'sort_column' => 'updated_at'
        ],
        'comment-metas' => [
            'description' => 'Comment Metas',
            'methods' => [],
            'object' => CommentMeta::class,
            'filter_columns' => [],
        ],
        'wiki-revisions' => [
            'description' => 'Wiki Revisions',
            'expand' => ['wiki_object', 'wiki_object.permission', 'wiki_object.current_revision', 'user', 'wiki_revision_metas'],
            'methods' => ['get', 'post', 'put'],
            'auth' => [],
            'parameters' => [
                'get' => [
                    'is_active' => ['type' => 'integer', 'enum' => [0, 1], 'description' => 'Allows to filter for only active or inactive revisions'],
                    'object_id' => ['type' => 'integer', 'description' => 'The ID of the parent wiki object'],
                    'user_id' => ['type' => 'integer', 'description' => 'The ID of the user'],
                ],
                'post' => [
                    'title' => ['required' => true, 'type' => 'string', 'description' => 'The title of the page to create'],
                    'content_text' => ['required' => true, 'type' => 'string', 'description' => 'The text of the page to create']
                ],
                'put' => [
                    'id' => ['required' => true, 'type' => 'integer', 'description' => 'The id of the revision to edit'],
                    'title' => ['required' => true, 'type' => 'string', 'description' => 'The title of the page to edit'],
                    'content_text' => ['required' => true, 'type' => 'string', 'description' => 'The new text of the page'],
                    'message' => ['required' => false, 'type' => 'string', 'description' => 'The change message']
                ]
            ],
            'object' => WikiRevision::class,
            'filter_columns' => ['title', 'content_text'],
            'sort_column' => 'title',
            'allowed_sort_columns' => ['title', 'created_at'],
            'additional_methods' => [
                'upload' => [
                    'method' => 'post',
                    'multipart' => true,
                    'operationId' => 'uploadPost',
                    'parameters' => [
                        'title' => ['required' => true, 'type' => 'string', 'description' => 'The title of the page to create'],
                        'file' => ['required' => true, 'type' => 'string', 'description' => 'The file to upload', 'file' => true],
                        'content_text' => ['required' => true, 'type' => 'string', 'description' => 'The text of the page to create']
                    ],
                    'response' => [
                        'description' => 'Revision page',
                        'schema' => [
                            '$ref' => '#/components/schemas/WikiRevision'
                        ]
                    ]
                ]
            ]
        ],
        'wiki-objects' => [
            'description' => 'Wiki Objects',
            'methods' => [],
            'object' => WikiObject::class,
            'filter_columns' => [],
            'additional_methods' => [
                'page-information' => [
                    'method' => 'post',
                    'operationId' => 'pageInformationPost',
                    'parameters' => [
                        'pages' => [
                            'required' => true,
                            'type' => 'array',
                            'items' => ['type' => 'string'],
                            'description' => 'The list of page slugs to check'
                        ],
                        'embeds' => [
                            'required' => true,
                            'type' => 'array',
                            'items' => ['type' => 'string'],
                            'description' => 'The list of embed slugs to check'
                        ]
                    ],
                    'response' => [
                        'description' => 'Page information',
                        'schema' => [
                            '$ref' => '#/components/schemas/WikiPageInformation'
                        ]
                    ]
                ]
            ],
            'allow_unauthenticated' => true
        ],
        'wiki-page-information' => [
            'description' => 'Wiki Page Information',
            'object' => WikiPageInformation::class,
        ],
        'wiki-revision-metas' => [
            'description' => 'Wiki Revision Metas',
            'expand' => [],
            'methods' => ['get'],
            'auth' => [],
            'parameters' => [
                'get' => [
                    'revision_id' => ['type' => 'integer', 'description' => 'The ID of the wiki revision'],
                    'key' => ['type' => 'string', 'enum' => ['c', 'l', 'w', 'h', 's', 'u'], 'description' => 'The metadata key ([c]ategory, [l]ink, image [w]idth, image [h]eight, file [s]ize, [u]pload id)'],
                    'value' => ['type' => 'string', 'description' => 'The metadata value']
                ]
            ],
            'object' => WikiRevisionMeta::class,
            'filter_columns' => [],
            'sort_column' => 'id',
            'allowed_sort_columns' => []
        ],
        'wiki-revision-book' => [
            'description' => 'Wiki Revision Books',
            'object' => WikiRevisionBook::class,
        ],
        'wiki-revision-credit' => [
            'description' => 'Wiki Revision Credits',
            'object' => WikiRevisionCredit::class,
        ],
        'vault-categories' => [
            'description' => 'Vault Categories',
            'expand' => [],
            'methods' => ['get'],
            'auth' => [],
            'parameters' => [],
            'object' => VaultCategory::class,
            'filter_columns' => ['name'],
            'sort_column' => 'orderindex',
            'allowed_sort_columns' => [],
            'object_names' => ['VaultCategory', 'VaultCategories']
        ],
        'vault-types' => [
            'description' => 'Vault Types',
            'expand' => [],
            'methods' => ['get'],
            'auth' => [],
            'parameters' => [],
            'object' => VaultType::class,
            'filter_columns' => ['name'],
            'sort_column' => 'orderindex',
            'allowed_sort_columns' => []
        ],
        'vault-includes' => [
            'description' => 'Vault Includes',
            'expand' => ['vault_type'],
            'methods' => ['get'],
            'auth' => [],
            'parameters' => [],
            'object' => VaultInclude::class,
            'filter_columns' => ['name'],
            'sort_column' => 'orderindex',
            'allowed_sort_columns' => []
        ],
        'vault-screenshots' => [
            'description' => 'Vault Screenshots',
            'expand' => ['vault_item'],
            'methods' => ['get'],
            'auth' => [],
            'parameters' => [
                'get' => [
                    'item_id' => ['type' => 'integer', 'description' => 'The ID of the vault item'],
                    'is_primary' => ['type' => 'integer', 'enum' => [0, 1], 'description' => 'Filter for the primary (first) screenshot']
                ]
            ],
            'object' => VaultScreenshot::class,
            'filter_columns' => [],
            'sort_column' => 'order_index',
            'allowed_sort_columns' => []
        ],
        'vault-items' => [
            'description' => 'Vault Items',
            'expand' => ['vault_screenshots', 'user', 'engine', 'game', 'license', 'vault_category', 'vault_type', 'vault_includes', 'vault_item_reviews', 'motms'],
            'methods' => ['get'],
            'auth' => [],
            'parameters' => [
                'get' => [
                    'user_id' => ['type' => 'integer', 'description' => 'The ID of the user']
                ]
            ],
            'object' => VaultItem::class,
            'filter_columns' => ['name'],
            'sort_column' => 'created_at',
            'allowed_sort_columns' => ['updated_at']
        ],
        'vault-item-review' => [
            'description' => 'Vault Item Reviews',
            'object' => VaultItemReview::class,
        ],
        'motm' => [
            'description' => 'Map of the Month',
            'object' => Motm::class,
        ],
        'competitions' => [
            'description' => 'Competitions',
            'expand' => ['status', 'type', 'judge_type'],
            'methods' => ['get'],
            'auth' => [],
            'parameters' => [
                'get' => [
                    'status_id' => ['type' => 'integer', 'description' => 'The status ID of the competition']
                ]
            ],
            'object' => Competition::class,
            'filter_columns' => ['name'],
            'sort_column' => 'created_at',
            'allowed_sort_columns' => ['updated_at', 'id']
        ],
        'competition-restriction-groups' => [
            'description' => 'Competition Restriction Groups',
            'expand' => [],
            'methods' => ['get'],
            'auth' => [],
            'parameters' => [],
            'object' => CompetitionRestrictionGroup::class,
            'filter_columns' => ['title'],
            'sort_column' => 'id',
            'allowed_sort_columns' => []
        ],
        'competition-restrictions' => [
            'description' => 'Competition Restrictions',
            'expand' => ['group'],
            'methods' => ['get'],
            'auth' => [],
            'parameters' => [
                'get' => [
                    'group_id' => ['type' => 'integer', 'description' => 'The ID of the restriction group'],
                ]
            ],
            'object' => CompetitionRestriction::class,
            'filter_columns' => ['content_text'],
            'sort_column' => 'id',
            'allowed_sort_columns' => []
        ],
        'competition-statuses' => [
            'description' => 'Competition Statuses',
            'expand' => [],
            'methods' => ['get'],
            'auth' => [],
            'parameters' => [],
            'object' => CompetitionStatus::class,
            'filter_columns' => ['name'],
            'sort_column' => 'id',
            'allowed_sort_columns' => [],
            'object_names' => ['CompetitionStatus', 'CompetitionStatuses']
        ],
        'competition-types' => [
            'description' => 'Competition Types',
            'expand' => [],
            'methods' => ['get'],
            'auth' => [],
            'parameters' => [],
            'object' => CompetitionType::class,
            'filter_columns' => ['name'],
            'sort_column' => 'id',
            'allowed_sort_columns' => []
        ],
        'competition-judge-types' => [
            'description' => 'Competition Judge Types',
            'expand' => [],
            'methods' => ['get'],
            'auth' => [],
            'parameters' => [],
            'object' => CompetitionJudgeType::class,
            'filter_columns' => ['name'],
            'sort_column' => 'id',
            'allowed_sort_columns' => []
        ],
        'shouts' => [
            'description' => 'Shouts',
            'expand' => ['user'],
            'methods' => ['get', 'post', 'put', 'delete'],
            'auth' => [
                'post' => '',
                'put' => 'ForumAdmin',
                'delete' => 'ForumAdmin'
            ],
            'parameters' => [
                'get' => [
                    'user_id' => ['type' => 'integer', 'description' => 'The ID of the user'],
                ],
                'post' => [
                    'text' => ['required' => true, 'type' => 'string', 'description' => 'The shout text']
                ],
                'put' => [
                    'id' => ['required' => true, 'type' => 'integer', 'description' => 'The ID of the shout to edit'],
                    'text' => ['required' => true, 'type' => 'string', 'description' => 'The updated text of the shout']
                ],
                'delete' => [
                    'id' => ['required' => true, 'type' => 'integer', 'description' => 'The ID of the shout to delete']
                ]
            ],
            'object' => Shout::class,
            'filter_columns' => ['content'],
            'sort_column' => 'created_at',
            'sort_descending' => true,
            'additional_methods' => [
                'from' => [
                    'method' => 'get',
                    'operationId' => 'getShoutsCreatedFrom',
                    'parameters' => [
                        'timestamp' => ['required' => false, 'type' => 'integer', 'description' => 'The timestamp to retrieve shouts posted after', 'format' => 'unixtime']
                    ],
                    'response' => [
                        'description' => 'Recent shouts',
                        'schema' => [
                            'type' => 'array',
                            'items' => [
                                '$ref' => '#/components/schemas/Shout'
                            ]
                        ]
                    ]
                ]
            ]
        ],
        'image-upload' => [
            'description' => 'Image Upload',
            'expand' => [],
            'methods' => ['post'],
            'multipart' => ['post'],
            'auth' => [],
            'parameters' => [
                'post' => [
                    'image' => ['required' => true, 'type' => 'string', 'description' => 'The image data. Maximum size: 2MB', 'file' => Image::ACCEPTED_IMAGE_TYPES]
                ]
            ],
            'object' => \stdClass::class,
            'object_names' => ['Image', 'Images'],
            'filter_columns' => [],
            'sort_column' => 'id',
            'allowed_sort_columns' => []
        ]
    ];

    const array RATE_LIMIT_HEADERS = [
        'X-RateLimit-Limit' => [
            '$ref' => '#/components/headers/RateLimitLimit'
        ],
        'X-RateLimit-Remaining' => [
            '$ref' => '#/components/headers/RateLimitRemaining'
        ],
    ];


    /**
     * Returns the OpenAPI type and format for an attribute
     * @param ModelWithExtraTypeInfo $model
     * @param string $property
     * @return SchemaType
     */
    private function getAttributeTypeInfo(ModelWithExtraTypeInfo $model, string $property): array
    {
        $type = 'string';
        $format = $model->getFormat($property);
        if ($property === 'id' || str_ends_with($property, '_id')) {
            // IDs are uint32
            $type = 'integer';
            $format ??= 'uint32';
        } else if ($model->hasCast($property, ['int', 'integer'])) {
            // Integers default to int32
            $type = 'integer';
            $format ??= 'int32';
        } else if ($model->hasCast($property, 'decimal')) {
            // Decimals are output as strings
            $type = 'string';
            $format ??= 'decimal';
        } else if ($model->hasCast($property, ['float', 'double', 'real'])) {
            $type = 'number';
            $format ??= 'double';
        } else if ($model->hasCast($property, ['bool', 'boolean'])) {
            $type = 'boolean';
        }
        $info = ['type' => $type];
        if ($format) $info['format'] = $format;
        if ($model->isNullable($property)) return ['oneOf' => [$info, ['type' => 'null']]];
        return $info;
    }

    /**
     * Returns the OpenAPI type and format for a relation, or `null` if it's not a relation
     * @param ModelWithExtraTypeInfo $model
     * @param string $property
     * @return SchemaType|null
     */
    private function getRelationTypeInfo(ModelWithExtraTypeInfo $model, string $property): ?array
    {
        if (method_exists($model, $property)) {
            $relation = $model->$property();
            if ($relation instanceof Relation) {
                $ref = '#/components/schemas/' . class_basename($relation->getRelated());
                if ($relation instanceof BelongsTo || $relation instanceof HasOne) {
                    return ['oneOf' => [['$ref' => $ref], ['type' => 'null']]];
                }
                if ($relation instanceof BelongsToMany || $relation instanceof HasMany) {
                    return [
                        'items' => ['$ref' => $ref],
                        'type' => 'array',
                    ];
                }
                // Unrecognized relation type, could be any object or array of objects
                return ['oneOf' => [['type' => 'array'], ['type' => 'null'], ['type' => 'object']]];
            }
        }
        return null;
    }

    /**
     * @param ApiDescriptor $descriptor
     * @return array{string, string}
     */
    private function objectNamesFromDescriptor(array $descriptor): array
    {
        if (isset($descriptor['object_names'])) {
            return $descriptor['object_names'];
        }

        $single = class_basename($descriptor['object']);
        $plural = "{$single}s";
        return [$single, $plural];
    }

    /**
     * @return array<string, ObjectSchema>
     */
    private function objectSchemasFromDescriptors(): array
    {
        $objectSchemas = [];

        foreach ($this->descriptors as $key => $desc) {
            $obj = new $desc['object'];
            [$name] = $this->objectNamesFromDescriptor($desc);
            $props = [];
            $required = [];
            $visible = $obj instanceof ModelWithExtraTypeInfo ? $obj->getVisible() : [];
            foreach ($visible as $prop) {
                $relInfo = $this->getRelationTypeInfo($obj, $prop);
                if ($relInfo) $props[$prop] = $relInfo;
                if (!isset($props[$prop])) {
                    $props[$prop] = $this->getAttributeTypeInfo($obj, $prop);
                    if (!$obj->isNullable($prop)) {
                        $required[] = $prop;
                    }
                }
            }
            $objectSchemas[$name] = [
                'type' => 'object',
                'properties' => count($props) == 0 ? new \stdClass() : $props,
                'additionalProperties' => false
            ];
            if ($required) {
                $objectSchemas[$name]['required'] = $required;
            }
        }

        return $objectSchemas;
    }

    /**
     * @param array<string, ApiParameter> $parameters
     * @return ObjectSchema
     */
    private function objectShemaFromParameterDescription(array $parameters): array
    {
        $required = [];

        foreach ($parameters as $key => $def) {
            if (isset($def['required']) && $def['required']) {
                $required[] = $key;
            }
            unset($parameters[$key]['required']);
            if ($this->isFileParameter($def)) {
                // Don't worry about the MIME type here, OpenAPI is just being weird.
                // If we need to specify the MIME type it goes in the request body's `encoding`.
                $parameters[$key]['contentMediaType'] = 'application/octet-stream';
            }
            unset($parameters[$key]['file']);
        }

        $result = [
            'properties' => count($parameters) === 0 ? new \stdClass() : $parameters,
            'type' => 'object'
        ];

        if (!empty($required)) {
            $result['required'] = $required;
        }

        return $result;
    }

    /**
     * @return array<string, mixed>
     */
    private function responsesFromDescriptors(): array
    {
        $responses = [];

        foreach ($this->descriptors as $key => $desc) {
            [$name, $pluralName] = $this->objectNamesFromDescriptor($desc);

            foreach ($desc['methods'] ?? [] as $method) {
                if ($method == 'get') {
                    $responseName = $this->responseName($method, $pluralName);

                    $responses[$responseName] = [
                        'description' => 'Query result',
                        'content' => [
                            'application/json' => [
                                'schema' => [
                                    'type' => 'array',
                                    'items' => [
                                        '$ref' => "#/components/schemas/$name"
                                    ]
                                ],
                            ]
                        ],
                        'headers' => self::RATE_LIMIT_HEADERS
                    ];

                    $pagedResponseName = $this->responseName($method, $pluralName, true);

                    $responses[$pagedResponseName] = [
                        'description' => 'Paged query result',
                        'content' => [
                            'application/json' => [
                                'schema' => [
                                    'properties' => [
                                        'items' => [
                                            'type' => 'array',
                                            'items' => [
                                                '$ref' => "#/components/schemas/$name",
                                            ]
                                        ],
                                        'page' => [
                                            'description' => 'The current page number',
                                            'format' => 'uint32',
                                            'type' => 'integer',
                                        ],
                                        'pages' => [
                                            'description' => 'The total number of pages',
                                            'format' => 'uint32',
                                            'type' => 'integer'
                                        ],
                                        'total' => [
                                            'description' => 'The total number of items',
                                            'format' => 'uint32',
                                            'type' => 'integer'
                                        ]
                                    ],
                                    'required' => ['items', 'page', 'pages', 'total'],
                                    'type' => 'object',
                                ],
                            ]
                        ],
                        'headers' => self::RATE_LIMIT_HEADERS
                    ];
                } else {
                    $responseName = $this->responseName($method, $name);

                    $schemaName = $name;
                    if ($method === 'delete') {
                        $schemaName = 'SuccessResult';
                    }

                    $responses[$responseName] = [
                        'description' => 'Operation successful',
                        'content' => [
                            'application/json' => [
                                'schema' => [
                                    '$ref' => "#/components/schemas/$schemaName"
                                ]
                            ]
                        ],
                        'headers' => self::RATE_LIMIT_HEADERS
                    ];
                }
            }
            foreach ($desc['additional_methods'] ?? [] as $op => $add) {
                $responseName = $this->responseName($add['operationId'], $name);

                $responses[$responseName] = [
                    'description' => $add['response']['description'],
                    'content' => [
                        'application/json' => [
                            'schema' => $add['response']['schema']
                        ]
                    ],
                    'headers' => self::RATE_LIMIT_HEADERS
                ];
            }
        }
        return $responses;
    }

    /**
     * @param ApiDescriptor $desc
     * @return array<string, mixed>
     */
    private function getPathItems(string $key, array $desc): array
    {
        $items = [];

        [$name, $pluralName] = $this->objectNamesFromDescriptor($desc);
        $filterCols = implode(', ', $desc['filter_columns'] ?? []);
        $exactMatchCols = $desc['exact_match_columns'] ?? [];

        foreach ($desc['methods'] ?? [] as $method) {
            $security = $this->securityForMethod($desc, $method);
            $params = $desc['parameters'][$method] ?? [];
            if ($method == 'get') {
                $allParameters = [
                    'count' => [
                        'default' => 10,
                        'description' => 'Maximum number of results to return. Maximum is 100, default is 10',
                        'format' => 'uint16',
                        'minimum' => 1,
                        'maximum' => 100,
                        'type' => 'integer'
                    ],
                    'filter' => [
                        'description' => 'Search string to filter results by. Filtered columns are: ' . $filterCols,
                        'type' => 'string'
                    ],
                    'id' => [
                        'description' => 'IDs of objects to return',
                        'explode' => false,
                        'items' => [
                            'format' => 'uint32',
                            'type' => 'integer'
                        ],
                        'type' => 'array',
                        'uniqueItems' => true
                    ],
                    'sort_descending' => [
                        'default' => false,
                        'description' => 'Set to true to sort in reverse order',
                        'type' => 'boolean'
                    ],
                    ...$params
                ];
                foreach ($exactMatchCols as $col) {
                    $allParameters[$col . '[]'] = [
                        'description' => "Exact case-insensitive match for the {$col} column",
                        'explode' => true,
                        'items' => [
                            'type' => 'string'
                        ],
                        'type' => 'array',
                        'uniqueItems' => true
                    ];
                }
                $responseName = $this->responseName($method, $pluralName);
                $items["/$key"]['get'] = [
                    'tags' => [$key],
                    'operationId' => "get{$pluralName}",
                    'parameters' => $this->makeParameterSet($allParameters),
                    'responses' => [
                        '200' => [
                            '$ref' => "#/components/responses/{$responseName}"
                        ]
                    ],
                    'security' => $security
                ];
                $pagedParameters = [
                    'page' => [
                        'description' => 'The page of results to return. Works alongside `count`',
                        'format' => 'uint32',
                        'type' => 'integer'
                    ],
                    ...$allParameters
                ];
                $pagedResponseName = $this->responseName($method, $pluralName, true);
                $items["/$key/paged"]['get'] = [
                    'tags' => [$key],
                    'operationId' => "get{$pluralName}Paged",
                    'parameters' => $this->makeParameterSet($pagedParameters),
                    'responses' => [
                        '200' => [
                            '$ref' => "#/components/responses/{$pagedResponseName}"
                        ]
                    ],
                    'security' => $security
                ];
                if (!empty($desc['allowed_sort_columns'])) {
                    $exp = [
                        'name' => 'sort_by',
                        'in' => 'query',
                        'schema' => [
                            'type' => 'string',
                            'enum' => $desc['allowed_sort_columns']
                        ],
                        'description' => 'The column to sort the results by'
                    ];
                    $items["/$key"]['get']['parameters'][] = $exp;
                    $items["/$key/paged"]['get']['parameters'][] = $exp;
                }
                if (!empty($desc['expand'])) {
                    $exp = [
                        'description' => 'Relations to expand.',
                        'explode' => false,
                        'in' => 'query',
                        'name' => 'expand',
                        'schema' => [
                            'items' => [
                                'enum' => $desc['expand'],
                                'type' => 'string',
                            ],
                            'type' => 'array',
                            'uniqueItems' => true
                        ],
                    ];
                    $items["/$key"]['get']['parameters'][] = $exp;
                    $items["/$key/paged"]['get']['parameters'][] = $exp;
                }
            } else {
                $op = $method;
                if ($method == 'put') $op = 'edit';
                else if ($method == 'post') $op = 'create';

                $requestBodyName = $this->requestBodyName($method, $name);
                $responseName = $this->responseName($method, $name);
                $items["/$key"][$method] = [
                    'tags' => [$key],
                    'operationId' => "{$op}{$name}",
                    'parameters' => $this->makeParameterSet([]),
                    'requestBody' => [
                        '$ref' => "#/components/requestBodies/{$requestBodyName}",
                    ],
                    'responses' => [
                        200 => [
                            '$ref' => "#/components/responses/{$responseName}"
                        ],
                        404 => [
                            '$ref' => '#/components/responses/NotFoundErrorResult'
                        ],
                        422 => [
                            '$ref' => '#/components/responses/ValidationFailedErrorResult'
                        ]
                    ],
                    'security' => $security
                ];
            }
        }

        foreach ($desc['additional_methods'] ?? [] as $op => $add) {
            $params = $add['parameters'];
            $httpMethod = $add['method'];
            $responseName = $this->responseName($add['operationId'], $name);
            $parameterSet = $this->makeParameterSet($httpMethod === 'get' ? $params : []);
            $items["/$key/$op"][$httpMethod] = [
                'tags' => [$key],
                'operationId' => $add['operationId'],
                'parameters' => $parameterSet,
                'responses' => [
                    200 => [
                        '$ref' => "#/components/responses/{$responseName}"
                    ],
                    404 => [
                        '$ref' => '#/components/responses/NotFoundErrorResult'
                    ],
                    422 => [
                        '$ref' => '#/components/responses/ValidationFailedErrorResult'
                    ]
                ],
                'security' => $this->securityForMethod($desc, $httpMethod)
            ];

            if ($httpMethod !== 'get') {
                $requestBodyName = $this->requestBodyName($add['operationId'], $name);
                $items["/$key/$op"][$httpMethod]['requestBody'] = [
                    '$ref' => "#/components/requestBodies/{$requestBodyName}"
                ];
            }
        }

        return $items;
    }

    private function operationRelatedObjectNamePrefix(string $operationName, bool $paged, string|null $objectName): string
    {
        $op = $operationName;
        if ($operationName === 'put') {
            $op = 'edit';
        } else if ($operationName === 'post') {
            $op = 'create';
        } else if ($operationName !== 'delete' && $operationName !== 'get') {
            $objectName = '';
        }
        $op = str_replace("-", "", ucwords($op, "-"));
        $result = "{$op}{$objectName}";
        if ($paged && $objectName) {
            $result .= 'Paged';
        }
        return $result;
    }

    private function requestBodyName(string $operationName, string|null $objectName): string
    {
        $prefix = $this->operationRelatedObjectNamePrefix($operationName, false, $objectName);
        return "{$prefix}Body";
    }

    private function responseName(string $operationName, string|null $objectName, bool $paged = false): string
    {
        $prefix = $this->operationRelatedObjectNamePrefix($operationName, $paged, $objectName);
        return "{$prefix}Result";
    }

    /**
     * @param ApiParameter $def
     * @return bool
     */
    private function isFileParameter(array $def): bool
    {
        $file = $def['file'] ?? false;
        return $file !== false;
    }

    /**
     * @param array<string, ApiParameter> $params
     * @param bool $multipart
     * @return RequestBody
     */
    private function makeRequestBodyObject(array $params, bool $multipart): array
    {
        $bodyRequired = array_any($params, fn($p) => $p['required'] ?? false);
        $mediaType = $multipart ? 'multipart/form-data' : 'application/json';
        $content = [
            'schema' => $this->objectShemaFromParameterDescription($params)
        ];

        if ($multipart) {
            // Set MIME types for file parameters
            $encoding = [];
            foreach ($params as $key => $def) {
                $file = $def['file'] ?? null;
                if (is_array($file)) {
                    $encoding[$key] = ['contentType' => implode(', ', $file)];
                } else if (is_string($file)) {
                    $encoding[$key] = ['contentType' => $file];
                }
            }
            if ($encoding) {
                $content['encoding'] = $encoding;
            }
        }

        return [
            'content' => [
                $mediaType => $content
            ],
            'description' => "Posted data",
            'required' => $bodyRequired
        ];
    }

    /**
     * @return array<string, RequestBody>
     */
    private function getRequestBodies(): array
    {
        $requestBodies = [];
        foreach ($this->descriptors as $key => $desc) {
            [$name] = $this->objectNamesFromDescriptor($desc);

            foreach (($desc['methods'] ?? []) as $method) {
                if ($method === 'get') {
                    continue;
                }

                $params = $desc['parameters'][$method] ?? [];
                $multipart = in_array($method, $desc['multipart'] ?? [], true);
                $requestBodyName = $this->requestBodyName($method, $name);
                $requestBodies[$requestBodyName] = $this->makeRequestBodyObject($params, $multipart);
            }

            foreach (($desc['additional_methods'] ?? []) as $op => $add) {
                if ($add['method'] === 'get') {
                    continue;
                }

                $params = $add['parameters'];
                $requestBodyName = $this->requestBodyName($add['operationId'], $name);
                $requestBodies[$requestBodyName] = $this->makeRequestBodyObject($params, $add['multipart'] ?? false);
            }
        }

        ksort($requestBodies);
        return $requestBodies;
    }

    /**
     * @param array<string, ApiParameter> $params
     * @return list<array<string, mixed>>
     */
    private function makeParameterSet(array $params): array
    {
        $parameterSet = [];
        foreach ($params as $parameterName => $p) {
            $p['in'] = 'query';
            $p['name'] = $parameterName;
            $p['schema'] = [];
            foreach (array_intersect_key($p, array_flip(['default', 'enum', 'format', 'items', 'maximum', 'minimum', 'type', 'uniqueItems'])) as $typePropertyKey => $typePropertyValue) {
                $p['schema'][$typePropertyKey] = $typePropertyValue;
                unset($p[$typePropertyKey]);
            }
            $parameterSet[] = $p;
        }
        return $parameterSet;
    }

    public function getIndex(): \Illuminate\Http\JsonResponse
    {
        $api_desc = [];
        $tags = [];
        foreach ($this->descriptors as $key => $desc) {
            $items = $this->getPathItems($key, $desc);
            foreach ($items as $path => $item) $api_desc[$path] = $item;
            $tags[] = ['name' => $key, 'description' => $desc['description']];
        }
        $openapi = [
            'components' => [
                'headers' => [
                    'RateLimitLimit' => [
                        'description' => 'The number of allowed requests in a time window',
                        'schema' => [
                            'format' => 'uint16',
                            'type' => 'integer'
                        ]
                    ],
                    'RateLimitRemaining' => [
                        'description' => 'The number of allowed requests in the current time window',
                        'schema' => [
                            'format' => 'uint16',
                            'type' => 'integer'
                        ]
                    ]
                ],
                'requestBodies' => $this->getRequestBodies(),
                'responses' => [
                    ...$this->responsesFromDescriptors(),
                    # 401
                    'UnauthorizedErrorResult' => [
                        'content' => [
                            'application/json' => [
                                'schema' => [
                                    '$ref' => '#/components/schemas/ErrorDescription'
                                ]
                            ]
                        ],
                        'description' => 'Unauthorized. You either lack permission, or your API key is invalid, or you did not provide an API key',
                        'headers' => self::RATE_LIMIT_HEADERS
                    ],
                    # 404
                    'NotFoundErrorResult' => [
                        'content' => [
                            'application/json' => [
                                'schema' => [
                                    '$ref' => '#/components/schemas/ErrorDescription'
                                ]
                            ]
                        ],
                        'description' => 'Resource not found or insufficient permissions',
                        'headers' => self::RATE_LIMIT_HEADERS
                    ],
                    # 422
                    'ValidationFailedErrorResult' => [
                        'content' => [
                            'application/json' => [
                                'schema' => [
                                    '$ref' => '#/components/schemas/ErrorDescription'
                                ]
                            ]
                        ],
                        'description' => 'Validation failed',
                        'headers' => self::RATE_LIMIT_HEADERS
                    ],
                    # 429 - Too Many Requests. Any endpoint can return this response
                    'TooManyErrorResult' => [
                        'content' => [
                            'text/html' => new \stdClass()
                        ],
                        'description' => 'Response you get if you send too many requests in a short amount of time',
                        'headers' => [
                            ...self::RATE_LIMIT_HEADERS,
                            'Retry-After' => [
                                'description' => 'Seconds until you will be allowed to send requests again',
                                'schema' => [
                                    'format' => 'uint16',
                                    'type' => 'integer'
                                ]
                            ],
                            'X-RateLimit-Reset' => [
                                'description' => 'The time as a UNIX timestamp when you will be allowed to send requests again',
                                'schema' => [
                                    'format' => 'unixtime',
                                    'type' => 'integer'
                                ]
                            ]
                        ]
                    ]
                ],
                'schemas' => [
                    'ErrorDescription' => [
                        'properties' => [
                            'message' => [
                                'type' => 'string'
                            ]
                        ],
                        'required' => ['message'],
                        'type' => 'object'
                    ],
                    'SuccessResult' => [ // For successful DELETEs
                        'properties' => [
                            'success' => [
                                //'const' => true, // TODO: Uncomment this when openapi-generator supports non-string `const`
                                'type' => 'boolean'
                            ]
                        ],
                        'required' => ['success'],
                        'type' => 'object'
                    ],
                    ...$this->objectSchemasFromDescriptors()
                ],
                'securitySchemes' => [
                    'httpBearerToken' => [
                        "scheme" => "bearer",
                        "type" => "http"
                    ]
                ]
            ],
            'externalDocs' => [
                'url' => asset('/wiki/page/TWHL_API_Documentation'),
                'description' => 'Usage instructions in TWHL\'s wiki.'
            ],
            'info' => [
                'title' => 'TWHL JSON API',
                'description' => 'An unnecessarily feature-complete JSON API for TWHL.',
                'termsOfService' => asset('/wiki/page/TWHL:_Terms_of_Service'),
                'contact' => [
                    'name' => 'TWHL Staff',
                    'url' => asset('/forum/view/meta')
                ],
                'license' => [
                    'name' => 'MIT',
                    'url' => 'https://opensource.org/license/MIT'
                ],
                'version' => 'latest'
            ],
            'openapi' => '3.1.2',
            'paths' => $api_desc,
            'security' => [
                new \stdClass(), // Security token is optional
                [
                    'httpBearerToken' => []
                ]
            ],
            'servers' => [
                [
                    'url' => asset('/api')
                ]
            ],
            'tags' => $tags
        ];
        return response()->json($openapi, 200, [], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }

    /**
     * @param ApiDescriptor $desc
     * @param string $method
     * @return list<mixed>
     */
    public function securityForMethod(array $desc, string $method): array
    {
        $security = [['httpBearerToken' => []]];
        if (!$this->methodRequiresAuthentication($desc, $method)) {
            // Unauthenticated access is accepted, too
            $security[] = new \stdClass();
        }
        return $security;
    }

    /**
     * @param ApiDescriptor $desc
     */
    public function methodRequiresAuthentication(array $desc, string $method): bool
    {
        $allowUnauthenticatedFlag = $desc['allow_unauthenticated'] ?? false;
        return $method !== 'get' && !$allowUnauthenticatedFlag;
    }

    public function missingMethod(mixed $parameters = []): JsonResponse
    {
        if (!is_array($parameters)) {
            $parameters = explode('/', $parameters);
        }
        $request = Request::instance();
        if (count($parameters) > 0 && isset($this->descriptors[$parameters[0]])) {
            $desc = $this->descriptors[$parameters[0]];

            $key = str_replace('-', '_', strtolower(implode('_', $parameters)));
            $method = strtolower($request->getMethod());
            $operation = "{$method}_{$key}";

            $additionalMethod = count($parameters) === 2 ? ($desc['additional_methods'][$parameters[1]]['method'] ?? null) : null;
            $allowedMethods = array_merge(
                $desc['methods'] ?? [],
                $additionalMethod ? [$additionalMethod] : []
            );

            if ($this->methodRequiresAuthentication($desc, $method) && !permission(true)) {
                return response()->json([
                    'message' => 'Unauthorised'
                ])->setStatusCode(401);
            } else if (!in_array($method, $allowedMethods, true)) {
                // Also Failure
            } else if (method_exists($this, $operation)) {
                try {
                    $result = $this->$operation();
                    return response()->json($result);
                } catch (ValidationException $ex) {
                    return response()->json($ex->validator->errors())->setStatusCode(422);
                } catch (\Exception $ex) {
                    return response()->json([
                        'message' => 'Object not found.'
                    ])->setStatusCode(404);
                }
            } else if ($method == 'get') {
                $modelClass = $desc['object'];
                /** @var \Illuminate\Database\Eloquent\Builder<\Illuminate\Database\Eloquent\Model> $q */
                $q = $modelClass::query();

                if (isset($desc['expand'])) {
                    $exp = explode(',', Request::input('expand'));
                    foreach ($exp as $e) {
                        if (array_search($e, $desc['expand']) !== false) $q->with($e);
                    }
                }

                if (isset($desc['parameters']['get'])) {
                    foreach ($desc['parameters']['get'] as $name => $par) {
                        $req = Request::input($name);
                        if ($req !== null) {
                            $q->where($name, '=', $req);
                        }
                    }
                }

                $sort = $desc['sort_column'] ?? [];
                if (!is_array($sort)) $sort = [$sort];
                $sort_by_specified = false;
                $s = Request::input('sort_by');
                if ($s && isset($desc['allowed_sort_columns']) && array_search($s, $desc['allowed_sort_columns']) !== false) {
                    if (!is_array($s)) $s = [$s];
                    $s = array_filter($s, fn($x) => is_string($x));
                    $sort = array_merge($s, $sort);
                    $sort_by_specified = true;
                }

                $sort_desc = isset($desc['sort_descending']) ? $desc['sort_descending'] : false;
                if (Request::input('sort_descending') === 'true') $sort_desc = true;
                else if (Request::input('sort_descending') === 'false') $sort_desc = false;

                $filtered = $this->filter($q, $desc['filter_columns'] ?? [], $desc['exact_match_columns'] ?? [], array_values($sort), $sort_desc, $desc['fulltext_filtering'] ?? false, $sort_by_specified);
                $array = $this->toArray($filtered, count($parameters) < 2 || $parameters[1] != 'paged');
                return response()->json($array);
            }
        }
        return response()->json([
            'message' => 'Method not found.'
        ])->setStatusCode(404);
    }

    /**
     * @template TModel of \Illuminate\Database\Eloquent\Model
     * @param Builder<TModel> $query
     * @param list<string> $filter_cols
     * @param list<string> $exact_match_cols
     * @param list<string> $sort_cols
     * @param bool $sort_desc
     * @param bool $fulltext_filtering
     * @param bool $sort_by_specified
     * @return Builder<TModel>
     */
    private function filter(Builder $query, array $filter_cols, array $exact_match_cols, array $sort_cols, bool $sort_desc, bool $fulltext_filtering, bool $sort_by_specified): Builder
    {
        $ids = Request::input('id');
        if ($ids) {
            $ids = array_filter(array_map(function ($x) {
                return intval($x);
            }, explode(',', $ids)), function ($x) {
                return $x > 0;
            });
            $ids = array_slice($ids, 0, 100);
            if ($ids) $query = $query->whereIn('id', $ids);
        }

        foreach ($exact_match_cols as $col) {
            $val = Request::input($col);
            if ($val !== null && is_array($val) && count($val) > 0 && array_all($val, fn($x) => is_string($x))) {
                $val = array_slice($val, 0, 100);
                $query = $query->whereIn($col, $val);
            }
        }

        if (count($sort_cols) == 0) $sort_cols = $filter_cols;

        $filter = Request::input('filter');
        $fulltext_match = '';
        if (!empty($filter) && $fulltext_filtering) {
            /** @var literal-string&non-falsy-string $fulltext_match */
            $fulltext_match = 'MATCH (' . implode(',', $filter_cols) . ') AGAINST (?)';
            $fulltext_sort_dir = $sort_desc ? '' : ' desc'; // Reversed as MATCH() returns higher values for better matches
            if (!$sort_by_specified) $query = $query->orderByRaw($fulltext_match . $fulltext_sort_dir, [$filter]);
        }
        foreach ($sort_cols as $v) {
            $query = $query->orderBy($v, $sort_desc ? 'desc' : 'asc');
        }

        if (empty($filter)) return $query;
        $filter .= '%';
        $args = [];
        $sql = '1 != 1';
        for ($i = 0; $i < count($filter_cols); $i++) {
            $col = $filter_cols[$i];
            $sql .= " or $col like ?";
            $args[] = $filter;
        }
        /** @var literal-string $whereRawSql */
        $whereRawSql = "($sql)";
        $query = $query->whereRaw($whereRawSql, $args);
        if ($fulltext_filtering) $query = $query->orWhereRaw($fulltext_match, [$filter]);
        return $query;
    }

    /**
     * @template TModel of \Illuminate\Database\Eloquent\Model
     * @param Builder<TModel> $query
     * @param bool $force_plain
     * @return array<int, mixed>|PagedResult
     */
    private function toArray(Builder $query, bool $force_plain = false): array
    {
        $page = Request::input('page');
        if (!$page) $page = 1;

        $count = intval(Request::input('count'));
        if (!$count || $count < 1 || $count > 100) $count = 10;

        $plain = $force_plain;

        $total = $query->getQuery()->getCountForPagination();

        $pages = (int) ceil($total / $count);
        if ($page == 'last' || $page > $pages) $page = $pages;
        else if ($page < 1) $page = 1;
        else $page = intval($page);

        $items = $query->skip(($page - 1) * $count)->take($count)->get();

        if ($plain) return $items->values()->toArray();
        return [
            'items' => $items->values()->toArray(),
            'total' => $total,
            'pages' => $pages,
            'page' => $page
        ];
    }

    // Post/put

    private function post_posts(): ForumPost
    {
        if (!permission('ForumCreate')) throw new \Exception();

        $id = Request::integer('thread_id');
        $thread = ForumThread::findOrFail($id);
        if (!$thread->isPostable()) throw new \Exception();

        $this->validate(Request::instance(), [
            'content_text' => 'required|max:10000'
        ]);
        $post = ForumPost::Create([
            'thread_id' => Request::input('thread_id'),
            'forum_id' => $thread->forum_id,
            'user_id' => Auth::id(),
            'content_text' => Request::input('content_text'),
            'content_html' => bbcode(Request::input('content_text')),
        ]);
        return $post;
    }

    private function put_posts(): ForumPost
    {
        if (!permission('ForumCreate')) throw new \Exception();

        $id = Request::integer('id');
        $post = ForumPost::findOrFail($id);
        $thread = ForumThread::findOrFail($post->thread_id);
        $forum = Forum::findOrFail($thread->forum_id);
        if (!$post->isEditable($thread)) throw new \Exception;

        $this->validate(Request::instance(), [
            'content_text' => 'required|max:10000'
        ]);
        $post->update([
            'content_text' => Request::input('content_text'),
            'content_html' => bbcode(Request::input('content_text')),
        ]);
        return $post;
    }

    private function post_posts_format(): string
    {
        $field = Request::input('field') ?: 'text';
        $text = Request::input($field) ?: '';
        return bbcode($text);
    }

    private function post_threads(): ForumThread|null
    {
        if (!permission('ForumCreate')) throw new \Exception();

        $id = Request::integer('forum_id');
        $forum = Forum::where('id', '=', $id)->firstOrFail();
        $this->validate(Request::instance(), [
            'title' => 'required|max:200',
            'content_text' => 'required|max:10000'
        ]);
        $thread = ForumThread::Create([
            'forum_id' => $id,
            'user_id' => Auth::id(),
            'title' => Request::input('title'),
            'is_open' => true
        ]);
        $post = ForumPost::Create([
            'thread_id' => $thread->id,
            'forum_id' => $id,
            'user_id' => Auth::id(),
            'content_text' => Request::input('content_text'),
            'content_html' => bbcode(Request::input('content_text')),
        ]);
        return $thread->fresh();
    }

    private function post_comments(): Comment
    {
        $comment_config = CommentController::$comment_config;
        $type = Request::input('article_type');
        $id = intval(Request::input('article_id'));

        if (!array_key_exists($type, $comment_config)) throw new \Exception();
        $config = $comment_config[$type];

        if (!permission($config['auth_create'])) throw new \Exception();

        $this->validate(Request::instance(), [
            'content_text' => 'required|max:10000'
        ]);

        $modelClass = $config['model'];
        /** @var \App\Models\News|\App\Models\Journal|\App\Models\Vault\VaultItem|\App\Models\Polls\Poll|\App\Models\Wiki\WikiObject $article */
        $article = $modelClass::findOrFail($id);
        if (!permission('Admin') && $article->commentsIsLocked()) throw new \Exception();

        $comment = Comment::Create([
            'article_type' => $type,
            'article_id' => $id,
            'user_id' => Auth::id(),
            'content_text' => Request::input('content_text'),
            'content_html' => bbcode(Request::input('content_text')),
        ]);
        if (array_key_exists('meta', $config)) {
            $metas = [];
            foreach ($config['meta'] as $key => $meta) {
                if (!$article->commentsCanAddMeta($key)) continue;
                $val = strval(Request::input($meta['key']));
                if ($val && preg_match($meta['valid'], $val)) {
                    $metas[] = new CommentMeta(['key' => $key, 'value' => $val]);
                    if (isset($meta['one_per_user']) && $meta['one_per_user']) {
                        DB::statement(
                            'DELETE m FROM comment_metas AS m
                            LEFT JOIN comments AS c ON c.id = m.comment_id
                            WHERE c.article_type = ? AND c.article_id = ? AND c.user_id = ? AND m.key = ?',
                            [$type, $id, $comment->user_id, $key]
                        );
                    }
                }
            }
            $comment->comment_metas()->saveMany($metas);
        }
        DB::statement('CALL update_comment_statistics(?, ?, ?);', [$type, $id, $comment->user_id]);
        event(new CommentCreated($comment));
        return $comment;
    }

    private function put_comments(): Comment
    {
        $comment_config = CommentController::$comment_config;

        $comment_id = intval(Request::input('id'));
        $comment = Comment::findOrFail($comment_id);
        if (!$comment->isEditable()) throw new \Exception();

        $type = $comment->article_type;
        $id = $comment->article_id;

        if (!array_key_exists($type, $comment_config)) throw new \Exception();
        $config = $comment_config[$type];

        if (!permission($config['auth_create'])) throw new \Exception();

        $this->validate(Request::instance(), [
            'content_text' => 'required|max:10000'
        ]);

        $modelClass = $config['model'];
        /** @var \App\Models\News|\App\Models\Journal|\App\Models\Vault\VaultItem|\App\Models\Polls\Poll|\App\Models\Wiki\WikiObject $article */
        $article = $modelClass::findOrFail($id);
        $comment->update([
            'content_text' => Request::input('content_text'),
            'content_html' => bbcode(Request::input('content_text')),
        ]);

        DB::statement('DELETE FROM comment_metas WHERE comment_id = ?', [$comment->id]);
        if (array_key_exists('meta', $config)) {
            $metas = [];
            foreach ($config['meta'] as $key => $meta) {
                if (!$article->commentsCanAddMeta($key)) continue;
                $val = strval(Request::input($meta['key']));
                if ($val && preg_match($meta['valid'], $val)) {
                    $metas[] = new CommentMeta(['key' => $key, 'value' => $val]);
                    if (isset($meta['one_per_user']) && $meta['one_per_user']) {
                        DB::statement(
                            'DELETE m FROM comment_metas AS m
                            LEFT JOIN comments AS c ON c.id = m.comment_id
                            WHERE c.article_type = ? AND c.article_id = ? AND c.user_id = ? AND m.key = ?',
                            [$type, $id, $comment->user_id, $key]
                        );
                    }
                }
            }
            $comment->comment_metas()->saveMany($metas);
        }
        DB::statement('CALL update_comment_statistics(?, ?, ?);', [$type, $id, $comment->user_id]);
        return $comment;
    }

    /**
     * @return Collection<int, Shout>
     */
    private function get_shouts_from(): Collection
    {
        $last = intval(Request::input('timestamp'));

        // see if we can grab the shouts from the cache.
        // the shoutbox generally requests shouts from `timestamp() - 1 year`.
        // if the cached timestamp is before that, then we have the latest shouts already cached.
        // in reality, the requested timestamp shouldn't matter too much. we get more than 50 shouts per year.

        // never request data from more than 1 year ago
        $car = Carbon::createFromTimestamp($last - 10);
        $min = Carbon::now()->subYear();
        if ($car < $min) $car = $min;
        $last = $car->getTimestamp();

        // if the cached data exists and is from an earlier timestamp than the requested one, return the cached data
        $cached_data = Cache::get('api:cache:shouts:from');
        if ($cached_data !== null && is_array($cached_data) && isset($cached_data['last']) && $cached_data['last'] <= $last) {
            return $cached_data['shouts'];
        }

        // otherwise, there's either no cached data, or we're requesting older data.
        // get the new data set and update the cache with this one (it's more comprehensive)
        $shouts = Shout::with(['user'])
            ->where('updated_at', '>=', $car)
            ->orderBy('created_at', 'desc')
            ->take(50)
            ->get()
            ->reverse()
            ->values();
        Cache::put('api:cache:shouts:from', [
            'shouts' => $shouts,
            'last' => $last
        ], now()->addMinutes(5));
        return $shouts;
    }

    private function post_shouts(): Shout
    {
        $this->validate(Request::instance(), [
            'text' => 'required|max:250'
        ]);
        $shout = Shout::Create([
            'user_id' => Auth::id(),
            'content' => Request::input('text')
        ]);
        $shout->setRelation('user', Auth::user());
        Cache::delete('api:cache:shouts:from'); // clear the cache
        event(new \App\Events\ShoutCreated($shout));
        return $shout;
    }

    private function put_shouts(): Shout
    {
        if (!permission('ForumAdmin')) throw new \Exception();

        $this->validate(Request::instance(), [
            'id' => 'required|numeric',
            'text' => 'required|max:250'
        ]);
        $shout = Shout::findOrFail(Request::integer('id'));
        $shout->update([
            'content' => Request::input('text')
        ]);
        Cache::delete('api:cache:shouts:from'); // clear the cache
        return $shout;
    }

    /**
     * @return array<string, bool>
     */
    private function delete_shouts(): array
    {
        if (!permission('ForumAdmin')) throw new \Exception();

        $shout = Shout::findOrFail(Request::integer('id'));
        $shout->delete();
        Cache::delete('api:cache:shouts:from'); // clear the cache
        return ['success' => true];
    }

    private function post_wiki_revisions(): WikiRevision|null
    {
        if (!permission('Admin')) throw new \Exception();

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
        $this->validate(Request::instance(), [
            'title' => 'required|max:200|unique_wiki_slug|category_name_must_exist|invalid_title',
            'content_text' => 'required|max:65536|valid_categories',
            'message' => 'max:200'
        ], [
            'unique_wiki_slug' => 'The URL of this page is not unique, change the title to create a URL that doesn\'t already exist.',
            'valid_categories' => 'Category names must only contain letters, numbers, and spaces. Example: [cat:Name]',
            'invalid_title' => "A page title cannot start with ':upload' and cannot contain any of these characters: " . WikiRevision::disallowedTitleCharacters(),
            'category_name_must_exist' => 'This category name doesn\'t exist. Apply this category to at least one object before creating the category page.'
        ]);

        $type = WikiType::PAGE;
        if (substr(Request::input('title'), 0, 9) == 'category:') $type = WikiType::CATEGORY;
        $object = WikiObject::Create(['type_id' => $type]);
        $revision = WikiController::createRevision(Request::instance(), $object);
        return $revision->fresh();
    }

    private function put_wiki_revisions(): WikiRevision|null
    {
        if (!permission('Admin')) throw new \Exception();

        $id = intval(Request::input('id'));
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
        Validator::extend('must_change', function ($attribute, $value, $parameters) use ($rev, $obj) {
            return trim($rev->content_text) != trim(Request::input('content_text'))
                || trim($rev->title) != trim(Request::input('title'))
                || ($obj->type_id == WikiType::UPLOAD && Request::file('file')
                    || (permission('WikiAdmin') && $obj->permission_id != Request::input('permission_id')));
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
        // @phpstan-ignore if.alwaysTrue
        if (permission('Admin')) {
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
        $this->validate(Request::instance(), $rules, [
            'must_change' => 'At least one field must be changed to apply an edit.',
            'unique_wiki_slug' => 'The URL of this page is not unique, change the title to create a URL that doesn\'t already exist.',
            'valid_categories' => 'Category names must only contain letters, numbers, and spaces. Example: [cat:Name]',
            'invalid_title' => "A page title cannot start with ':category' or ':upload' and cannot contain any of these characters: " . WikiRevision::disallowedTitleCharacters(),
            'valid_extension' => 'Only the following file formats are allowed: jpg, png, gif'
        ]);
        $revision = WikiController::createRevision(Request::instance(), $obj, $rev);
        return $revision->fresh();
    }

    private function post_wiki_revisions_upload(): WikiRevision|null
    {
        if (!permission('Admin')) throw new \Exception();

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
        // @phpstan-ignore if.alwaysTrue
        if (permission('Admin')) {
            $max_size = 1024 * 64;
            $allowed_extensions .= ',zip,rar,7z,exe,msi';
            $allowed_mimes .= ',application/zip,application/x-zip-compressed,application/x-rar-compressed,application/vnd.rar,application/x-7z-compressed,application/x-msdownload,application/x-dosexec,application/x-ole-storage';
        }

        $this->validate(Request::instance(), [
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
        $revision = WikiController::createRevision(Request::instance(), $object);
        return $revision->fresh();
    }

    /**
     * @return array<string, object>
     */
    private function post_wiki_objects_page_information(): array
    {
        $this->validate(Request::instance(), [
            'pages' => 'array',
            'embeds' => 'array',
            'pages.*' => 'string',
            'embeds.*' => 'string',
        ]);

        // silently ignore requests with >50 items, to avoid querying for too much data
        $pages = array_slice(array_values(Request::input('pages', [])), 0, 50);
        $embeds = array_slice(array_values(Request::input('embeds', [])), 0, 50);

        $res = [
            'pages' => [],
            'embeds' => []
        ];

        foreach ($pages as $page) $res['pages'][strtolower($page)] = ['exists' => false, 'slug' => $page];
        $revs = WikiRevision::where('is_active', '=', 1)->whereIn('slug', $pages)->get();
        foreach ($revs as $rev) {
            $res['pages'][strtolower($rev->slug)] = [
                'slug' => $rev->slug,
                'exists' => true,
                'revision' => $rev
            ];
        }

        foreach ($embeds as $embed) $res['embeds'][strtolower($embed)] = ['exists' => false, 'slug' => $embed];
        $revs = WikiRevision::with(['wiki_revision_metas'])->where('is_active', '=', 1)->whereIn('slug', array_map(function ($e) {
            return "upload:$e";
        }, $embeds))->get();
        foreach ($revs as $rev) {
            $upload = $rev->getUpload();
            $s = substr($rev->slug, 7);
            $res['embeds'][strtolower($s)] = [
                'slug' => $s,
                'exists' => !!$upload,
                'revision' => $rev,
                'upload' => $upload,
                'meta' => $rev->wiki_revision_metas
            ];
        }

        return [
            'pages' => (object) $res['pages'],
            'embeds' => (object) $res['embeds'],
        ];
    }

    /**
     * @return array{url: string}
     */
    private function post_image_upload(): array
    {
        $this->validate(Request::instance(), [
            // Note: When changing the `max:` value you need to also change `maxImageUploadSize`
            // in `wikicode-image-upload.ts` to the same value multiplied by 1024.
            // When changing the `max_width` or the `max_height` you also need to update wikicode-image-upload.ts
            'image' => 'required|max:2048|mimetypes:' . implode(',', Image::ACCEPTED_IMAGE_TYPES) . '|dimensions:max_width=2000,max_height=2000'
        ], [
            'dimensions' => 'The image cannot have a width or height of more than 2000 pixels',
        ]);

        /** @var \Illuminate\Http\UploadedFile $image */
        $image = Request::file('image');
        $name = Str::uuid()->toString();

        // Use 2000 maximum to support 1080p screenshots without resizing
        $thumbs = Image::MakeThumbnails(
            $image->getPathname(),
            [['width' => 2000, 'height' => 2000, 'force' => true]],
            public_path('uploads/images/' . Auth::id()),
            $name,
            false
        );

        return [
            'url' => asset('uploads/images/' . Auth::id() . '/' . $thumbs[0])
        ];
    }
}
