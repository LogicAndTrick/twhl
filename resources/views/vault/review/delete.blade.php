@title('Delete vault item review for: '.$item->name)
@extends('app')

@section('content')
    <h1>Delete Vault Item Review by <x-avatar :user="$review->user" type="inline" /></h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('vault', 'index') }}">Vault</a></li>
        <li><a href="{{ act('vault', 'view', $item->id) }}">{{ $item->name }}</a></li>
        <li class="active">Delete Review</li>
    </ol>

    <form method="post" action="{{ act('vault-review', 'delete') }}">
        @csrf
        <x-input.hidden name="id" :value="$review" />
        <p>You are about to delete this review. If you proceed, the review will no longer be available on TWHL. Are you sure?</p>
        <button type="submit" class="btn btn-primary">Delete Review</button>
    </form>

@endsection
