<?php

namespace App\View\Components;

use App\Models\Accounts\User;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Avatar extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public User $user,
        public string $type,
        public bool $showImage = true,
        public bool $showName = true,
        public bool $showTitle = true,
        public bool $showBorder = false,
        public bool $link = true
    )
    { }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.avatar');
    }
}
