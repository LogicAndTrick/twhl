@title('Reset Password')
@extends('app')

@section('content')
    <h1>
        <span class="fas fa-life-ring"></span>
        Reset password
    </h1>
    <div class="row">
        <div class="col-xl-4 offset-xl-4 col-md-6 offset-md-3">
            <form method="post" action="{{ act('password', 'reset') }}">
                @csrf
                <x-input.hidden name="token" :value="$token" />
                <x-input.text name="email" label="Email" />
                <x-input.text name="password" type="password" label="New Password" autocomplete="new-password" />
                <x-input.text name="password_confirmation" type="password" label="Confirm Password" autocomplete="new-password" />

                <div class="text-center">
                    <button type="submit" class="btn btn-primary">Reset Password</button>
                </div>
            </form>
        </div>
    </div>
@endsection
