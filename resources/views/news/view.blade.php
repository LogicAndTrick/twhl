@title('News post: '.$news->title)
@extends('app')

<?php
    $meta_title = $news->title;
    $meta_description = $news->content_text;
?>

@section('content')
    <h1>
        {{ $news->title }}
        @if (permission('NewsAdmin'))
            <a href="{{ act('news', 'delete', $news->id) }}" class="btn btn-outline-danger btn-xs"><span class="fas fa-xmark"></span></a>
            <a href="{{ act('news', 'edit', $news->id) }}" class="btn btn-outline-primary btn-xs"><span class="fas fa-pencil"></span></a>
        @endif
    </h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('news', 'index') }}">News</a></li>
        <li class="active">View News Post</li>
    </ol>

    <div class="slot">
        <div class="slot-heading">
            <div class="slot-avatar hidden-md-up">
                <x-avatar :user="$news->user" type="small" :show-name="false" />
            </div>
            <div class="slot-title hidden-md-up">
                <x-avatar :user="$news->user" type="text" />
            </div>
            <div class="slot-subtitle">
                Posted <x-date :date="$news->created_at" />
            </div>
        </div>
        <div class="slot-row">
            <div class="slot-left hidden-sm-down">
                <x-avatar :user="$news->user" type="full" />
            </div>
            <div class="slot-main">
                <div class="bbcode">{!! $news->content_html !!}</div>
                @include('reactions.list', [ 'type' => App\Models\Reactions\Reaction::NEWS, 'item' => $news ])
            </div>
        </div>
    </div>

    @include('comments.list', [ 'article' => $news, 'comments' => $comments, 'article_type' => \App\Models\Comments\Comment::NEWS, 'article_id' => $news->id ])
@endsection
