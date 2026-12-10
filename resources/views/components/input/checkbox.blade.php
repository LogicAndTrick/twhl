<div class="checkbox form-check">
    <input {{
        $attributes
            ->class([
                'form-check-input',
                'is-invalid' => $hasErrors
            ])
            ->merge([
                'id' => $id,
                'name' => $fieldName ?? $name,
                'type' => 'checkbox',
                'checked' => !!$value
            ])
    }}>
    <label class="form-check-label" for="{{ $id }}">
        {{ $slot->isEmpty() ? ($label ?: $name) : $slot }}
    </label>
    @foreach ($errorMessages as $errorMessage)
        <div class="invalid-feedback">
            {{ $errorMessage }}
        </div>
    @endforeach
</div>
