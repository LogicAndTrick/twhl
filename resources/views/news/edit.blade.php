@title('Edit news post: '.$news->title)
@extends('app')

@section('content')
    <h1>Edit news post: {{ $news->title }}</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('news', 'index') }}">News</a></li>
        <li><a href="{{ act('news', 'view', $news->id) }}">{{ $news->title }}</a></li>
        <li class="active">Edit</li>
    </ol>

    <form method="post" action="{{ act('news', 'edit') }}">
        @csrf
        <x-input.hidden name="id" :value="$news" />
        <x-input.text name="title" :value="$news" label="News Post Title" />
        <x-input.textarea name="content_text" field-name="text" :value="$news" label="News Post Content" />
        <button type="submit" class="btn btn-primary">Edit News Post</button>
    </form>
@endsection
