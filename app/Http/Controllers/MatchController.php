<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\FootballMatch;
use Illuminate\Http\Request;
use Illuminate\Validation\Validator;

class MatchController extends Controller
{
    public function index()
    {
        $matches = FootballMatch::with(['homeTeam', 'awayTeam'])->orderByDesc('date')->get();

        return view('matches.index', compact('matches'));
    }

    public function create()
    {
        $clubs = Club::orderBy('name')->get();

        return view('matches.create', compact('clubs'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateMatch($request);
        FootballMatch::create($validated);

        return redirect()->route('matches.index')->with('success', 'Match created successfully.');
    }

    public function show(FootballMatch $match)
    {
        $match->load(['homeTeam', 'awayTeam']);

        return view('matches.show', compact('match'));
    }

    public function edit(FootballMatch $match)
    {
        $clubs = Club::orderBy('name')->get();

        return view('matches.edit', compact('match', 'clubs'));
    }

    public function update(Request $request, FootballMatch $match)
    {
        $match->update($this->validateMatch($request));

        return redirect()->route('matches.index')->with('success', 'Match updated successfully.');
    }

    public function destroy(FootballMatch $match)
    {
        $match->delete();

        return redirect()->route('matches.index')->with('success', 'Match deleted successfully.');
    }

    private function validateMatch(Request $request): array
    {
        $validated = $request->validate([
            'home_team_id' => ['required', 'exists:clubs,id', 'different:away_team_id'],
            'away_team_id' => ['required', 'exists:clubs,id'],
            'date' => ['required', 'date'],
        ]);

        return $validated;
    }
}
