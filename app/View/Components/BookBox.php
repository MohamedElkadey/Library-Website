<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class BookBox extends Component
{
    /**
     * Create a new component instance.
     */
    public $title;
    public $books;
    public $pigrate;
    public function __construct(string $title , $books , bool $pigrate)
    {
        $this->title = $title;
        $this->books = $books;
        $this->pigrate = $pigrate;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.book-box');
    }
}
