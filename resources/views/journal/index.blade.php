@title('Journals')
@extends('app')

@section('content')
    <h1>
        <span class="fas fa-quote-left"></span>
        Journals
        @if (permission('JournalCreate'))
            <a href="{{ act('journal', 'create') }}" class="btn btn-outline-primary btn-xs"><span class="fas fa-plus"></span> Create new journal</a>
        @endif
    </h1>

    @if ($user)
        <ol class="breadcrumb">
            <li><a href="{{ act('journal', 'index') }}">Journals</a></li>
            <li class="active">Posted by <x-avatar :user="$user" type="inline" /></li>
        </ol>
    @endif

    {!! $journals->render() !!}

    <div class="journal-list">
        @foreach ($journals as $journal)
            <div class="slot" id="journal-{{ $journal->id }}">
                <div class="slot-heading">
                    <div class="slot-avatar">
                        <x-avatar :user="$journal->user" type="small" :show-name="false" />
                    </div>
                    <div class="slot-title">
                        <a href="{{ act('journal', 'view', $journal->id) }}">{{ $journal->getTitle() }}</a>
                        @if ($journal->isEditable())
                            <a href="{{ act('journal', 'delete', $journal->id) }}" class="btn btn-outline-danger btn-xs">
                                <span class="fas fa-xmark"></span>
                                <span class="hidden-xs-down">Delete</span>
                            </a>
                            <a href="{{ act('journal', 'edit', $journal->id) }}" class="btn btn-outline-primary btn-xs">
                                <span class="fas fa-pencil"></span>
                                <span class="hidden-xs-down">Edit</span>
                            </a>
                        @endif
                    </div>
                    <div class="slot-subtitle">
                        <x-avatar :user="$journal->user" type="text" /> &bull;
                        <x-date :date="$journal->created_at" /> &bull;
                        <a href="{{ act('journal', 'view', $journal->id) }}">
                            <span class="fas fa-comment"></span>
                            {{ $journal->stat_comments }} comment{{$journal->stat_comments==1?'':'s'}}
                        </a>
                    </div>
                </div>
                <div class="slot-main">
                    <div class="bbcode {{$journal->user->getClasses()}}">{!! $journal->content_html !!}</div>
                    @include('reactions.list', [ 'type' => App\Models\Reactions\Reaction::JOURNAL, 'item' => $journal ])
                </div>
            </div>
        @endforeach
    </div>
    <div class="footer-container">
        {!! $journals->render() !!}
    </div>
@endsection