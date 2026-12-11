@title('Upload new wiki file')
@extends('app')

@section('content')
    @include('wiki.nav')

    <h1>Upload new file</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('wiki', 'index') }}">Wiki</a></li>
        <li class="active">Create File</li>
    </ol>

    <div class="alert alert-success">
        <h4>Please obey the rules when uploading files</h4>
        <ul>
            <li>Only files with these extensions can be uploaded: <strong>.jpg, .png, .gif, .mp3, .mp4</strong></li>
            <li>The size limit is <strong>4mb</strong></li>
            @if (permission('WikiAdmin'))
                <li>
                    Because you're an admin, you have a bit more freedom:
                    <ul>
                        <li>Extra file extensions: <strong>.zip, .rar, .7z, .exe, .msi</strong></li>
                        <li>Increased size limit: <strong>64mb</strong></li>
                    </ul>
                </li>
            @else
                <li>To upload archive files or items larger than 4mb, please contact an admin to do it for you.</li>
            @endif
            <li>Do not upload any copyrighted or inappropriate content</li>
        </ul>
    </div>
    <form method="post" action="{{ act('wiki', 'create-upload') }}" enctype="multipart/form-data">
        @csrf
        <x-input.text name="title" :value="$slug_title" pattern-name="wiki-title" label="File Name" />
        <x-input.file
            name="file"
            accept="{{ implode(',', \App\Models\Wiki\WikiUpload::getAllowedExtensions()) }}"
            :maxsize="\App\Models\Wiki\WikiUpload::getMaxFileSizeMb()"
            required
            label="Choose File"
        />
        <x-input.textarea name="content_text" label="File Details" />
        <button type="submit" class="btn btn-primary">Upload File</button>
    </form>
@endsection

