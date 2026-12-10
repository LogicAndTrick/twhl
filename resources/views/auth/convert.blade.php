@title('Welcome Back!')
@extends('app')

@section('content')

    <h1>
        <span class="far fa-face-smile"></span>
        Welcome to the new and exciting TWHL!
    </h1>

    <div class="alert alert-info">
        <p class="mb-0">
            Welcome back to TWHL! Please take a moment to confirm your details.
            <strong>For security reasons, your password must be reset to use the site,</strong>
            but you can use the same password if you want to.
        </p>
    </div>
    <div class="row">
        <div class="col-xl-4 offset-xl-4 col-md-6 offset-md-3">
            <form method="post" action="{{ act('auth', 'convert') }}">
                @csrf

                <p class="text-info">
                    Your email address is the only way we can contact you if you forget your password.
                    Please make sure it's correct!
                </p>
                <x-input.text name="email" :value="$user" label="Email" />
                <hr/>


                <p class="text-info">
                    Your password must be reset to use TWHL's new encryption method.
                    You can reset to the same password if you want to.
                </p>
                <x-input.text name="old_password" type="password" label="Current Password" autocomplete="current-password" />
                <x-input.text name="password" type="password" label="New Password" autocomplete="new-password" />
                <x-input.text name="password_confirmation" type="password" label="Confirm New Password" autocomplete="new-password" />
                <hr/>

                <p>
                    TWHL has some simple rules that we expect our users to follow.
                    <a href="{{ url('/wiki/page/TWHL:_Site_Rules') }}">You can read them here,</a>
                    but the basic summary is:
                </p>
                <ol>
                    <li>Be respectful and inclusive.</li>
                    <li>Be nice.</li>
                    <li>No piracy.</li>
                    <li>No spam.</li>
                </ol>
                <x-input.checkbox name="agree_rules" label="I agree to follow the rules of the site" />
                <hr/>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary">Continue</button>
                </div>
            </form>
        </div>
    </div>
@endsection
