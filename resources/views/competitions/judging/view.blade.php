@title('Competition judging: '.$comp->name)
@extends('app')

@section('content')
    <h1>
        Competition judging: {{ $comp->name }}

        @if (permission('CompetitionAdmin') && $comp->isJudging())
            <a href="{{ act('competition-judging', 'publish', $comp->id) }}" class="btn btn-outline-info btn-xs"><span class="fas fa-arrow-right"></span> Publish Results</a>
        @endif
        <a href="{{ act('competition-judging', 'preview', $comp->id) }}" class="btn btn-outline-success btn-xs"><span class="fas fa-eye"></span> Preview Results</a>
        <a href="{{ act('competition-judging', 'create-entry', $comp->id) }}" class="btn btn-outline-primary btn-xs"><span class="fas fa-plus"></span> Add Entry</a>
    </h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('competition', 'index') }}">Competitions</a></li>
        <li><a href="{{ act('competition', 'brief', $comp->id) }}">{{ $comp->name}}</a></li>
        <li class="active">Judging Panel</li>
    </ol>

    <div class="alert alert-info">
        Once the judging is complete, contact a competition admin to publish the results.
    </div>

    <?php $rank_values = [0 => 'No Rank', 1 => '1st Place', 2 => '2nd Place', 3 => '3rd Place']; ?>
    <div>
        @foreach ($comp->getEntriesForJudging() as $entry)
            <div class="slot" data-id="{{ $entry->id }}" data-title="{{ ($entry->title ? $entry->title : 'Unnamed entry') . ' - ' . $entry->user->name }}">
                <div class="slot-heading">
                    <div class="slot-avatar">
                        <x-avatar :user="$entry->user" type="small" :show-name="false" />
                    </div>
                    <div class="slot-title">
                        <x-avatar :user="$entry->user" type="text" />

                        @if (permission('CompetitionAdmin'))
                            <a href="{{ act('competition-entry', 'delete', $entry->id) }}" class="btn btn-danger btn-xs"><span class="fas fa-xmark"></span> Delete Entry</a>
                        @endif
                        <a href="{{ act('competition-entry', 'manage', $entry->id) }}" class="btn btn-info btn-xs"><span class="far fa-image"></span> Edit Screenshots</a>
                        <a href="{{ act('competition-judging', 'edit-entry', $entry->id) }}" class="btn btn-primary btn-xs"><span class="fas fa-pencil"></span> Edit</a>
                        @if ($entry->getLinkUrl())
                            <a href="{{ $entry->getLinkUrl() }}" class="btn btn-success btn-xs"><span class="fas fa-download"></span> Download</a>
                        @endif
                    </div>
                    <div class="slot-subtitle">
                        {{ $entry->title }}
                    </div>
                </div>

                <?php $shot = $entry->screenshots->first(); ?>

                <div class="slot-main d-flex flex-column flex-md-row">

                    <div class="text-center me-md-3">
                        <a href="#" class="gallery-button img-thumbnail">
                            <img class="main" src="{{asset( $shot ? 'uploads/competition/'.$shot->image_thumb : 'images/no-screenshot-320.png' ) }}" alt="Entry">
                            @foreach($entry->screenshots->slice(1, 3) as $sh)
                                <span class="preview" style="background-image: url('{{asset( $shot ? 'uploads/competition/'.$sh->image_thumb : 'images/no-screenshot-320.png' ) }}');">
                                </span>
                            @endforeach
                            @if ($entry->screenshots->count() > 4)
                                <span class="more">+{{ $entry->screenshots->count() - 4 }}</span>
                            @endif
                        </a>
                        @if ($comp->isVoted())
                            <div class="text-center">
                                <strong>Votes: {{ $comp->countVotesFor($entry->id) }}</strong>
                            </div>
                        @endif
                    </div>

                    <div class="w-100">
                        <div class="bbcode {{$entry->user->getClasses()}}">
                            {!! $entry->content_html ? $entry->content_html : '<em>No Description</em>' !!}
                        </div>

                        <hr/>

                        <?php $result = $comp->results->where('entry_id', $entry->id)->first(); ?>
                        <div>
                            <form method="post" action="{{ act('competition-judging', 'edit') }}">
                                @csrf
                                <x-input.hidden name="id" :value="$entry" />
                                <x-input.select name="rank" :items="$rank_values" :value="$result" label="Rank" />
                                <div class="wikicode-input">
                                    @textarea(content_text $result class=tiny) = Review Text
                                </div>
                                @submit = Save
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection

@section('scripts')
    @include('competitions._gallery_javascript')
    <script type="text/javascript">
        const edit_url = "{{ url('competition-judging', 'edit') }}";
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.slot form').forEach(form => {
                form.addEventListener('submit', async event => {
                    event.preventDefault();
                    form.classList.add('loading');
                    const fd = new FormData(form);
                    await fetch(edit_url, { method: 'post', body: fd });
                    form.classList.remove('loading');
                });
            });
        });
    </script>
@endsection
