@title('Edit journal post')
@extends('app')

@section('content')
    <h1>Edit journal: {{ $journal->getTitle() }} by <x-avatar :user="$journal->user" type="inline" /></h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('journal', 'index') }}">Journals</a></li>
        <li><a href="{{ act('journal', 'view', $journal->id) }}">Journal #{{ $journal->id }}</a></li>
        <li class="active">Edit Journal</li>
    </ol>

    <form method="post" action="{{ act('journal', 'edit') }}">
        @csrf
        <x-input.hidden name="id" :value="$journal" />
        <x-input.text name="title" :value="$journal" label="Journal Title" />
        <x-input.textarea name="content_text" field-name="text" :value="$journal" label="Journal Content" />
        <button type="submit" class="btn btn-primary">Edit Journal</button>
    </form>
@endsection
