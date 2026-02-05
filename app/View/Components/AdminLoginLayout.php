<?php

namespace App\View\Components;

use Illuminate\View\Component;

class AdminLoginLayout extends Component
{
    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('layouts.admin-login');
    }
}
