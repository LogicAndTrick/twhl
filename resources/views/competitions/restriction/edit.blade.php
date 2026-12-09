@title('Edit competition restriction')
@extends('app')

@section('content')
    <h1>Edit competition restriction</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('competition', 'index') }}">Competitions</a></li>
        <li><a href="{{ act('competition-restriction', 'index') }}">Restrictions</a></li>
        <li class="active">Edit Restriction</li>
    </ol>

    <form method="post" action="{{ act('competition-restriction', 'edit') }}">
        @csrf
        <x-input.hidden name="id" :value="$restriction" />
        @autocomplete(group_id api/competition-restriction-groups $restriction text=title) = Restriction Group
        <div class="wikicode-input">
            @textarea(content_text $restriction) = Restriction Content
        </div>
        @submit = Edit Restriction
    </form>
@endsection
