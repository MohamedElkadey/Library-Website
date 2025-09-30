<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CategokBox extends Component
{
    /**
     * Create a new component instance.
     */
    public $title;
    public $categories;
    public $pigrate;
    public $text;
    public function __construct(string $title , bool $pigrate , $categories , string $text)
    {
        $this->title = $title;
        $this->categories = $categories;
        $this->pigrate = $pigrate;
        $this->text = $text;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.categok-box');
    }
}
