<?php

namespace App\View\Components\Admin;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class TextInputComponent extends Component
{
    /**
     * Create a new component instance.
     */
    public $lable;
    public $type;
    public $name;

    public function __construct($lable, $type, $name)
    {
        $this->lable = $lable;
        $this->type = $type;
        $this->name = $name;

    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.text-input-component');
    }
}
