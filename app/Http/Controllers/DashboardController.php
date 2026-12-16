<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Club;
use App\Models\Coach;
use App\Models\Player;
use App\Models\FootballMatch;

class DashboardController extends Controller
{

    public function index()
    {
        $clubCount = Club::count();
        $playerCount =Player::count();
        $coachCount = Coach::count();
        $matchCount = FootballMatch::count();

        return view('dashboard.index', compact('clubCount', 'playerCount', 'coachCount', 'matchCount'));
    }
}

