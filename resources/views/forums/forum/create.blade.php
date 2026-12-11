@title('Create forum')
@extends('app')

@section('content')
    <h1>Create forum</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('forum', 'index') }}">Forums</a></li>
        <li class="active">Create</li>
    </ol>

    <form method="post" action="{{ act('forum', 'create') }}">
        @csrf
        <h3>Create Forum</h3>
        <x-input.text name="name" field-name="forum_name" label="Name" />
        <x-input.text name="slug" label="URL Slug" />
        <x-input.textarea name="description" label="Description" />
        <x-input.autocomplete name="permission_id" url="api/permissions" clearable label="Required Permission" />
        <button type="submit" class="btn btn-primary">Create Forum</button>
    </form>
@endsection
