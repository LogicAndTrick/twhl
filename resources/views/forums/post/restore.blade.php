@title('Restore forum post by '.$post->user->name)
@extends('app')

@section('content')
    <h1>Restore post by <x-avatar :user="$post->user" type="inline" /></h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('forum', 'index') }}">Forums</a></li>
        <li><a href="{{ act('forum', 'view', $forum->slug) }}">{{ $forum->name }}</a></li>
        <li><a href="{{ act('thread', 'view', $thread->id) }}">{{ $thread->title }}</a></li>
        <li class="active">Restore Post</li>
    </ol>

    <form method="post" action="{{ act('post', 'restore') }}">
        @csrf
        <x-input.hidden name="id" :value="$post" />
        <p>Restoring this post will make it visible again. Are you sure?</p>
        <div class="card card-body">
            <div class="bbcode {{$post->user->getClasses()}}">{!! $post->content_html !!}</div>
        </div>
        <button type="submit" class="btn btn-primary">Restore Post</button>
    </form>
@endsection
