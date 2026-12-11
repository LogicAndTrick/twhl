@title('Upload to the vault')
@extends('app')

@section('content')
    <h1>Upload to the vault</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('vault', 'index') }}">Vault</a></li>
        <li class="active">Add New Vault Item</li>
    </ol>

    <p>Here you can upload a map, mod, texture pack, model, or other modding resources to the TWHL vault!</p>
    <form method="post" action="{{ act('vault', 'create') }}" enctype="multipart/form-data">
        @csrf
        @autocomplete(engine_id api/engines required=true) = Game Engine
        @autocomplete(game_id api/games required=true) = Game
        @autocomplete(category_id api/vault-categories required=true) = Category
        <p id="category-help" class="help-block form-text mx-4"></p>
        @autocomplete(type_id api/vault-types required=true) = Content Type
        @autocomplete(license_id api/licenses) = Content License
        <p id="license-help" class="help-block form-text mx-4"></p>
        <x-input.text name="name" field-name="item_name" label="Name" required />

        <div class="card mb-3">
            <div class="card-header">
                Files included in download
            </div>
            <div class="card-body">
                @foreach ($includes as $inc)
                    <label class="form-check-label me-1 {{ Request::old('type_id') != $inc->type_id ? 'inactive' : '' }}" title="{{ $inc->description }}">
                        <input class="form-check-input" type="checkbox" name="__includes[]" value="{{ $inc->id }}" data-type="{{ $inc->type_id }}" {{
                            Request::old('type_id') != $inc->type_id ? 'disabled' : ''
                        }} {{
                            is_array(Request::old('__includes')) && array_search($inc->id, Request::old('__includes')) !== false ? 'checked' : ''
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
                    <input class="form-check-input" type="radio" name="__upload_method" value="file" {{ Request::old('__upload_method') != 'link' ? 'checked' : '' }} /> Upload file to TWHL
                </label>
                <label class="form-check-label ms-1">
                    <input class="form-check-input" type="radio" name="__upload_method" value="link" {{ Request::old('__upload_method') == 'link' ? 'checked' : '' }} /> Link to file on another website
                </label>
            </div>
            <div class="card-body">
                <fieldset name="file-fields">
                    <x-input.file name="file" accept=".zip,.rar,.7z" maxsize="64" required label="File Upload (.zip, .rar, .7z, maximum size: 64mb)" />
                </fieldset>
                <fieldset name="link-fields">
                    <x-input.text name="link" type="url" label="Link to File (Dropbox, Steam Workshop, etc.)" required />
                </fieldset>
            </div>
        </div>

        <x-input.file name="screen" accept=".jpg,.jpeg,.png" maxsize="2" label="(Optional) Upload a screenshot (.jpg, .png, maximum size: 2mb). You can add extra screenshots later." />

        <?php $fr_def = !old('_token') || !!old('flag_ratings') ?>
        <x-input.checkbox name="flag_ratings" :value="$fr_def" label="Allow ratings for this content" />

        <x-input.textarea name="content_text" required label="Description" />

        @submit = Create Vault Item
    </form>
@endsection

@section('scripts')
    @include('vault._vault_edit_js')
@endsection
