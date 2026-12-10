<div class="form-group">
    <label for="{{ $id }}">
        {{ $slot->isEmpty() ? ($label ?: $name) : $slot }}
    </label>
    <select {{
        $attributes
            ->class([
                'form-select',
                'is-invalid' => $hasErrors
            ])
            ->merge([
                'id' => $id,
                'name' => $fieldName ?? $name
            ])
    }}>
        @foreach ($items as $k => $v)
            @php
                $key = $nameKey ? $v[$nameKey] : $k;
                $val = $valueKey ? $v[$valueKey] : $v;
            @endphp
            <option value="{{ $key }}" {{ $key == $value ? 'selected' : '' }}>{{ $val }}</option>
        @endforeach
    </select>
    @foreach ($errorMessages as $errorMessage)
        <div class="invalid-feedback">
            {{ $errorMessage }}
        </div>
    @endforeach
</div>
