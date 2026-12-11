@title('Delete poll: '.$poll->title)
@extends('app')

@section('content')
    <h1>Delete poll: {{ $poll->title }}</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('poll', 'index') }}">Polls</a></li>
        <li><a href="{{ act('poll', 'view', $poll->id) }}">{{ $poll->title }}</a></li>
        <li class="active">Delete Poll</li>
    </ol>

    <p>Are you sure you want to delete this poll?</p>
    <form method="post" action="{{ act('poll', 'delete') }}">
        @csrf
        <x-input.hidden name="id" :value="$poll" />
        <button type="submit" class="btn btn-primary">Delete poll</button>
    </form>
@endsection
