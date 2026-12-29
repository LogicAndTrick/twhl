<x-input.hidden name="id" :value="$comp" />
<x-input.text name="title" :value="$entry" label="Entry Name" />

<?php $method = Request::old('__upload_method') ? Request::old('__upload_method') : ($entry && $entry->is_hosted_externally ? 'link' : 'file'); ?>
<div class="card mb-3 option-panel">
    <div class="card-header">
        <span>File upload method:</span>
        <label class="form-check-label ms-2">
            <input class="form-check-input" type="radio" name="__upload_method" value="file" {{ $method != 'link' ? 'checked' : '' }} /> Upload file
        </label>
        <label class="form-check-label ms-1">
            <input class="form-check-input" type="radio" name="__upload_method" value="link" {{ $method == 'link' ? 'checked' : '' }} /> Link to file
        </label>
    </div>
    <div class="card-body">
        <fieldset name="file-fields">
            <x-input.file name="file" accept=".zip,.rar,.7z" maxsize="16" required label="File Upload (.zip, .rar, .7z, maximum size: 16mb)" />
        </fieldset>
        <fieldset name="link-fields">
            <?php $location = $entry && $entry->is_hosted_externally ? $entry->file_location : ''; ?>
            <x-input.text name="link" :value="$location" label="Link to File (Dropbox, Steam Workshop, etc.)" />
        </fieldset>
    </div>
</div>

@if (!$entry)
    <x-input.file name="screenshot" accept="image/*" maxsize="2" data-recompress-image-max-dimensions="[3000,3000]" required label="Screenshot (Required)" />
    <div class="alert alert-info"><span class="fas fa-circle-info"></span> You can add more screenshots to your entry later.</div>
@endif

<x-input.textarea name="content_text" :value="$entry" class="small" label="Entry Description" />
<button type="submit" class="btn btn-primary">Submit Entry</button>

<script type="text/javascript" defer>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[name="__upload_method"]').forEach(x => {
            x.addEventListener('change', event => {
                const val = document.querySelector('[name="__upload_method"]:checked')?.value;
                document.querySelectorAll('.option-panel .card-body > fieldset').forEach(fs => {
                    fs.disabled = true;
                    fs.hidden = true;
                });
                document.querySelectorAll('[name="' + val + '-fields"]').forEach(fs => {
                    fs.disabled = false;
                    fs.hidden = false;
                });
            });
        });
        document.querySelector('[name="__upload_method"]').dispatchEvent(new Event('change'));
    });
</script>
