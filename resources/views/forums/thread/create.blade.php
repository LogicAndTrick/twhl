@title('Create forum thread: '.$forum->name)
@extends('app')

@section('content')
    <h1>Create thread: {{ $forum->name }}</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('forum', 'index') }}">Forums</a></li>
        <li><a href="{{ act('forum', 'view', $forum->slug) }}">{{ $forum->name }}</a></li>
        <li class="active">Create Thread</li>
    </ol>

    <form method="post" action="{{ act('thread', 'create') }}">
        @csrf
        <input type="hidden" name="forum_id" value="{{ $forum->id }}" />
        <x-input.text name="title" label="Thread Title" />
        <x-input.textarea name="text" label="Post Content" />
        <button type="submit" class="btn btn-primary">Create Thread</button>
    </form>
@endsection
