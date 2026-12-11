@title('Edit wiki page: ' . $revision->getNiceTitle())
@extends('app')

@section('content')
    @include('wiki.nav', ['revision' => $revision])

    <h1>
        Edit: {{ $revision->getNiceTitle() }}
        @if (permission('WikiAdmin'))
            <a href="{{ act('wiki', 'delete', $revision->wiki_object->id) }}" class="btn btn-outline-danger btn-xs"><span class="fas fa-xmark"></span> Delete</a>
        @endif
    </h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('wiki', 'index') }}">Wiki</a></li>
        <li><a href="{{ act('wiki', 'page', $revision->slug) }}">{{ $revision->getNiceTitle() }}</a></li>
        <li class="active">Edit Page</li>
    </ol>

    <form method="post" action="{{ act('wiki', 'edit') }}" enctype="multipart/form-data">
        @csrf
        <span class="d-none" id="promptForm"></span>
        <x-input.hidden name="id" :value="$revision" />
        @if ($revision->wiki_object->type_id == \App\Models\Wiki\WikiType::PAGE)
            <x-input.text name="title" :value="$revision" pattern-name="wiki-title" label="Page Title" />
        @elseif ($revision->wiki_object->type_id == \App\Models\Wiki\WikiType::UPLOAD)
            <x-input.text name="title" :value="$revision" pattern-name="wiki-title" label="Page Title" />
            <x-input.file
                name="file"
                accept="{{ implode(',', \App\Models\Wiki\WikiUpload::getAllowedExtensions()) }}"
                :maxsize="\App\Models\Wiki\WikiUpload::getMaxFileSizeMb()"
                label="Choose File (leave blank to keep the existing file)"
            />
        @endif
        <x-input.textarea name="content_text" :value="$revision" label="Page Content" />
        <x-input.text name="message" label="Description of Edit" />
        @if (permission('WikiAdmin'))
            <x-input.autocomplete name="permission_id" url="api/permissions" :value="$revision->wiki_object" clearable label="Permission required to modify" />
        @endif
        <button type="submit" class="btn btn-primary">Edit Page</button>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('promptForm');
            if (form) promptWhenClosing(form.closest('form'));
        });
    </script>
@endsection
