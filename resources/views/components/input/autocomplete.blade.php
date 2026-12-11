<div class="form-group">
    <label for="{{ $id }}">
        {{ $slot->isEmpty() ? ($label ?: $name) : $slot }}
    </label>
    <div class="controls">
        <select {{
            $attributes
                ->class([
                    'autocomplete',
                    'is-invalid' => $hasErrors
                ])
                ->merge([
                    'id' => $id,
                    'name' => $fieldName ?? $name
                ])
        }}>
            @foreach ($options as $sv)
                <option value="{{ $sv }}" selected>{{ $sv }}</option>
            @endforeach
        </select>
    </div>
    @foreach ($errorMessages as $errorMessage)
        <div class="invalid-feedback">
            {{ $errorMessage }}
        </div>
    @endforeach
</div>
<script type="text/javascript">
document.addEventListener("DOMContentLoaded", () => {
    initAutocomplete(document.getElementById("{{ $id }}"), {{
        Illuminate\Support\Js::from([
            'url' => url($url),
            'id' => $idField,
            'text' => $textField,
            'clearable' => $clearable,
            'placeholder' => $placeholder
        ])
    }});
});
</script>
