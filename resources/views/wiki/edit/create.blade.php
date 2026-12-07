@title('Create new wiki page')
@extends('app')

@section('content')
    @include('wiki.nav')

    <h1>Create new page</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('wiki', 'index') }}">Wiki</a></li>
        <li class="active">Create Page</li>
    </ol>

    @form(wiki/create)
        <span class="d-none" id="promptForm"></span>
        <x-input.text name="title" :value="$slug_title" pattern-name="wiki-title" label="Page Title" />
        <div class="wikicode-input">
            @textarea(content_text) = Page Content
        </div>
        @submit = Create Page
    @endform

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('promptForm');
            if (form) promptWhenClosing(form.closest('form'));
        });
    </script>
@endsection
