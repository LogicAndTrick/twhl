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
        <div class="wikicode-input">
            @textarea(content_text class=small) = Poll Description (don't put the items in here)
        </div>
        @textarea(items class=small) = Poll Items (one per line)
        @submit = Create poll
    </form>
@endsection
