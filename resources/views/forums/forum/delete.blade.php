@title('Delete forum: '.$forum->name)
@extends('app')

@section('content')
    <h1>Delete forum {{ $forum->name }}</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('forum', 'index') }}">Forums</a></li>
        <li class="active">Delete</li>
    </ol>

    <form method="post" action="{{ act('forum', 'delete') }}">
        @csrf
        <x-input.hidden name="id" :value="$forum" />
        <p>Deleting a forum is probably not a great idea. Are you sure?</p>
        <button type="submit" class="btn btn-primary">Delete Forum</button>
    </form>
@endsection
