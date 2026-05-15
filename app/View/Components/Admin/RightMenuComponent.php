<?php

namespace App\View\Components\Admin;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class RightMenuComponent extends Component
{
    /**
     * Create a new component instance.
     */
    public $create;
    public $users;
    public $deleted;

    public function __construct($create, $users, $deleted)
    {
        $this->create = $create;
        $this->users = $users;
        $this->deleted = $deleted;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.right-menu-component');
    }
}
