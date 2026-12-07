<?php

namespace App\View\Components\Input;

use App\Models\Wiki\WikiRevision;
use Carbon\CarbonInterface;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\View\ComponentSlot;
use Illuminate\Support\Str;

class Text extends Field
{
    /** @var array{pattern: string, data-patterndescription: string}|array{} */
    public array $patternProps {
        get {
            if ($this->patternName === 'wiki-title') {
                $characters = WikiRevision::disallowedTitleCharacters();
                return [
                    'pattern' => '[^' . preg_quote($characters) . ']*',
                    'data-patterndescription' => "These symbols are not allowed: $characters"
                ];
            }
            return [];
        }
    }

    /**
     * Create a new component instance.
     */
    public function __construct(
        Request $request,
        string $name,
        public string|null $fieldName = null,
        public string|null $label = null,
        mixed $value = null,
        public string|null $format = null,
        public string|null $patternName = null
    ) {
        parent::__construct($request, $name, $fieldName, $label, $value);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.input.text');
    }

    public function getPlaceholder(ComponentSlot|null $slot): string|null
    {
        if ($slot && !$slot->isEmpty()) {
            $ht = $slot->toHtml();
            if (!Str::contains($ht, ['<', '>'])) return $ht;
        }
        return $this->label;
    }

    public function getValue(): mixed
    {
        $val = parent::getValue();
        if ($val instanceof CarbonInterface && $this->format) {
            $val = $val->format($this->format);
        }
        if (is_float($val) && floor($val) == $val) {
            $val = intval($val);
        }
        return $val;
    }
}
