<?php

namespace App\View\Components;

use App\Models\SiteSetting;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FrontendFooter extends Component
{
    public SiteSetting $siteSetting;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->siteSetting = SiteSetting::current();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.frontend-footer');
    }
}
