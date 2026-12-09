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
        <div class="wikicode-input">
            @textarea(content_text $poll class=small) = Poll Description (don't put the items in here)
        </div>
        <div class="alert alert-warning">Changing the order of the items or deleting from the middle will screw up the votes. Be careful.</div>
        @textarea(items $items class=small) = Poll Items (one per line)
        @submit = Edit poll
    </form>
@endsection
