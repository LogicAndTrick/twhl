@title('Manage bans: '.$user->name)
@extends('app')

@section('content')
    <h1>Manage bans: {{ $user->name }}</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('panel', 'index', $user->id) }}">Control Panel</a></li>
        <li class="active">Manage Bans</li>
    </ol>

    <h2>Ban History</h2>
    <table class="table">
        <tr>
            <th>Status</th>
            <th>Reason</th>
            <th>IP</th>
            <th>Start Time</th>
            <th>End Time</th>
            <th></th>
        </tr>
        @foreach ($bans as $ban)
            <tr>
                <td>{{ $ban->isActive() ? 'Active Ban' : 'Expired Ban' }}</td>
                <td>{{ $ban->reason }}</td>
                <td>{{ $ban->ip }}</td>
                <td>{{ $ban->created_at->format('Y-m-d H:i:s') }}Z ({{ $ban->created_at->diffForHumans() }})</td>
                <td>{{ !$ban->ends_at ? 'Never' : $ban->ends_at->format('Y-m-d H:i:s') . 'Z (' . $ban->ends_at->diffForHumans() . ')' }}</td>
                <td>
                    <form method="post" action="{{ act('panel', 'delete-ban') }}">
                        @csrf
                        <x-input.hidden name="id" :value="$ban" />
                        <button class="btn btn-danger btn-xs" type="submit">
                            <span class="fas fa-xmark"></span>
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>

    <div class="alert alert-danger">
        <strong>Careful!</strong>
        This is an administration action.
        Banning people shouldn't be done without good reason. Make sure the reason
        clearly explains why the user was banned.
    </div>

    <h2>Ban This User</h2>
    <form method="post" action="{{ act('panel', 'add-ban') }}">
        @csrf
        <x-input.hidden name="id" :value="$user" />
        <x-input.text name="reason" label="Reason" />
        <x-input.text name="duration" label="Number of units" />
        <div class="form-group">
            <label for="unit">Unit</label>
            <select class="form-select" id="unit" name="unit">
                <option value="1">Hour</option>
                <option value="24" selected>Day</option>
                <option value="{{ 24 * 7 }}">Week</option>
                <option value="{{ 24 * 30 }}">Month</option>
                <option value="{{ 24 * 365 }}">Year</option>
                <option value="-1">Forever</option>
            </select>
        </div>
        <x-input.checkbox name="ip_ban" label="Also ban by IP address (prevent anonymous log in)" />
        <button type="submit" class="btn btn-primary">Ban User</button>
    </form>
@endsection
