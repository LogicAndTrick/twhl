@title('Journal: '.$journal->getTitle().' by '.$journal->user->name)
@extends('app')

<?php
    $meta_title = $journal->getTitle().' by '.$journal->user->name;
    $meta_description = $journal->content_text;
?>

@section('content')
    <h1>
        {{ $journal->getTitle() }}
        @if ($journal->isEditable())
            <a href="{{ act('journal', 'delete', $journal->id) }}" class="btn btn-outline-danger btn-xs"><span class="fas fa-xmark"></span> Delete</a>
            <a href="{{ act('journal', 'edit', $journal->id) }}" class="btn btn-outline-primary btn-xs"><span class="fas fa-pencil"></span> Edit</a>
        @endif
    </h1>
    <ol class="breadcrumb">
        <li><a href="{{ act('journal', 'index') }}">Journals</a></li>
        <li class="active">View Journal</li>
    </ol>
    <div class="slot">
        <div class="slot-heading">
            <div class="slot-avatar hidden-md-up">
                <x-avatar :user="$journal->user" type="small" :show-name="false" />
            </div>
            <div class="slot-title hidden-md-up">
                <x-avatar :user="$journal->user" type="text" />
            </div>
            <div class="slot-subtitle">
                Posted <x-date :date="$journal->created_at" />
            </div>
        </div>
        <div class="slot-row">
            <div class="slot-left hidden-sm-down">
                <x-avatar :user="$journal->user" type="full" />
            </div>
            <div class="slot-main">
                <div class="bbcode {{$journal->user->getClasses()}}">{!! $journal->content_html !!}</div>
                @include('reactions.list', [ 'type' => App\Models\Reactions\Reaction::JOURNAL, 'item' => $journal ])
            </div>
        </div>
    </div>
    @include('comments.list', [ 'article' => $journal, 'comments' => $comments, 'article_type' => \App\Models\Comments\Comment::JOURNAL, 'article_id' => $journal->id ])
@endsection