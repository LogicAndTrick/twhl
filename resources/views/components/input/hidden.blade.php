<input {{
    $attributes->merge([
        'type' => 'hidden',
        'name' => $fieldName ?? $name,
        'value' => $value
    ])
}}>
