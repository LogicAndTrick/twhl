@title('Edit competition restriction')
@extends('app')

@section('content')
    <h1>Edit competition restriction</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('competition', 'index') }}">Competitions</a></li>
        <li><a href="{{ act('competition-restriction', 'index') }}">Restrictions</a></li>
        <li class="active">Edit Restriction</li>
    </ol>

    <form method="post" action="{{ act('competition-restriction', 'edit') }}">
        @csrf
        <x-input.hidden name="id" :value="$restriction" />
        <x-input.autocomplete name="group_id" url="api/competition-restriction-groups" :value="$restriction" text-field="title" label="Restriction Group" />
        <x-input.textarea name="content_text" :value="$restriction" label="Restriction Content" />
        <button type="submit" class="btn btn-primary">Edit Restriction</button>
    </form>
@endsection
