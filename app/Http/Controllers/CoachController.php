<?php

namespace App\Http\Controllers;
use App\Models\Club;
use Illuminate\Http\Request;
use App\Models\Coach;
class CoachController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $coaches = Coach::all();
        return view('coaches.index',compact('coaches'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('coaches.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
     
      $data = $request->validate([
    'name' => 'required|string|max:255',
    'age' => 'required|integer|min:1',
           ]);

        Coach::create($data);

      return redirect()->route('coaches.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $coach = Coach::findOrFail($id);
        return view('coaches.show',compact('coach'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $coach = Coach::findOrFail($id);
         return view('coaches.edit',compact('coach'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $coach = Coach::findOrFail($id);
 $data = $request->validate([
    'name' => 'required|string|max:255',
    'age' => 'required|integer|min:1',
         ]);

$coach->update($data);


        return redirect()->route('coaches.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       $coach = Coach::findOrFail($id);
       $coach->delete();
       return redirect()->route('coaches.index');
    }
}
