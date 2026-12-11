<?php $meta = \App\Models\Comments\CommentMeta::GetMetaFor($article_type); ?>
@if (isset($comment))
<form method="post" action="{{ act('comment', 'edit') }}">
    @csrf
    <x-input.hidden name="id" :value="$comment" />
@else
<form method="post" action="{{ act('comment', 'create') }}">
    @csrf
@endif
    <x-input.hidden name="article_id" :value="$article_id" />
    <x-input.hidden name="article_type" :value="$article_type" />
    @foreach ($meta as $m)
        @if ($article->commentsCanAddMeta($m))
            @if ($m == \App\Models\Comments\CommentMeta::RATING)
                <?php
                    $rating = Request::old('meta_rating');
                    if ($rating === null) $rating = isset($comment) && $comment->hasRating() ? $comment->getRating() : null;
                    if ($rating === null) $rating = 0;
                ?>
                <div class="form-group comment-meta-rating">
                    <label for="rating_val">Rating</label>
                    <select class="form-select" id="rating_val" name="meta_rating">
                        <option value="0" {{ $rating == 0 ? 'selected' : ''}}>Do not rate</option>
                        <option value="1" {{ $rating == 1 ? 'selected' : ''}}>1</option>
                        <option value="2" {{ $rating == 2 ? 'selected' : ''}}>2</option>
                        <option value="3" {{ $rating == 3 ? 'selected' : ''}}>3</option>
                        <option value="4" {{ $rating == 4 ? 'selected' : ''}}>4</option>
                        <option value="5" {{ $rating == 5 ? 'selected' : ''}}>5</option>
                    </select>
                    <div class="stars"
                         data-empty-star="{{ asset('images/stars/rating_empty.svg') }}"
                         data-full-star="{{ asset('images/stars/rating_full.svg') }}"
                    >

                    </div>
                </div>
            @else
                Unknown meta type: {{ $m }}
            @endif
        @endif
    @endforeach
    <?php $text = Request::old('text') !== null ? Request::old('text') : (isset($comment) ? $comment->content_text : $text); ?>
    <x-input.textarea name="text" :value="$text" label="Comment Text" />
    <button type="submit" class="btn btn-primary">Post Comment</button>
</form>
