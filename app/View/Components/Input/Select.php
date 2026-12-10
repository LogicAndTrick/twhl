<?php

namespace App\View\Components\Input;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class Select extends Field
{
    /**
     * Create a new component instance.
     *
     * @param iterable<string, mixed> $items
     */
    public function __construct(
        Request $request,
        string $name,
        public iterable $items,
        public string|null $fieldName = null,
        public string|null $label = null,
        mixed $value = null,
        public string|null $nameKey = null,
        public string|null $valueKey = null
    ) {
        parent::__construct($request, $name, $fieldName, $label, $value);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.input.select');
    }
}
