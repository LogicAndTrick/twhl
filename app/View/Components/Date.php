<?php

namespace App\View\Components;

use Carbon\CarbonInterface;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Date extends Component
{
    public string $raw {
        get {
            if (!$this->date) return 'Never';
            return $this->date->format('Y-m-d H:i:s T');
        }
    }

    public string $formatted {
        get {
            if (!$this->date) return 'Never';
            if ($this->format === 'nice') return $this->date->diffForHumans();
            return $this->date->format($this->format);
        }
    }

    /**
     * Create a new component instance.
     */
    public function __construct(
        public CarbonInterface|null $date,
        public string $format = 'nice'
    )
    { }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.date');
    }
}
