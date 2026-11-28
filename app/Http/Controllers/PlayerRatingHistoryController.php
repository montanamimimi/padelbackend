<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PlayerRatingHistory;

class PlayerRatingHistoryController extends Controller
{

    public function index() {
        return PlayerRatingHistory::all();
    }
    
}
