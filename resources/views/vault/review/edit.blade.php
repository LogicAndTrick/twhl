@title('Edit vault item review for: '.$item->name)
@extends('app')

@section('content')
    <h1>Edit vault item review by <x-avatar :user="$review->user" type="inline" /></h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('vault', 'index') }}">Vault</a></li>
        <li><a href="{{ act('vault', 'view', $item->id) }}">{{ $item->name }}</a></li>
        <li class="active">Edit Review</li>
    </ol>

    <form method="post" action="{{ act('vault-review', 'edit') }}">
        @csrf
        <x-input.hidden name="id" :value="$review" />
        <div class="row">
            <div class="col-md-2 col-sm-4 col-xs-6">
                <h3 class="review-scores-label">Scores:</h3>
            </div>
            <div class="col-md-2 col-sm-4 col-xs-6">
                <x-input.text name="score_architecture" :value="$review" type="number" min="0" max="10" step="any" label="Architecture (0-10)" />
            </div>
            <div class="col-md-2 col-sm-4 col-xs-6">
                <x-input.text name="score_texturing" :value="$review" type="number" min="0" max="10" step="any" label="Texturing (0-10)" />
            </div>
            <div class="col-md-2 col-sm-4 col-xs-6">
                <x-input.text name="score_ambience" :value="$review" type="number" min="0" max="10" step="any" label="Ambience (0-10)" />
            </div>
            <div class="col-md-2 col-sm-4 col-xs-6">
                <x-input.text name="score_lighting" :value="$review" type="number" min="0" max="10" step="any" label="Lighting (0-10)" />
            </div>
            <div class="col-md-2 col-sm-4 col-xs-6">
                <x-input.text name="score_gameplay" :value="$review" type="number" min="0" max="10" step="any" label="Gameplay (0-10)" />
            </div>
        </div>

        <x-input.textarea name="content_text" :value="$review" label="Review Content" />

        <button type="submit" class="btn btn-primary">Edit Review</button>
    </form>

@endsection
