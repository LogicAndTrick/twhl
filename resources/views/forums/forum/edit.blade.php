@title('Edit forum: '.$forum->name)
@extends('app')

@section('content')
    <h1>Edit forum: {{ $forum->name }}</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('forum', 'index') }}">Forums</a></li>
        <li class="active">Edit</li>
    </ol>

    @form(forum/edit)
        <x-input.hidden name="id" :value="$forum" />
        <x-input.text name="name" field-name="forum_name" :value="$forum" label="Name" />
        <x-input.text name="slug" :value="$forum" label="URL Slug" />
        <div class="wikicode-input">
            @textarea(description $forum) = Description
        </div>
        @autocomplete(permission_id api/permissions $forum clearable=true) = Required Permission
        @submit
    @endform
@endsection
