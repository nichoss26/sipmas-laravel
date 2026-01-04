<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Footer extends Component
{
    public $simple;

    public function __construct($simple = false)
    {
        $this->simple = $simple;
    }

    public function render()
    {
        return view('components.footer');
    }
}