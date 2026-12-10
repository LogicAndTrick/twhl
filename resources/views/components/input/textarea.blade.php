<div class="{{ $wikicode ? 'wikicode-input' : '' }}">
    <div class="form-group">
        <label for="{{ $id }}">
            {{ $slot->isEmpty() ? ($label ?: $name) : $slot }}
        </label>
        <textarea {{
            $attributes
                ->class([
                    'form-control',
                    'is-invalid' => $hasErrors
                ])
                ->merge([
                    'id' => $id,
                    'name' => $fieldName ?? $name
                ])
        }}>{{ $value }}</textarea>
        @foreach ($errorMessages as $errorMessage)
            <div class="invalid-feedback">
                {{ $errorMessage }}
            </div>
        @endforeach
    </div>
</div>
