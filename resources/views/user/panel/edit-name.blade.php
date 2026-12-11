@title('Update username: '.$user->name)
@extends('app')

@section('content')
    <h1>Update username: {{ $user->name }}</h1>
    <ol class="breadcrumb">
        <li><a href="{{ act('panel', 'index', $user->id) }}">Control Panel</a></li>
        <li class="active">Update Name</li>
    </ol>

    <div class="alert alert-danger">
        <strong>Careful!</strong>
        This is an administration action. Try not to change people's names
        too often. It's annoying.
    </div>

    <form method="post" action="{{ act('panel', 'edit-name') }}">
        @csrf
        <x-input.hidden name="id" :value="$user" />
        <div class="form-group">
            <strong>Current Username</strong><br>
            {{ $user->name }}
        </div>
        <x-input.text name="new_name" :value="$user->name" label="New Username" />
        <button type="submit" class="btn btn-primary">Update Username</button>
    </form>
@endsection
