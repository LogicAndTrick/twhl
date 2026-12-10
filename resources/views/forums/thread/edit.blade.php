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
        @autocomplete(forum_id api/forums $thread) = Forum
        @autocomplete(user_id api/users $thread) = Thread Creator
        <x-input.checkbox name="is_open" :value="$thread" label="Thread is open" />
        <x-input.checkbox name="is_sticky" :value="$thread" label="Thread is sticky" />
        @submit = Edit Thread
    </form>
@endsection
