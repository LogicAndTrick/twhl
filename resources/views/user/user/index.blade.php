@title('Member list')
@extends('app')

@section('content')
    <h1>
        <span class="fas fa-users"></span>
        TWHL members
    </h1>

    {!! $users->render() !!}

    <div class="row">
        @foreach ($users as $user)
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="d-flex flex-row">
                    <div>
                        <x-avatar :user="$user" type="small" :show-name="false" />
                    </div>
                    <div>
                        <x-avatar :user="$user" type="text" /><br/>
                        Joined: <x-date :date="$user->created_at" />
                        @if (permission('Admin'))
                            <br/>
                            <em>{{ $user->last_access_ip }}</em>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="footer-container">
        {!! $users->render() !!}
    </div>
@endsection