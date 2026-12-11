@title('Add vault item review: '.$item->name)
@extends('app')

@section('content')
    <h1>Add vault item review</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('vault', 'index') }}">Vault</a></li>
        <li><a href="{{ act('vault', 'view', $item->id) }}">{{ $item->name }}</a></li>
        <li class="active">Add Review</li>
    </ol>

    <div class="alert alert-info">
        <h2>
            Reviewing: {{ $item->name }}
            by <x-avatar :user="$item->user" type="inline" />
        </h2>
        <p>
            Reviews allow you to rate a map in more depth than a regular comment.
            If you have not yet added a star rating to the map, posting a review will
            automatically assign a star rating based on your review score.
            (0% - 20% = 1 star, 20 - 40% = 2 stars, etc)
        </p>
    </div>

    <form method="post" action="{{ act('vault-review', 'create') }}">
        @csrf
        <x-input.hidden name="item_id" :value="$item->id" />
        <div class="row">
            <div class="col-md-2 col-sm-4 col-xs-6">
                <h3 class="review-scores-label">Scores:</h3>
            </div>
            <div class="col-md-2 col-sm-4 col-xs-6">
                <x-input.text name="score_architecture" type="number" min="0" max="10" step="any" label="Architecture (0-10)" />
            </div>
            <div class="col-md-2 col-sm-4 col-xs-6">
                <x-input.text name="score_texturing" type="number" min="0" max="10" step="any" label="Texturing (0-10)" />
            </div>
            <div class="col-md-2 col-sm-4 col-xs-6">
                <x-input.text name="score_ambience" type="number" min="0" max="10" step="any" label="Ambience (0-10)" />
            </div>
            <div class="col-md-2 col-sm-4 col-xs-6">
                <x-input.text name="score_lighting" type="number" min="0" max="10" step="any" label="Lighting (0-10)" />
            </div>
            <div class="col-md-2 col-sm-4 col-xs-6">
                <x-input.text name="score_gameplay" type="number" min="0" max="10" step="any" label="Gameplay (0-10)" />
            </div>
        </div>

        <x-input.textarea name="content_text" label="Review Content" />

        <button type="submit" class="btn btn-primary">Add Review</button>
    </form>

@endsection
