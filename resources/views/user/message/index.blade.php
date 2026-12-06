@title('Private messages')
@extends('app')

@section('content')

    <h1>
        <span class="fas fa-envelope"></span>
        Messages: {{ $user->name }}
        @if (Auth::id() == $user->id)
            <a href="{{ act('message', 'send') }}" class="btn btn-outline-info btn-xs"><span class="fas fa-envelope"></span> Send New Message</a>
        @endif
    </h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('panel', 'index', $user->id) }}">Control Panel</a></li>
        <li class="active">Private Messages</li>
    </ol>

    {!! $threads->render() !!}

    <div class="alert alert-info">
        Messages allow you to have private conversations with other TWHL members.
        You can even invite multiple people to join your conversation.
        It's basically the same as email, except less convenient! Enjoy!
    </div>

    <table class="table table-striped table-bordered message-list">
        <thead>
            <tr>
                <th>Subject</th>
                <th>Last Message</th>
                <th class="col-mod"></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($threads as $thread)
                <?php $is_unread = array_search($thread->id, $unread) !== false; ?>
                <tr class="{{ $is_unread ? 'unread' : '' }}">
                    <td>
                        @if ($is_unread)
                            <span class="fas fa-triangle-exclamation"></span>
                        @endif
                        <a href="{{ act('message', 'view', $thread->id) }}">{{ $thread->subject }}</a>
                    </td>
                    <td>
                        <x-date :date="$thread->last_message->created_at" /> by
                        <x-avatar :user="$thread->last_message->user" type="inline" />
                    </td>
                    <td class="col-mod">
                        <a href="{{ act('message', 'delete', $thread->id) }}" class="btn btn-danger btn-xs"><span class="fas fa-xmark"></span></a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {!! $threads->render() !!}

@endsection
