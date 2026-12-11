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
        @autocomplete(status_id api/competition-statuses $comp) = Competition Status
        @autocomplete(type_id api/competition-types $comp) = Competition Type
        @autocomplete(judge_type_id api/competition-judge-types $comp) = Judging Method
        @autocomplete(engines[] api/engines multiple=true $comp) = Allowed Engines
        @autocomplete(judges[] api/users multiple=true $comp) = Judges (if applicable)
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
        @submit = Edit Competition
    </form>
@endsection
