@title('Login')
@extends('app')

@section('content')
    <h1>
        <span class="far fa-circle-user"></span>
        Login to TWHL
    </h1>

    <div class="row">
        <div class="col-xl-4 offset-xl-4 col-md-6 offset-md-3">
            @form(auth/login)
                <?php $login_form_checked = true; ?>
                <x-input.text name="email" label="Email or Username" />
                <x-input.text name="password" type="password" label="Password" autocomplete="current-password" />
                @checkbox(remember $login_form_checked) = Remember Me
                <div>
                    <button type="submit" class="btn btn-primary">Login</button>
                    <a class="btn btn-link" href="{{ url('/password/email') }}">Forgot Your Password?</a>
                </div>
            @endform
        </div>
    </div>
@endsection
