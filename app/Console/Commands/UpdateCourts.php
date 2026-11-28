<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Models\TournamentGame;
use App\Models\Tournament;

class UpdateCourts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:courts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update court colum in tournament_games table';

    /**
     * Execute the console command.
     */
    public function handle()
    {    
        $i = 0;

        $tournaments = Tournament::orderBy('created_at')
        ->get();

        foreach ($tournaments as $tournament) {
            
            $court = 1;
            foreach ($tournament->games as $game) {
                $game->court = $court;
                $game->save();
                if ($court == $tournament->courts) {
                    $court = 1;
                } else {
                    $court++;
                }
                
            }

            $i++;

        }

        Log::info('Court changed for ' . $i . ' games');
    }
}
