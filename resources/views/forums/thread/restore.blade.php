@title('Restore forum thread: '.$thread->title)
@extends('app')

@section('content')
    <h1>Restore thread: {{ $thread->title }}</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('forum', 'index') }}">Forums</a></li>
        <li><a href="{{ act('forum', 'view', $forum->slug) }}">{{ $forum->name }}</a></li>
        <li><a href="{{ act('thread', 'view', $thread->id) }}">{{ $thread->title }}</a></li>
        <li class="active">Restore Thread</li>
    </ol>

    <form method="post" action="{{ act('thread', 'restore') }}">
        @csrf
        <x-input.hidden name="id" :value="$thread" />
        <p>Restoring this thread will make all posts in the thread visible again. Are you sure?</p>
        <button type="submit" class="btn btn-primary">Restore Thread</button>
    </form>
@endsection
