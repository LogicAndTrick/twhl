@title('Edit forum post by '.$post->user->name)
@extends('app')

@section('content')
    <h1>Edit post by <x-avatar :user="$post->user" type="inline" /></h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('forum', 'index') }}">Forums</a></li>
        <li><a href="{{ act('forum', 'view', $forum->slug) }}">{{ $forum->name }}</a></li>
        <li><a href="{{ act('thread', 'view', $thread->id) }}">{{ $thread->title }}</a></li>
        <li class="active">Edit Post</li>
    </ol>

    <form method="post" action="{{ act('post', 'edit') }}">
        @csrf
        <x-input.hidden name="id" :value="$post" />
        @if (permission('ForumAdmin'))
            <x-input.autocomplete name="user_id" url="api/users" :value="$post" label="Post Owner" />
        @endif
        <x-input.textarea name="content_text" :value="$post" label="Post Content" />
        <button type="submit" class="btn btn-primary">Edit Post</button>
    </form>
@endsection
