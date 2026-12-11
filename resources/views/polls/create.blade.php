@title('Create poll')
@extends('app')

@section('content')
    <h1>Create poll</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('poll', 'index') }}">Polls</a></li>
        <li class="active">Create Poll</li>
    </ol>

    <form method="post" action="{{ act('poll', 'create') }}">
        @csrf
        <x-input.text name="title" label="Poll Title" />
        <x-input.text name="close_date" label="Close Date (dd/mm/yyyy)" />
        <x-input.textarea name="content_text" class="small" label="Poll Description (don't put the items in here)" />
        <x-input.textarea name="items" class="small" label="Poll Items (one per line)" :wikicode="false" />
        <button type="submit" class="btn btn-primary">Create poll</button>
    </form>
@endsection
