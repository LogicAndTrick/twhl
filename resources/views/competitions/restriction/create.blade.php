@title('Create competition restrictions')
@extends('app')

@section('content')
    <h1>Create competition restrictions</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('competition', 'index') }}">Competitions</a></li>
        <li><a href="{{ act('competition-restriction', 'index') }}">Restrictions</a></li>
        <li class="active">Create Restriction</li>
    </ol>

    <form method="post" action="{{ act('competition-restriction', 'create') }}">
        @csrf
        <x-input.autocomplete name="group_id" url="api/competition-restriction-groups" :value="$group_id" text-field="title" label="Restriction Group" />
        <x-input.textarea name="content_text" label="Restriction Content" />
        <button type="submit" class="btn btn-primary">Add Restriction</button>
    </form>
@endsection
