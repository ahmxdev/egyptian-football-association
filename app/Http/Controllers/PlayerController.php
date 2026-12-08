<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Club;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $players = Player::with('club')->latest()->get();
        return view('players.index', compact('players'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clubs = Club::all();
        return view('players.create', compact('clubs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'age'            => 'required|integer|min:15|max:50',
            'shirt_number'   => 'required|integer|min:1|max:99',
            'matches_played' => 'nullable|integer|min:0',
            'restricted'     => 'required|in:unrestricted,restricted',
            'club_id'        => 'nullable|exists:clubs,id',
        ]);

        $validated['matches_played'] = $validated['matches_played'] ?? 0;

        Player::create($validated);

        return redirect()->route('players.index')
            ->with('success', 'Player created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Player $player)
    {
        $player->load('club');
        return view('players.show', compact('player'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Player $player)
    {
        $clubs = Club::all();
        return view('players.edit', compact('player', 'clubs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Player $player)
    {
         $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'age'            => 'required|integer|min:15|max:50',
            'shirt_number'   => 'required|integer|min:1|max:99',
            'matches_played' => 'nullable|integer|min:0',
            'restricted'     => 'required|in:unrestricted,restricted',
            'club_id'        => 'nullable|exists:clubs,id',
        ]);

        $validated['matches_played'] = $validated['matches_played'] ?? 0;

        $player->update($validated);

        return redirect()->route('players.index')
            ->with('success', 'Player updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Player $player)
    {
        $player->delete();
        return redirect()->route('players.index')
        ->with('success', 'Player deleted successfully.');
    }
    }

