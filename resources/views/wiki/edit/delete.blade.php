@title('Delete wiki page')
@extends('app')

@section('content')
    @include('wiki.nav', ['revision' => $revision])

    <h1>Delete: {{ $revision->getNiceTitle() }}</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('wiki', 'index') }}">Wiki</a></li>
        <li><a href="{{ act('wiki', 'page', $revision->slug) }}">{{ $revision->getNiceTitle() }}</a></li>
        <li><a href="{{ act('wiki', 'history', $revision->slug) }}">History</a></li>
        <li class="active">Delete Page</li>
    </ol>

    <form method="post" action="{{ act('wiki', 'delete') }}">
        @csrf
        <x-input.hidden name="id" :value="$revision->wiki_object" />
        <p>Are you sure you want to delete this wiki page? This will make all content and history of this page invisible to all users.</p>
        <button type="submit" class="btn btn-primary">Delete this wiki page</button>
    </form>
@endsection
