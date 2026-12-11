@title('Message thread: '.$thread->subject)
@extends('app')

@section('content')

    <h1>
        Message thread: {{ $thread->subject }}
        <a href="{{ act('message', 'delete', $thread->id) }}" class="btn btn-outline-danger btn-xs"><span class="fas fa-xmark"></span> Delete</a>
    </h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('panel', 'index') }}">Control Panel</a></li>
        <li><a href="{{ act('message', 'index') }}">Private Messages</a></li>
        <li class="active">View Message</li>
    </ol>

    <div class="message-thread">
        @foreach ($thread->messages->sortBy('created_at') as $message)
            <?php $expand = $message->id == $thread->last_message_id || array_search($message->id, $unread) !== false; ?>
            <div class="message">
                <div class="sender-info {{ $expand ? '' : 'collapsed' }}" data-bs-toggle="collapse" data-bs-target="#message-{{ $message->id }}">
                    <x-avatar :user="$message->user" type="inline" />
                    <x-date :date="$message->created_at" />
                    <span class="collapsed-only"></span>
                </div>
                <div class="message-content collapse {{ $expand ? 'show' : '' }}" id="message-{{ $message->id }}">
                    <div class="bbcode {{$message->user->getClasses()}}">{!! $message->content_html !!}</div>
                </div>
            </div>
            <script type="text/javascript">
            {
                const messageId = {{ $message->id }};
                const msg = document.getElementById(`message-${messageId}`);
                const collapsed = document.querySelector(`[data-bs-target="#message-${messageId}"] .collapsed-only`);
                if (collapsed && msg) collapsed.textContent = msg.textContent;
            }
            </script>
        @endforeach
    </div>

    <h2>Post a Reply</h2>

    <ul class="inline-bullet message-thread-participants">
        <li>Thread participants</li>
        @foreach ($thread->participants as $p)
            <li><x-avatar :user="$p" type="inline" /></li>
        @endforeach
    </ul>
    <form method="post" action="{{ act('message', 'send') }}">
        @csrf
        <x-input.hidden name="id" :value="$thread" />
        <x-input.autocomplete name="users[]" url="api/users" multiple="true" label="Invite additional users to this thread" />
        <x-input.textarea name="content_text" label="Message content" />
        <button type="submit" class="btn btn-primary">Send Message</button>
    </form>

@endsection
