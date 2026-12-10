@title('Login')
@extends('app')

@section('content')
    <h1>
        <span class="far fa-circle-user"></span>
        Login to TWHL
    </h1>

    <div class="row">
        <div class="col-xl-4 offset-xl-4 col-md-6 offset-md-3">
            <form method="post" action="{{ act('auth', 'login') }}">
                @csrf
                <?php $login_form_checked = true; ?>
                <x-input.text name="email" label="Email or Username" />
                <x-input.text name="password" type="password" label="Password" autocomplete="current-password" />
                <x-input.checkbox name="remember" :value="$login_form_checked" label="Remember Me" />
                <div>
                    <button type="submit" class="btn btn-primary">Login</button>
                    <a class="btn btn-link" href="{{ url('/password/email') }}">Forgot Your Password?</a>
                </div>
            </form>
        </div>
    </div>
@endsection
