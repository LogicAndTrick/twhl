@title('Delete news post: '.$news->title)
@extends('app')

@section('content')
    <h1>Delete news post: {{ $news->title }}</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('news', 'index') }}">News</a></li>
        <li><a href="{{ act('news', 'view', $news->id) }}">{{ $news->title }}</a></li>
        <li class="active">Delete</li>
    </ol>

    <form method="post" action="{{ act('news', 'delete') }}">
        @csrf
        <p>Are you sure you want to delete this news post?</p>
        <x-input.hidden name="id" :value="$news" />
        <button type="submit" class="btn btn-primary">Delete News Post</button>
    </form>
@endsection
