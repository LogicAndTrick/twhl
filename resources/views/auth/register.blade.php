@title('Register Account')
@extends('app')

@section('scripts')
    {!! ReCaptcha::htmlScriptTagJsApi() !!}
@endsection

@section('content')

    <h1>
        <span class="fas fa-user-plus"></span>
        Register a TWHL account
    </h1>

    <div class="row">
        <div class="col-xl-4 offset-xl-4 col-md-6 offset-md-3">
            <form method="post" action="{{ act('auth', 'register') }}">
                @csrf
                <x-input.text name="name" label="Username" />

                <hr/>
                <p class="text-info">
                    Your email address is the only way we can contact you if you forget your password.
                    Please make sure it's correct!
                </p>
                <x-input.text name="email" label="Email" />
                <x-input.text name="email_confirmation" label="Confirm Email" />
                <hr/>

                <x-input.text name="password" type="password" label="Password" autocomplete="new-password" />
                <x-input.text name="password_confirmation" type="password" label="Confirm Password" autocomplete="new-password" />
                <hr/>

                <div class="d-flex justify-content-center">
                    {!! ReCaptcha::htmlFormSnippet() !!}
                </div>
                @error('g-recaptcha-response')
                    <p class="help-block text-danger">Please check the box to prove that you're not a robot.</p>
                @enderror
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
                    <button type="submit" class="btn btn-primary">Register</button>
                </div>
            </form>
        </div>
    </div>
@endsection
