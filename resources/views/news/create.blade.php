@title('Create news post')
@extends('app')

@section('content')
    <h1>Create news post</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('news', 'index') }}">News</a></li>
        <li class="active">Create News</li>
    </ol>

    <form method="post" action="{{ act('news', 'create') }}">
        @csrf
        <x-input.text name="title" label="News Post Title" />
        <x-input.textarea name="text" label="News Post Content" />
        @submit = Create News Post
    </form>
@endsection
