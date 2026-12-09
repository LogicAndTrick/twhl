@title('Edit competition entry: '.$comp->name)
@extends('app')

@section('content')
    <h1>Edit competition entry: {{ $comp->name }}</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('competition', 'index') }}">Competitions</a></li>
        <li><a href="{{ act('competition', 'brief', $comp->id) }}">{{ $comp->name}}</a></li>
        <li><a href="{{ act('competition-judging', 'view', $comp->id) }}">Judging Panel</a></li>
        <li class="active">Edit Entry</li>
    </ol>

    <form method="post" action="{{ act('competition-judging', 'edit-entry') }}" enctype="multipart/form-data">
        @csrf
        <x-input.hidden name="user_id" :value="$entry" />
        @include('competitions.entry._entry-form-fields', [ 'comp' => $comp, 'entry' => $entry ])
    </form>
@endsection