@title('Create new wiki page')
@extends('app')

@section('content')
    @include('wiki.nav')

    <h1>Create new page</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('wiki', 'index') }}">Wiki</a></li>
        <li class="active">Create Page</li>
    </ol>

    <form method="post" action="{{ act('wiki', 'create') }}">
        @csrf
        <span class="d-none" id="promptForm"></span>
        <x-input.text name="title" :value="$slug_title" pattern-name="wiki-title" label="Page Title" />
        <x-input.textarea name="content_text" label="Page Content" />
        <button type="submit" class="btn btn-primary">Create Page</button>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('promptForm');
            if (form) promptWhenClosing(form.closest('form'));
        });
    </script>
@endsection
