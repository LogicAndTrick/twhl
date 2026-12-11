@title('Edit competition restriction group: '.$group->title)
@extends('app')

@section('content')
    <h1>Edit competition restriction group: {{ $group->title }}</h1>
    <ol class="breadcrumb">
        <li><a href="{{ act('competition', 'index') }}">Competitions</a></li>
        <li><a href="{{ act('competition-restriction', 'index') }}">Restrictions</a></li>
        <li class="active">Edit Group</li>
    </ol>

    <form method="post" action="{{ act('competition-group', 'edit') }}">
        @csrf
        <x-input.hidden name="id" :value="$group" />
        <x-input.text name="title" :value="$group" label="Group Title" />
        <x-input.checkbox name="is_multiple" :value="$group" label="Allow Multiple Selection" />
        <button type="submit" class="btn btn-primary">Edit Group</button>
    </form>
@endsection
