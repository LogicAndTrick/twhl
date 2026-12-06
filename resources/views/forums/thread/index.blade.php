@title('Forum threads')
@extends('app')

@section('content')

    <h1>Forum threads</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('forum', 'index') }}">Forums</a></li>
        @if ($user)
            <li><a href="{{ act('thread', 'index') }}">Threads</a></li>
            <li class="active">Posted by <x-avatar :user="$user" type="inline" /></li>
        @else
            <li class="active">Threads</li>
        @endif
    </ol>

    {!! $threads->render() !!}

    <table class="table table-striped thread-listing">
        <thead>
            <tr>
                <th class="col-icon"></th>
                <th class="col-topic">Topic</th>
                <th class="col-forum hidden-md-down">Forum</th>
                <th class="col-posts">Posts</th>
                <th class="col-last-post"><span class="hidden-xs">Last Post</span></th>
                @if (permission('ForumAdmin'))
                    <th class="col-mod"></th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach ($threads as $thread)
                <tr>
                    <td class="col-icon">
                        <a class="thread-title" href="{{ act('thread', 'view', $thread->id) }}?page=last">
                            <span class="forum-icon {{ $thread->getIconClasses() }}"></span>
                        </a>
                    </td>
                    <td class="col-topic">
                        <span class="hidden-md-up">
                            <a class="thread-title" href="{{ act('thread', 'view', $thread->id) }}?page=last">
                                <span class="forum-icon {{ $thread->getIconClasses() }}"></span>
                            </a>
                        </span>
                        <a class="thread-title" href="{{ act('thread', 'view', $thread->id) }}">{{ $thread->title }}</a><br/>
                        <x-avatar :user="$thread->user" type="text" />, <x-date :date="$thread->created_at" />
                        <div class="hidden-lg-up">
                            In <a href="{{ act('forum', 'view', $thread->forum->slug) }}">{{ $thread->forum->name }}</a>
                        </div>
                        <div class="hidden-md-up">
                            <span class="posts">{{ $thread->stat_posts }} {{ ($thread->stat_posts == 1 ? 'reply' : 'replies') }}</span> &bull;
                            <span class="views">{{ $thread->stat_views }} {{ ($thread->stat_views == 1 ? 'view' : 'views') }}</span>
                        </div>
                    </td>
                    <td class="col-forum hidden-md-down">
                        <a href="{{ act('forum', 'view', $thread->forum->slug) }}">{{ $thread->forum->name }}</a>
                    </td>
                    <td class="col-posts">
                        <span class="posts">{{ $thread->stat_posts }} {{ ($thread->stat_posts == 1 ? 'reply' : 'replies') }}</span><br/>
                        <span class="views">{{ $thread->stat_views }} {{ ($thread->stat_views == 1 ? 'view' : 'views') }}</span>
                    </td>
                    <td class="col-last-post">
                        @if ($thread->last_post)
                            <x-avatar :user="$thread->last_post->user" type="small" :show-name="false" />
                            <x-avatar :user="$thread->last_post->user" type="text" /><br/>
                            <a href="{{ act('thread', 'view', $thread->id) }}?page=last#post-{{ $thread->last_post->id }}">{{ $thread->last_post->created_at->diffForHumans() }}</a>
                        @endif
                    </td>
                    @if (permission('ForumAdmin'))
                        <td class="col-mod">
                            @if ($thread->deleted_at)
                                <a href="{{ act('thread', 'restore', $thread->id) }}" class="btn btn-xs btn-outline-info"><span class="fas fa-arrow-rotate-right"></span></a>
                            @else
                                <a href="{{ act('thread', 'edit', $thread->id) }}" class="btn btn-xs btn-outline-primary"><span class="fas fa-pencil"></span></a>
                                <a href="{{ act('thread', 'delete', $thread->id) }}" class="btn btn-xs btn-outline-danger"><span class="fas fa-xmark"></span></a>
                            @endif
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer-container">
        {!! $threads->render() !!}
    </div>
@endsection
