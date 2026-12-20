<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class TournamentGameView extends Component
{
    public function __construct(

        public $tournament,
        public $game = null,
        public $players = [],
        public string $mode = 'view',
        public string $saveEvent = '',
        public bool $showDelete = false,
        public bool $showEdit = false,
        
    ) {}

    public function render(): View
    {
        
        $p1Rating = $this->game->playerRatings->firstWhere('player_id', $this->game->side1Player1->player->id);
        $p2Rating = $this->game->playerRatings->firstWhere('player_id', $this->game->side1Player2->player->id);
        $p3Rating = $this->game->playerRatings->firstWhere('player_id', $this->game->side2Player1->player->id);
        $p4Rating = $this->game->playerRatings->firstWhere('player_id', $this->game->side2Player2->player->id);
       
        return view('components.tournament-game-view', 
            [
                'p1rating' => $p1Rating,
                'p2rating' => $p2Rating,
                'p3rating' => $p3Rating,
                'p4rating' => $p4Rating,
            ]
        );
    }
}