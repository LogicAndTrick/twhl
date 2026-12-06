@title('User: '.$user->name)
@extends('app')

@section('content')
    <h1>
        <span class="fas fa-user"></span>
        {{ $user->name }}
        @if (permission('Admin') || (Auth::user() && Auth::id() == $user->id))
            <a href="{{ act('panel', 'index', $user->id) }}" class="btn btn-xs btn-outline-info">
                <span class="fas fa-gear"></span>
                {{ (Auth::user() && Auth::id() == $user->id) ? 'My' : $user->name."'s" }} Control Panel
            </a>
        @endif
    </h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('user', 'index') }}">Users</a></li>
        <li class="active">View Profile</li>
    </ol>

    <div class="card">
        <div class="card-body">
            @include('user._profile', [ 'user' => $user ])
        </div>
    </div>

    <div class="row">

        <div class="col-md-6">
            <h2>
                <span class="fas fa-database"></span>
                Recent Vault Items
                <a class="btn btn-outline-primary btn-xs" href="{{ act('vault', 'index').'?users='.$user->id }}">See All</a>
            </h2>

            <div class="row vault-list pt-0">
                @forelse ($vault_items as $item)
                    <div class="col d-flex">
                        <a href="{{ act('vault', 'view', $item->id) }}" class="tile vault-item">
                            <span class="tile-heading">
                                <img class="game-icon" src="{{ $item->game->getIconUrl() }}" alt="{{ $item->game->name }}" title="{{ $item->game->name }}" />
                                <span title="{{ $item->name }}">{{ $item->name }}</span>
                            </span>
                            <span class="tile-main">
                                <img alt="{{ $item->name }}" src="{{ asset($item->getMediumAsset()) }}">
                            </span>
                            <span class="tile-title">By <x-avatar :user="$item->user" type="inline" :link="false" /></span>
                            <span class="tile-subtitle">
                                <x-date :date="$item->created_at" /> &bull;
                                <span class="stars">
                                    @if ($item->flag_ratings && $item->stat_ratings > 0)
                                        @foreach ($item->getRatingStars() as $star)
                                            <img src="{{ asset('images/stars/rating_'.$star.'.svg') }}" alt="{{ $star }} star" />
                                        @endforeach
                                        ({{$item->stat_ratings}})
                                    @elseif ($item->flag_ratings)
                                        No Ratings Yet
                                    @else
                                        Ratings Disabled
                                    @endif
                                </span>
                            </span>
                        </a>
                    </div>
                @empty
                    <div class="col text-center">
                        <em>None!</em>
                    </div>
                @endforelse
            </div>

        </div>

        <div class="col-md-6">
            <h2>
                <span class="fas fa-quote-left"></span>
                Recent Journals
                <a class="btn btn-outline-primary btn-xs" href="{{ act('journal', 'index').'?user='.$user->id }}">See All</a>
            </h2>

            <div class="journals">
                @forelse ($journals as $journal)
                    <div class="slip position-relative">
                        <div class="slip-avatar">
                            <x-avatar :user="$journal->user" type="small" :link="false" :show-name="false" />
                        </div>
                        <div class="slip-content">
                            <div class="slip-title">
                                {{ $journal->getTitle() }}
                            </div>
                            <div class="slip-subtitle">
                                <x-avatar :user="$journal->user" type="text" :link="false" /> &bull;
                                <x-date :date="$journal->created_at" />
                            </div>
                            <div class="bbcode {{$journal->user->getClasses()}}">
                                {!! bbcode_excerpt($journal->content_text, 200, 'inline') !!}
                            </div>
                            <a href="{{ act('journal', 'view', $journal->id) }}" class="stretched-link"></a>
                        </div>
                    </div>
                @empty
                    <div class="col text-center">
                        <em>None!</em>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
@endsection
