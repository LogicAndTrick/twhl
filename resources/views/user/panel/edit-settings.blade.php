@title('Update site settings')
@extends('app')

@section('content')
    <h1>Update site settings: {{ $user->name }}</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('panel', 'index', $user->id) }}">Control Panel</a></li>
        <li class="active">Update Settings</li>
    </ol>

    <form method="post" action="{{ act('panel', 'edit-settings') }}">
        @csrf
        <x-input.hidden name="id" :value="$user" />
        <div class="card">
            <div class="card-header">
                Email
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    This email is what TWHL will use to communicate with you, including password resets.
                    Be very careful that it's valid! If it's not, your account may not be recoverable.
                </div>
                <x-input.text name="email" :value="$user" label="Email address" />
                <div class="alert alert-info">
                    If you aren't afraid of spammers and want others to be able to contact you easily, you can show
                    your email address on your public profile.
                </div>
                <x-input.checkbox name="show_email" :value="$user" label="Show my email address on my public profile" />
            </div>
        </div>
        <div class="text-center m-3">
            <button type="submit" class="btn btn-primary">Update Settings</button>
        </div>
    </form>
@endsection
