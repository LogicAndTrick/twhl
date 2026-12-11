@title('Update password: '.$user->name)
@extends('app')

@section('content')
    <h1>Update password: {{ $user->name }}</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('panel', 'index', $user->id) }}">Control Panel</a></li>
        <li class="active">Update Password</li>
    </ol>

    <form method="post" action="{{ act('panel', 'edit-password') }}">
        @csrf
        <x-input.hidden name="id" :value="$user" />
        @if ($need_original)
            <x-input.text name="original_password" type="password" label="Current Password" autocomplete="current-password" />
        @endif
        <x-input.text name="password" type="password" label="New Password" autocomplete="new-password" />
        <x-input.text name="password_confirmation" type="password" label="Confirm New Password" autocomplete="new-password" />
        <button type="submit" class="btn btn-primary">Update Password</button>
    </form>
@endsection
