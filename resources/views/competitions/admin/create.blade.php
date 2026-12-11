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
        <x-input.autocomplete name="status_id" url="api/competition-statuses" :value="$status" label="Initial Status" />
        <x-input.autocomplete name="type_id" url="api/competition-types" label="Competition Type" />
        <x-input.autocomplete name="judge_type_id" url="api/competition-judge-types" label="Judging Method" />
        <x-input.autocomplete name="engines[]" url="api/engines" multiple label="Allowed Engines" />
        <x-input.autocomplete name="judges[]" url="api/users" multiple label="Judges (if applicable)" />
        <x-input.textarea name="brief_text" label="Competition Brief" />
        <x-input.text name="open_date" label="Date Open (dd/mm/yyyy)" />
        <x-input.text name="close_date" label="Date Closed (dd/mm/yyyy)" />
        <x-input.text name="voting_close_date" label="Date Voting Closed (if applicable) (dd/mm/yyyy)" />
        <x-input.file name="brief_attachment" accept=".zip,.rar,.7z,.pdf,.png,.jpg,.jpeg" maxsize="16" label="(Optional) Attachment (16mb limit)" />
        <button type="submit" class="btn btn-primary">Create Competition</button>
    </form>
@endsection
