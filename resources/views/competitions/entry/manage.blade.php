@title('Edit competition entry screenshots: '.$entry->name)
@extends('app')

@section('content')
    <h1>Edit entry screenshots: {{ $entry->name }}</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('competition', 'index') }}">Competitions</a></li>
        <li><a href="{{ act('competition', 'brief', $comp->id) }}">{{ $comp->name}}</a></li>
        <li class="active">Edit Screenshots</li>
    </ol>

    @if (count($entry->screenshots) > 0)
        <ul class="list-unstyled screenshot-list container">
            @foreach ($entry->screenshots as $shot)
                <li class="row mb-3">
                    <div class="col-3">
                        <img src="{{ asset('uploads/competition/'.$shot->image_thumb) }}" alt="Screenshot">
                    </div>
                    <div class="col-9">
                        <p>
                            <a href="{{ asset('uploads/competition/'.$shot->image_full) }}" target="_blank">See full image</a>
                        </p>
                        <form method="post" action="{{ act('competition-entry', 'delete-screenshot') }}">
                            @csrf
                            <x-input.hidden name="id" :value="$shot" />
                            <button type="submit" class="delete-button btn btn-danger btn-xs"><span class="fas fa-xmark"></span> Delete</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    @else
        <p><em>You deleted all the screenshots! You should add some.</em></p>
    @endif

    <hr/>
    <h3>Add Screenshot</h3>
    <form method="post" action="{{ act('competition-entry', 'add-screenshot') }}" enctype="multipart/form-data">
        @csrf
        <x-input.hidden name="id" :value="$entry" />
        <x-input.file name="screenshot" accept="image/*" maxsize="2" data-recompress-image-max-dimensions="[3000,3000]" required label="Screenshot" />
        <button type="submit" class="btn btn-primary">Add Screenshot</button>
    </form>
@endsection
