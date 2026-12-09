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
        <div class="wikicode-input">
            @textarea(content_text:text $news) = News Post Content
        </div>
        @submit = Edit News Post
    </form>
@endsection
