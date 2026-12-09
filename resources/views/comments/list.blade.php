<a id="comments"></a>
<?php $cc = $comments->count(); ?>
<div class="d-flex align-items-center">
    <h2 class="me-auto">{{ $cc == 0 ? '' : $cc }} Comment{{ $cc == 1 ? '' : 's' }}</h2>
    @if (Auth::check())
        @if ($subscription)
            <form method="post" action="{{ act('comment', 'unsubscribe') }}">
                @csrf
                <x-input.hidden name="type" :value="$article_type" />
                <x-input.hidden name="article_id" :value="$article_id" />
                <button type="submit" class="btn btn-xs btn-outline-inverse"><span class="fas fa-bell"></span> Unsubscribe</button>
            </form>
        @else
            <form method="post" action="{{ act('comment', 'subscribe') }}">
                @csrf
                <x-input.hidden name="type" :value="$article_type" />
                <x-input.hidden name="article_id" :value="$article_id" />
                <button type="submit" class="btn btn-xs btn-outline-inverse"><span class="fas fa-bell"></span> Subscribe</button>
            </form>
        @endif
    @endif
</div>

<div class="comment-list">
    @foreach ($comments->sortBy('created_at') as $comment)
        <div class="slot" id="comment-{{ $comment->id }}">
            <div class="slot-heading">
                @if ($comment->user)
                    <div class="slot-avatar">
                        <x-avatar :user="$comment->user" type="small" :show-name="false" />
                    </div>
                @endif
                <div class="slot-title">
                    <x-avatar :user="$comment->user" type="text" />
                    @if ($comment->hasRating())
                        <span class="stars">
                            @foreach ($comment->getRatingStars() as $star)
                                <img src="{{ asset('images/stars/rating_'.$star.'.svg') }}" alt="{{ $star }} star" />
                            @endforeach
                        </span>
                    @endif
                    @if($comment->isDeletable())
                        <a href="{{ act('comment', 'delete', $comment->id) }}" class="btn btn-danger btn-xs"><span class="fas fa-xmark"></span> <span class="hidden-xs">Delete</span></a>
                    @endif
                    @if($comment->isEditable($comments))
                        <a href="{{ act('comment', 'edit', $comment->id) }}" class="btn btn-primary btn-xs"><span class="fas fa-pencil"></span> <span class="hidden-xs">Edit</span></a>
                    @endif
                </div>
                <div class="slot-subtitle">
                    Commented <x-date :date="$comment->created_at" />
                    <a class="float-end hidden-xs-down" href="#comment-{{ $comment->id }}">Comment #{{ $comment->id }}</a>
                </div>
            </div>
            <div class="slot-main">
                @if ($comment->hasTemplate())
                    @include('comments.templates.'.$comment->getTemplate(), [ 'comment' => $comment, 'obj' => $comment->getTemplateArticleObject() ])
                @else
                    <div class="bbcode {{$comment->user->getClasses()}}">{!! $comment->content_html !!}</div>
                @endif
                @include('reactions.list', [ 'type' => App\Models\Reactions\Reaction::COMMENT, 'item' => $comment ])
            </div>
        </div>
    @endforeach
</div>

@if ($article->commentsIsLocked())
    <div class="alert alert-info text-center">
        <h4>Comments are locked</h4>
    </div>
@elseif (\App\Models\Comments\Comment::canCreate($article_type))
    <h3>Add New Comment</h3>

    @if (isset($inject_add))
        @foreach ($inject_add as $v => $d)
            @include($v, $d)
        @endforeach
    @endif

    @include('comments.create', [ 'article' => $article, 'article_type' => $article_type, 'article_id' => $article_id, 'text' => '', 'comment' => null ])
@elseif (!Auth::user())
    <p>
        You must log in to post a comment.
        You can <a href="{{ act('auth', 'login') }}">login</a> or <a href="{{ act('auth', 'register') }}">register a new account</a>.
    </p>
@else
    <p>
        You don't have permission to post comments here.
    </p>
@endif
