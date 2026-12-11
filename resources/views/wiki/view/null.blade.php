<h1>
    <span class="far fa-face-frown"></span>
    Page not found: {{ $slug }}
</h1>

<ol class="breadcrumb">
    <li><a href="{{ act('wiki', 'index') }}">Wiki</a></li>
    <li class="active">Nonexistent Page</li>
</ol>

<p>
    This page doesn't exist on the Wiki.
</p>

@if (permission('WikiCreate'))
    <p>You can create it if you think it is missing.</p>
    <form method="post" action="{{ act('wiki', 'create') }}">
        @csrf
        <x-input.text name="title" :value="$slug_title" label="Page Title" />
        <x-input.textarea name="content_text" label="Page Content" />
        <button type="submit" class="btn btn-primary">Create Page</button>
    </form>
@endif
