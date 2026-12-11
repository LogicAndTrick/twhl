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
        @autocomplete(users[] api/users $recipients multiple=true) = Message recipients
        <x-input.text name="subject" label="Subject" />
        <x-input.textarea name="content_text" label="Message content" />
        @submit = Send Message
    </form>
@endsection
