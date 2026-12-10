<?php

namespace App\View\Components\Input;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class Textarea extends Field
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        Request $request,
        string $name,
        public string|null $fieldName = null,
        public string|null $label = null,
        mixed $value = null,
        public bool $wikicode = true
    ) {
        parent::__construct($request, $name, $fieldName, $label, $value);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.input.textarea');
    }
}
