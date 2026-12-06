@title('News posts')
@extends('app')

@section('content')
    <h1>
        <span class="far fa-newspaper"></span>
        News posts
        @if (permission('NewsAdmin'))
            <a class="btn btn-outline-primary btn-xs" href="{{ act('news', 'create') }}"><span class="fas fa-plus"></span> Create new news post</a>
        @endif
    </h1>

    {!! $newses->render() !!}

    <div class="news-list">
        @foreach ($newses as $news)
            <div class="slot" id="news-{{ $news->id }}">
                <div class="slot-heading">
                    <div class="slot-avatar">
                        <x-avatar :user="$news->user" type="small" :show-name="false" />
                    </div>
                    <div class="slot-title">
                        <a href="{{ act('news', 'view', $news->id) }}">{{ $news->title }}</a>
                        @if (permission('NewsAdmin'))
                            <a href="{{ act('news', 'delete', $news->id) }}" class="btn btn-outline-danger btn-xs"><span class="fas fa-xmark"></span> Delete</a>
                            <a href="{{ act('news', 'edit', $news->id) }}" class="btn btn-outline-primary btn-xs"><span class="fas fa-pencil"></span> Edit</a>
                        @endif
                    </div>
                    <div class="slot-subtitle">
                        <x-avatar :user="$news->user" type="text" /> &bull;
                        <x-date :date="$news->created_at" /> &bull;
                        <a href="{{ act('news', 'view', $news->id) }}">
                            <span class="fas fa-comment"></span>
                            {{ $news->stat_comments }} comment{{$news->stat_comments==1?'':'s'}}
                        </a>
                    </div>
                </div>
                <div class="slot-main">
                    <div class="bbcode">{!! $news->content_html !!}</div>
                    @include('reactions.list', [ 'type' => App\Models\Reactions\Reaction::NEWS, 'item' => $news ])
                </div>
            </div>
        @endforeach
    </div>

    <div class="footer-container">
        {!! $newses->render() !!}
    </div>
@endsection