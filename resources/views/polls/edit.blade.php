@title('Edit poll: '.$poll->title)
@extends('app')

@section('content')
    <h1>Edit poll: {{ $poll->title }}</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('poll', 'index') }}">Polls</a></li>
        <li><a href="{{ act('poll', 'view', $poll->id) }}">{{ $poll->title }}</a></li>
        <li class="active">Edit Poll</li>
    </ol>

    <form method="post" action="{{ act('poll', 'edit') }}">
        @csrf
        <x-input.hidden name="id" :value="$poll" />
        <x-input.text name="title" :value="$poll" label="Poll Title" />
        <x-input.text name="close_date" :value="$poll" format="d/m/Y" label="Close Date (dd/mm/yyyy)" />
        <x-input.textarea name="content_text" :value="$poll" class="small" label="Poll Description (don't put the items in here)" />
        <div class="alert alert-warning">Changing the order of the items or deleting from the middle will screw up the votes. Be careful.</div>
        <x-input.textarea name="items" :value="$items" class="small" label="Poll Items (one per line)" :wikicode="false" />
        <button type="submit" class="btn btn-primary">Edit poll</button>
    </form>
@endsection
