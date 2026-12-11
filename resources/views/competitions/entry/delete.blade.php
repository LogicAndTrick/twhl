@title('Delete competition entry: '.$entry->name)
@extends('app')

@section('content')
    <h1>Delete competition entry: {{ $entry->name }}</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('competition', 'index') }}">Competitions</a></li>
        <li><a href="{{ act('competition', 'brief', $comp->id) }}">{{ $comp->name}}</a></li>
        <li class="active">Delete Entry</li>
    </ol>

    <form method="post" action="{{ act('competition-entry', 'delete') }}">
        @csrf
        <x-input.hidden name="id" :value="$entry" />
        <p>Are you sure you want to delete this competition entry?</p>
        @include('competitions.entry._entry', [ 'comp' => $comp, 'entry' => $entry, 'deleting' => true ])
        @include('competitions._gallery_javascript')
        <button type="submit" class="btn btn-primary">Delete Entry</button>
    </form>

@endsection
