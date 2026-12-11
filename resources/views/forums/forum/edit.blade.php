@title('Edit forum: '.$forum->name)
@extends('app')

@section('content')
    <h1>Edit forum: {{ $forum->name }}</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('forum', 'index') }}">Forums</a></li>
        <li class="active">Edit</li>
    </ol>

    <form method="post" action="{{ act('forum', 'edit') }}">
        @csrf
        <x-input.hidden name="id" :value="$forum" />
        <x-input.text name="name" field-name="forum_name" :value="$forum" label="Name" />
        <x-input.text name="slug" :value="$forum" label="URL Slug" />
        <x-input.textarea name="description" :value="$forum" label="Description" />
        <x-input.autocomplete name="permission_id" url="api/permissions" :value="$forum" clearable label="Required Permission" />
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
@endsection
