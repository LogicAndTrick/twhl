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
        <div class="row">
            <div class="col-md-6">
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
            </div>
            <div class="col-md-6">
                <div class="card mt-3 mt-md-0">
                    <div class="card-header">
                        Time Zone
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            Dates and times on the site will use the time zone you select.
                            If you're not sure what time zone you live in, <a href="https://www.timeanddate.com/time/map/" target="_blank" rel="noopener noreferrer"><strong>use this map</strong></a> to find out.
                            TWHL doesn't support daylight savings time, so you should change your time zone manually if you want it to change.
                        </div>
                        <x-input.select name="timezone" :items="$zones" :value="$user" label="Time Zone" />
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center m-3">
            <button type="submit" class="btn btn-primary">Update Settings</button>
        </div>
    </form>
@endsection
