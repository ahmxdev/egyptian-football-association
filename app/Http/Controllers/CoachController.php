<?php

namespace App\Http\Controllers;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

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
        $clubs = Club::all();
        return view('coaches.create' , compact('clubs'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
     
      $data = $request->validate([
    'name' => ['required', 'string', 'max:255'],
    'age' => ['required', 'integer', 'min:1', 'max:255'],
    'club_id' => ['nullable', 'exists:clubs,id', 'unique:coaches,club_id'],
    'cv' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
           ]);


           if ($request->hasFile('cv')) {
         $data['cv'] = $request->file('cv')->store('cvs', 'public');
         }

        Coach::create($data);

      return redirect()->route('coaches.index')->with('success', 'Coach created successfully.');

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
        $clubs = Club::all();
         return view('coaches.edit',compact('coach' ,'clubs'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $coach = Coach::findOrFail($id);
      $data = $request->validate([
    'name' => ['required', 'string', 'max:255'],
    'age' => ['required', 'integer', 'min:1', 'max:255'],
    'club_id' => [
        'nullable',
        'exists:clubs,id',
        Rule::unique('coaches', 'club_id')->ignore($coach->id),
    ],
    'cv' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
]);

if ($request->hasFile('cv')) {
   if ($coach->cv) {
        Storage::disk('public')->delete($coach->cv);
    }

    $data['cv'] = $request->file('cv')->store('cvs', 'public');
}

$coach->update($data);
 return redirect()->route('coaches.index')->with('success', 'Coach updated successfully.');

    }

    /**
     * Remove the specified resource from storage.
     */
  

    public function destroy(string $id)
    {
        $coach = Coach::findOrFail($id);

        if ($coach->cv && Storage::disk('public')->exists($coach->cv)) {
            Storage::disk('public')->delete($coach->cv);
        }

        $coach->delete();

        return redirect()->route('coaches.index')->with('success', 'Coach deleted successfully.');
    }




}