@title('Create journal post')
@extends('app')

@section('content')
    <h1>Create journal post</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('journal', 'index') }}">Journals</a></li>
        <li class="active">Create Journal</li>
    </ol>

    <form method="post" action="{{ act('journal', 'create') }}">
        @csrf
        <x-input.text name="title" label="Journal Title" />
        <x-input.textarea name="text" label="Journal Content" />
        <button type="submit" class="btn btn-primary">Create Journal</button>
    </form>
@endsection
