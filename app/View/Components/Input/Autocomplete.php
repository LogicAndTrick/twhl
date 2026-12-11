<?php

namespace App\View\Components\Input;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class Autocomplete extends Field
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        Request $request,
        string $name,
        public string $url,
        public string|null $fieldName = null,
        public string|null $label = null,
        mixed $value = null,
        public bool $clearable = false,
        public string $placeholder = '',
        public string $idField = 'id',
        public string $textField = 'name'
    )
    {
        parent::__construct($request, $name, $fieldName, $label, $value);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.input.autocomplete');
    }

    /**
     * @var array<mixed>
     */
    public array $options {
        get {
            $val = $this->value;
            if ($val === null) return [];
            return is_array($val) ? $val : [$val];
        }
    }
}
