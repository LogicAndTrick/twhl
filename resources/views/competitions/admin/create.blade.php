@title('Create Competition')
@extends('app')

@section('content')
    <h1>Create new competition</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('competition', 'index') }}">Competitions</a></li>
        <li class="active">Create Competition</li>
    </ol>

    <form method="post" action="{{ act('competition-admin', 'create') }}" enctype="multipart/form-data">
        @csrf
        <x-input.text name="name" field-name="competition_name" label="Competition Name" />
        <?php $status = \App\Models\Competitions\CompetitionStatus::DRAFT; ?>
        @autocomplete(status_id api/competition-statuses $status) = Initial Status
        @autocomplete(type_id api/competition-types) = Competition Type
        @autocomplete(judge_type_id api/competition-judge-types) = Judging Method
        @autocomplete(engines[] api/engines multiple=true) = Allowed Engines
        @autocomplete(judges[] api/users multiple=true) = Judges (if applicable)
        <x-input.textarea name="brief_text" label="Competition Brief" />
        <x-input.text name="open_date" label="Date Open (dd/mm/yyyy)" />
        <x-input.text name="close_date" label="Date Closed (dd/mm/yyyy)" />
        <x-input.text name="voting_close_date" label="Date Voting Closed (if applicable) (dd/mm/yyyy)" />
        <x-input.file name="brief_attachment" accept=".zip,.rar,.7z,.pdf,.png,.jpg,.jpeg" maxsize="16" label="(Optional) Attachment (16mb limit)" />
        @submit = Create Competition
    </form>
@endsection
