<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Illuminate\View\Component;

class Portofolio extends Component
{
    public array $items = [];

    public array $tabs = [];
    /**
     * Create a new component instance.
     */
    public function __construct()
    {

        $this->items = [

            [
                 'category' => [' PHP-OOP'],
                 'title'=> 'Full Stark Projekt mit PHP OOP ',
                 'github'=> 'https://github.com/diarrisso/Service'
            ],
            [
                'category' => ['PHP-OOP'],
                'title'=> 'Full Stark Projekt mit PHP OPP ',
                'github'=> 'https://github.com/diarrisso/'
            ],
            [
                'category' => ['Symfony'],
                'title'=> 'E-commerce Projekt mit symfony ',
                'github'=> 'https://github.com/diarrisso/E-commerce'
            ],
            [
                'category' => [' PHP-OOP',],
                'title'=> 'Full Stark project avec symfony ',
                'github'=> 'https://github.com/diarrisso/'
            ],
            [
                'category' => ['Symfony'],
                'title'=> 'Full Stark Projekt mit PHP OOP ',
                'github'=> 'https://github.com/diarrisso/Service'
            ],

        ];

        $this->tabs = array_unique(Arr::flatten( Arr::pluck( $this->items, 'category')));
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.portofolio');
    }
}
