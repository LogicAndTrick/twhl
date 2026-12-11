@title('Edit vault item: '.$item->name)
@extends('app')

@section('content')
    <h1>Edit vault item: {{ $item->name }}</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('vault', 'index') }}">Vault</a></li>
        <li><a href="{{ act('vault', 'view', $item->id) }}">{{ $item->name }}</a></li>
        <li class="active">Edit Item</li>
    </ol>

    <form method="post" action="{{ act('vault', 'edit') }}" enctype="multipart/form-data">
        @csrf
        <x-input.hidden name="id" :value="$item" />
        <x-input.autocomplete name="engine_id" url="api/engines" :value="$item" label="Game Engine" />
        <x-input.autocomplete name="game_id" url="api/games" :value="$item" label="Game" />
        <x-input.autocomplete name="category_id" url="api/vault-categories" :value="$item" label="Category" />
        <p id="category-help" class="help-block form-text mx-4">{{ $item->vault_category->description }}</p>
        <x-input.autocomplete name="type_id" url="api/vault-types" :value="$item" label="Content Type" />
        <x-input.autocomplete name="license_id" url="api/licenses" :value="$item" label="Content License" />
        <p id="license-help" class="help-block form-text mx-4">{{ $item->license->description }}</p>
        <x-input.text name="name" field-name="item_name" :value="$item" label="Name" required />

        <div class="card mb-3">
            <div class="card-header">
                Files included in download
            </div>
            <div class="card-body">
                @foreach ($includes as $inc)
                    <label class="form-check-label me-1 {{ $type_id != $inc->type_id ? 'inactive' : '' }}" title="{{ $inc->description }}">
                        <input class="form-check-input" type="checkbox" name="__includes[]" value="{{ $inc->id }}" data-type="{{ $inc->type_id }}" {{
                            $type_id != $inc->type_id ? 'disabled' : ''
                        }} {{
                            is_array($__includes) && array_search($inc->id, $__includes) !== false ? 'checked' : ''
                        }} />
                        {{ $inc->name }}
                    </label>
                @endforeach
            </div>
        </div>

        <div class="card mb-3 option-panel">
            <div class="card-header">
                <span>File upload method:</span>
                <label class="form-check-label ms-2">
                    <input class="form-check-input" type="radio" name="__upload_method" value="file" {{ $__upload_method != 'link' ? 'checked' : '' }} /> Upload file to TWHL
                </label>
                <label class="form-check-label ms-1">
                    <input class="form-check-input" type="radio" name="__upload_method" value="link" {{ $__upload_method == 'link' ? 'checked' : '' }} /> Link to file on another website
                </label>
            </div>
            <div class="card-body">
                <fieldset name="file-fields">
                    <x-input.file name="file" accept=".zip,.rar,.7z" maxsize="64" :required="!$has_upload">
                        File Upload (.zip, .rar, .7z, maximum size: 64mb)
                        @if ($has_upload)
                            - Leave blank to use current file
                        @endif
                    </x-input.file>
                </fieldset>
                <fieldset name="link-fields">
                    <x-input.text name="link" :value="$location" type="url" label="Link to File (Dropbox, Steam Workshop, etc.)" required />
                    @if (!$has_upload)
                        <x-input.checkbox name="link_broken" :value="$item" label="Broken download - Check this if the download link has stopped working" />
                    @endif
                </fieldset>
            </div>
        </div>

        <x-input.checkbox name="flag_ratings" :value="$item" label="Allow ratings for this content" />

        <x-input.textarea name="content_text" :value="$item" required label="Description" />

        <button type="submit" class="btn btn-primary">Edit Vault Item</button>
    </form>
@endsection

@section('scripts')
    @include('vault._vault_edit_js')
@endsection
