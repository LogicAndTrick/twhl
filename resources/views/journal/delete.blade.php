@title('Delete journal post')
@extends('app')

@section('content')
    <h1>Delete journal: {{ $journal->getTitle() }} by <x-avatar :user="$journal->user" type="inline" /></h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('journal', 'index') }}">Journals</a></li>
        <li><a href="{{ act('journal', 'view', $journal->id) }}">Journal #{{ $journal->id }}</a></li>
        <li class="active">Delete Journal</li>
    </ol>

    <form method="post" action="{{ act('journal', 'delete') }}">
        @csrf
        <p>Are you sure you want to delete this journal?</p>
        <x-input.hidden name="id" :value="$journal" />
        <button type="submit" class="btn btn-primary">Delete Journal</button>
    </form>
@endsection
