@title('Manage API keys: '.$user->name)
@extends('app')

@section('content')
    <h1>Manage API keys: {{ $user->name }}</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('panel', 'index', $user->id) }}">Control Panel</a></li>
        <li class="active">Manage API keys</li>
    </ol>

    <p>
        <a href="{{ url('/wiki/page/TWHL_API_Documentation') }}">See this page for how to use the API.</a>
    </p>

    <h2>Active API Keys</h2>
    <table class="table">
        <tr>
            <th>Key</th>
            <th>Generated</th>
            <th></th>
        </tr>
        @foreach ($user->api_keys as $key)
            <tr>
                <td>
                    <p class="mb-0"><code>{{ $key->key }}</code></p>
                    <em>Context: {{ $key->app }}</em>
                </td>
                <td>
                    <x-date :date="$key->created_at" /><br>
                    from {{ $key->ip }}
                </td>
                <td>
                    <form method="post" action="{{ act('panel', 'delete-key') }}">
                        @csrf
                        <x-input.hidden name="id" :value="$key" />
                        <button class="btn btn-danger btn-xs" type="submit">
                            <span class="fas fa-xmark"></span>
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>

    <h2>Generate a new API key</h2>
    <form method="post" action="{{ act('panel', 'add-key') }}">
        @csrf
        <x-input.hidden name="id" :value="$user" />
        <x-input.text name="app" label="Context (what the key will be used for)" />
        <button type="submit" class="btn btn-primary">Create Key</button>
    </form>
@endsection
