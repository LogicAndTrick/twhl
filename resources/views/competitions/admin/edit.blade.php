@title('Edit Competition: '.$comp->name)
@extends('app')

@section('content')
    <h1>Edit competition: {{ $comp->name }}</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('competition', 'index') }}">Competitions</a></li>
        <li><a href="{{ act('competition', 'brief', $comp->id) }}">{{ $comp->name}}</a></li>
        <li class="active">Edit</li>
    </ol>

    <form method="post" action="{{ act('competition-admin', 'edit') }}" enctype="multipart/form-data">
        @csrf
        <x-input.hidden name="id" :value="$comp" />
        <x-input.text name="name" field-name="competition_name" :value="$comp" label="Competition Name" />
        <x-input.autocomplete name="status_id" url="api/competition-statuses" :value="$comp" label="Competition Status" />
        <x-input.autocomplete name="type_id" url="api/competition-types" :value="$comp" label="Competition Type" />
        <x-input.autocomplete name="judge_type_id" url="api/competition-judge-types" :value="$comp" label="Judging Method" />
        <x-input.autocomplete name="engines[]" url="api/engines" :value="$comp" multiple label="Allowed Engines" />
        <x-input.autocomplete name="judges[]" url="api/users" :value="$comp" multiple label="Judges (if applicable)" />
        <x-input.textarea name="brief_text" :value="$comp" label="Competition Brief" />
        <x-input.text name="open_date" :value="$comp" format="d/m/Y" label="Date Open (dd/mm/yyyy)" />
        <x-input.text name="close_date" :value="$comp" format="d/m/Y" label="Date Closed (dd/mm/yyyy)" />
        <x-input.text name="voting_close_date" :value="$comp" format="d/m/Y" label="Date Voting Closed (if applicable) (dd/mm/yyyy)" />
        <x-input.file name="brief_attachment" accept=".zip,.rar,.7z,.pdf,.png,.jpg,.jpeg" maxsize="16" label="(Optional) Attachment (16mb limit)" />
        @if ($comp->brief_attachment)
            <p>Current Attachment: {{ $comp->brief_attachment }}</p>
            <x-input.checkbox name="delete_attachment" label="Delete the attachment" />
        @endif
        <x-input.textarea name="results_intro_text" :value="$comp" label="Results Intro Text (required to close)" />
        <x-input.textarea name="results_outro_text" :value="$comp" label="Results Outro Text (optional)" />
        <button type="submit" class="btn btn-primary">Edit Competition</button>
    </form>
@endsection
