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
        @autocomplete(group_id api/competition-restriction-groups $group_id text=title) = Restriction Group
        <x-input.textarea name="content_text" label="Restriction Content" />
        @submit = Add Restriction
    </form>
@endsection
