@if ($mode === 'view')
    <div class="game" data-id="{{$game->id}}">                
        <div class="game__court">
            Court {{ $game->court }}
        </div>
        <div class="game__team game__team--left">            
            <div class="game__player game__player--left">{{ $game->side1Player1->player->name }}</div>
           
            <div class="game__player game__player--left">
                <p class="x-small">
                    {{ $p1rating->old_rating }} 
                    <span class="game__rating
                        @if (($p1rating->new_rating - $p1rating->old_rating) > 0)
                            game__rating--green
                        @elseif (($p1rating->new_rating - $p1rating->old_rating) < 0)
                            game__rating--red
                        @endif
                        "
                    >
                        {{ $p1rating->new_rating - $p1rating->old_rating }}
                    </span>
                </p>
            </div>
                
            <div class="game__player game__player--left">{{ $game->side1Player2->player->name }}</div>
          
            <div class="game__player game__player--left">
                <p class="x-small">
                    {{ $p2rating->old_rating }}

                    <span class="game__rating
                        @if (($p2rating->new_rating - $p2rating->old_rating) > 0)
                            game__rating--green
                        @elseif (($p2rating->new_rating - $p2rating->old_rating) < 0)
                            game__rating--red
                        @endif
                        "
                    >
                        {{ $p2rating->new_rating - $p2rating->old_rating }}
                    </span>                    
                </p>
            </div>
                
            <div class="game__score game__score--left">{{ $game->side_1_score}}</div>
        
        
        
        </div>
        <div class="game__team game__team--right">
            <div class="game__player game__player--right">{{ $game->side2Player1->player->name }}</div>
   
            <div class="game__player game__player--right">
                <p class="x-small">
                    {{ $p3rating->old_rating }}

                    <span class="game__rating
                        @if (($p3rating->new_rating - $p3rating->old_rating) > 0)
                            game__rating--green
                        @elseif (($p3rating->new_rating - $p3rating->old_rating) < 0)
                            game__rating--red
                        @endif
                        "
                    >
                        {{ $p3rating->new_rating - $p3rating->old_rating }}
                    </span>                         
                </p>
            </div>
  
            <div class="game__player game__player--right">{{ $game->side2Player2->player->name }}</div>
    
            <div class="game__player game__player--right">
                <p class="x-small">
                    {{ $p4rating->old_rating }}
                    <span class="game__rating
                        @if (($p4rating->new_rating - $p4rating->old_rating) > 0)
                            game__rating--green
                        @elseif (($p4rating->new_rating - $p4rating->old_rating) < 0)
                            game__rating--red
                        @endif
                        "
                    >
                        {{ $p4rating->new_rating - $p4rating->old_rating }}
                    </span>                         
                </p>
            </div>
           
            <div class="game__score game__score--right">{{ $game->side_2_score}}</div>
        </div>

    </div>
    <div class="game__edit">
        @if ($showEdit)
        <a href="{{ route('tournaments.games.show', [$tournament, $game]) }}" class="game__delete">
            edit game
        </a>             
        @endif
        @if (!$tournament->finished && $showDelete)       
            <div wire:click="$dispatch('{{ $saveEvent }}', { gameId: '{{ $game->id }}' })" class="game__delete">
                delete game
            </div>
        @endif
    </div>
@else
    @include('components.tournament-game-edit')    
@endif