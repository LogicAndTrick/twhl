@title('Delete Comment')
@extends('app')

@section('content')
    <h1>
        Delete comment by
        @if ($comment->user)
            <x-avatar :user="$comment->user" type="inline" />
        @else
            [nobody]
        @endif
    </h1>

    <p>Are you sure you want to delete this comment?</p>
    <div class="bbcode {{$comment->user->getClasses()}}">{!! $comment->content_html !!}</div>
    <form method="post" action="{{ act('comment', 'delete') }}">
        @csrf
        <x-input.hidden name="id" :value="$comment" />
        <button type="submit" class="btn btn-primary">Delete Comment</button>
    </form>
@endsection
