@title('Restore journal post')
@extends('app')

@section('content')
    <h1>Restore journal: {{ $journal->getTitle() }} by <x-avatar :user="$journal->user" type="inline" /></h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('journal', 'index') }}">Journals</a></li>
        <li><a href="{{ act('journal', 'view', $journal->id) }}">Journal #{{ $journal->id }}</a></li>
        <li class="active">Restore Journal</li>
    </ol>

    <form method="post" action="{{ act('journal', 'restore') }}">
        @csrf
        <p>Are you sure you want to restore this journal?</p>
        <x-input.hidden name="id" :value="$journal" />
        <button type="submit" class="btn btn-primary">Restore Journal</button>
    </form>
@endsection
