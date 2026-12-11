@title('Send private message')
@extends('app')

@section('content')

    <h1>Send private message</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('panel', 'index') }}">Control Panel</a></li>
        <li><a href="{{ act('message', 'index') }}">Private Messages</a></li>
        <li class="active">Send Message</li>
    </ol>

    <form method="post" action="{{ act('message', 'send') }}">
        @csrf
        <x-input.autocomplete name="users[]" url="api/users" :value="$recipients" multiple label="Message recipients" />
        <x-input.text name="subject" label="Subject" />
        <x-input.textarea name="content_text" label="Message content" />
        <button type="submit" class="btn btn-primary">Send Message</button>
    </form>
@endsection
