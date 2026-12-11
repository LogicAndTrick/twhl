@title('Obliterate user: '.$user->name)
@extends('app')

@section('content')
    <h1>Obliterate user: <x-avatar :user="$user" type="inline" /></h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('panel', 'index', $user->id) }}">Control Panel</a></li>
        <li class="active">Obliterate</li>
    </ol>

    <div class="alert alert-danger">
        <h2 style="font-size: 2em;">Obliteration cannot be reversed!</h2>
        <p>
            Obliterating users should be reserved exclusively for spammers!
            It will delete all content that the user has ever posted,
            and will permanently ban the user's IP address.
            This is an extreme option and should not be taken lightly.
        </p>
        <p>
            This is an administration action.
        </p>
    </div>

    <h2>Please confirm the obliteration of <x-avatar :user="$user" type="inline" /></h2>
    <form method="post" action="{{ act('panel', 'obliterate') }}">
        @csrf
        <x-input.hidden name="id" :value="$user" />
        <x-input.checkbox name="sure" label="I want to obliterate this user, which will delete all their data and ban them." />
        <x-input.checkbox name="sure_confirmation" label="Double check: I'm definitely sure that I want to obliterate this user!" />
        <button type="submit" class="btn btn-primary">Obliterate User - THIS ACTION CANNOT BE REVERSED!</button>
    </form>
@endsection
