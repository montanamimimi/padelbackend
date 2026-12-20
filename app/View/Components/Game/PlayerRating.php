<?php

namespace App\View\Components\Game;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class PlayerRating extends Component
{

    public function __construct(
        public $rating,
        public string $position = ''
    ) {}

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.game.player-rating');
    }
}
