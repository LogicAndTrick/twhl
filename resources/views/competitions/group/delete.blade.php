@title('Delete competition restriction group: '.$group->title)
@extends('app')

@section('content')
    <h1>Delete competition restriction group: {{ $group->title }}</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('competition', 'index') }}">Competitions</a></li>
        <li><a href="{{ act('competition-restriction', 'index') }}">Restrictions</a></li>
        <li class="active">Delete Group</li>
    </ol>

    <form method="post" action="{{ act('competition-group', 'delete') }}">
        @csrf
        <x-input.hidden name="id" :value="$group" />
        <p>Are you sure you want to delete this restriction group?</p>
        <button type="submit" class="btn btn-primary">Delete Group</button>
    </form>
@endsection
