<?php

namespace App\View\Components\layout;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Navbar extends Component
{
    public array $navigationItem = [];

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
        $this->navigationItem = [
            ['label' => 'Über mich','href'=> '#about'],
            ['label' => 'Projekte','href'=> '#portofolio'],
            ['label' => 'Kompetenzen','href'=> '#technologie'],
            ['label' => 'Kontakt','href'=> '#kontact']
        ];
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.layout.navbar');
    }
}
