@title('Edit forum thread: '.$thread->title)
@extends('app')

@section('content')
    <h1>Edit thread: {{ $thread->title }}</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('forum', 'index') }}">Forums</a></li>
        <li><a href="{{ act('forum', 'view', $forum->slug) }}">{{ $forum->name }}</a></li>
        <li><a href="{{ act('thread', 'view', $thread->id) }}">{{ $thread->title }}</a></li>
        <li class="active">Edit Thread</li>
    </ol>

    <form method="post" action="{{ act('thread', 'edit') }}">
        @csrf
        <x-input.hidden name="id" :value="$thread" />
        <x-input.text name="title" :value="$thread" label="Title" />
        <x-input.autocomplete name="forum_id" url="api/forums" :value="$thread" label="Forum" />
        <x-input.autocomplete name="user_id" url="api/users" :value="$thread" label="Thread Creator" />
        <x-input.checkbox name="is_open" :value="$thread" label="Thread is open" />
        <x-input.checkbox name="is_sticky" :value="$thread" label="Thread is sticky" />
        <button type="submit" class="btn btn-primary">Edit Thread</button>
    </form>
@endsection
