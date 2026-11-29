<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AdminLayout extends Component
{
    /**
     * Render the dedicated operational backoffice layout for Admin pages.
     */
    public function render(): View
    {
        return view('layouts.admin');
    }
}
