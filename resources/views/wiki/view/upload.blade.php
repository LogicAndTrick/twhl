
<h1 class="d-flex align-items-center">
    <span class="me-1">
        <span class="fas fa-upload"></span>
    </span>
    <span class="me-auto">
        {{ $revision->getNiceTitle() }}
    </span>
    <small>
        @if (!$revision->wiki_object->canEdit())
            <span class="fas fa-lock" title="You do not have access to edit this page."></span>
        @elseif ($revision->wiki_object->isProtected())
            <span class="fas fa-lock faded" title="This page is protected."></span>
        @endif
        Last edited <x-date :date="$revision->created_at" />
    </small>
</h1>

<ol class="breadcrumb">
    <li><a href="{{ act('wiki', 'index') }}">Wiki</a></li>
    <li class="active">View Upload</li>
</ol>

@if (!$revision->is_active)
    <div class="alert alert-warning">
        <span class="fas fa-triangle-exclamation"></span> You are viewing an older revision of this image. Only the current revision is embedded on other pages.
        <a href="{{ act('wiki', 'page', $latest_revision->slug) }}">Click here</a> to see the current revision of this image.
    </div>
@endif

@if ($upload)
    @if ($upload->isEmbeddable())
        <div class="wiki-image">
            @if ($upload->isImage())
                    <img src="{{ $upload->getResourceFileName() }}" alt="{{ $revision->getNiceTitle() }}">
            @elseif ($upload->isVideo())
                <video src="{{ $upload->getResourceFileName() }}" controls>
                    Your browser doesn't support embedded video. Use the embed URL below to download it.
                </video>
            @elseif ($upload->isAudio())
                <audio src="{{ $upload->getResourceFileName() }}" controls>
                    Your browser doesn't support embedded audio. Use the embed URL below to download it.
                </audio>
            @endif
        </div>
    @endif

    <div class="text-center">
        <a class="btn btn-success btn-lg" href="{{ $upload->getEmbeddableFileName() }}">
            <span class="fas fa-download"></span> Download
        </a>
    </div>

    <h4>Upload Details</h4>
    <dl class="dl-horizontal dl-wide">
        <dt>File Size</dt><dd>{{ format_filesize($revision->getFileSize()) }}</dd>
        <dt>Download WikiCode (TWHL only)</dt><dd>[file:{{ $revision->title }}]</dd>
        @if ($upload->isImage())
            <dt>Image Width</dt><dd>{{ $revision->getImageWidth() }}</dd>
            <dt>Image Height</dt><dd>{{ $revision->getImageHeight() }}</dd>
            <dt>Embed WikiCode (TWHL only)</dt><dd>[img:{{ $revision->title }}]</dd>
        @endif
        @if ($upload->isVideo())
            <dt>Embed WikiCode (TWHL only)</dt><dd>[video:{{ $revision->title }}]</dd>
        @endif
        @if ($upload->isAudio())
            <dt>Embed WikiCode (TWHL only)</dt><dd>[audio:{{ $revision->title }}]</dd>
        @endif
        <dt>Direct URL (dynamic)</dt><dd><a href="{{ $upload->getEmbeddableFileName() }}">{{ $upload->getEmbeddableFileName() }}</a></dd>
        <dt>Direct URL (permalink)</dt><dd><a href="{{ $upload->getResourceFileName() }}">{{ $upload->getResourceFileName() }}</a></dd>
    </dl>
@else
    <h4>File not found</h4>
    <p>The file for this revision was not found. Use a newer revision.</p>
@endif

<h3>Upload Information</h3>
<div class="wiki bbcode {{$revision->user->getClasses()}}">
    {!! $revision->content_html !!}
</div>
@include('wiki.view.revision-categories', ['revision' => $revision])