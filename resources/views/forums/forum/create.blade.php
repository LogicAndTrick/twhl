@title('Create forum')
@extends('app')

@section('content')
    <h1>Create forum</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('forum', 'index') }}">Forums</a></li>
        <li class="active">Create</li>
    </ol>

    @form(forum/create)
        <h3>Create Forum</h3>
        <x-input.text name="name" field-name="forum_name" label="Name" />
        <x-input.text name="slug" label="URL Slug" />
        <div class="wikicode-input">
            @textarea(description) = Description
        </div>
        @autocomplete(permission_id api/permissions clearable=true) = Required Permission
        @submit = Create Forum
    @endform
@endsection
