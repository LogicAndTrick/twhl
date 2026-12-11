<div class="form-group">
    <label for="{{ $id }}">
        {{ $slot->isEmpty() ? ($label ?: $name) : $slot }}
    </label>
    <input {{
        $attributes
            ->class([
                'form-control',
                'is-invalid' => $hasErrors
            ])
            ->merge([
                'id' => $id,
                'name' => $fieldName ?? $name,
                'type' => 'file',
                'data-maxsize' => $maxsize,
            ])
    }}>
    @foreach ($errorMessages as $errorMessage)
        <div class="invalid-feedback">
            {{ $errorMessage }}
        </div>
    @endforeach
</div>
