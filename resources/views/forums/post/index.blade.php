@title('Forum posts')
@extends('app')

@section('content')
    <h1>Forum posts</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('forum', 'index') }}">Forums</a></li>
        @if ($user)
            <li><a href="{{ act('post', 'index') }}">Posts</a></li>
            <li class="active">Posted by <x-avatar :user="$user" type="inline" /></li>
        @else
            <li class="active">Posts</li>
        @endif
    </ol>

    {!! $posts->render() !!}

    <div class="post-listing">
        @foreach ($posts as $post)
            <?php $thread = $post->thread; ?>
            <div class="slot post" id="post-{{ $post->id }}">
                @if ($thread != null)
                    <div class="slot-heading">
                        <div class="slot-avatar hidden-md-up">
                            <x-avatar :user="$post->user" type="small" :show-name="false" />
                        </div>
                        <div class="slot-title hidden-md-up">
                            <x-avatar :user="$post->user" type="text" />
                            <div class="float-end">
                                @if ($post->isEditable($post->thread))
                                    <a href="{{ act('post', 'edit', $post->id) }}" class="btn btn-xs btn-outline-primary">
                                        <span class="fas fa-pencil"></span>
                                        <span class="hidden-xs-down">Edit</span>
                                    </a>
                                @endif
                                @if (permission('ForumAdmin'))
                                    <a href="{{ act('post', 'delete', $post->id) }}" class="btn btn-xs btn-outline-danger">
                                        <span class="fas fa-xmark"></span>
                                        <span class="hidden-xs-down">Delete</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                        <div class="slot-subtitle">
                            Posted <x-date :date="$post->created_at" />
                            <br class="hidden-md-up" />
                            in <a href="{{ act('thread', 'view', $post->thread_id) }}">{{ $post->thread->title }}</a>
                            @auth
                                <a class="float-end" href="{{ act('thread', 'locate-post', $post->id) }}">Post #{{ $post->id }}</a>
                            @endauth
                        </div>
                    </div>
                    <div class="slot-row">
                        <div class="slot-main">
                            <div class="bbcode post-content {{$post->user->getClasses()}}">{!! $post->content_html !!}</div>
                            @include('reactions.list', [ 'type' => App\Models\Reactions\Reaction::FORUM_POST, 'item' => $post ])
                        </div>
                        <div class="slot-right hidden-sm-down">
                            <x-avatar :user="$post->user" type="full" />
                            @if ($post->isEditable($post->thread))
                                <a href="{{ act('post', 'edit', $post->id) }}" class="btn btn-xs btn-outline-primary">
                                    <span class="fas fa-pencil"></span>
                                    Edit
                                </a>
                            @endif
                            @if (permission('ForumAdmin'))
                                <a href="{{ act('post', 'delete', $post->id) }}" class="btn btn-xs btn-outline-danger">
                                    <span class="fas fa-xmark"></span>
                                    Delete
                                </a>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="text-center m-2 font-italic">
                        This post was made on a thread that has been deleted.
                    </div>
                @endif
            </div>
        @endforeach
    </div>
    <div class="footer-container">
        {!! $posts->render() !!}
    </div>
@endsection
