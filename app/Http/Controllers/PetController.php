<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;

class PetController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $pets = Pet::when($search, function($query) use ($search){
            $query->where('pet_name', 'like', "%{$search}%");
        })->get();
        return view('pet.index', compact('pets'));
    }

    public function create()
    {
        return view('pet.create');
    }

    public function store(Request $request)
    {
        Pet::create([
            'pet_name' => $request->pet_name,
            'species' => $request->species,
            'breed' => $request->breed,
            'gender' => $request->gender,
            'birthdate' => $request->birthdate,
        ]);
        return redirect()->route('pet.index')->with('success', 'Pet added successfully.');
    }

    public function show(Pet $pet)
    {
        //
    }

    public function edit($id)
    {
        $pet = Pet::findOrFail($id);
        return view('pet.edit', compact('pet'));
    }

    public function update(Request $request, $id)
    {
        $pet = Pet::findOrFail($id);
        $pet->update([
            'pet_name' => $request->pet_name,
            'species' => $request->species,
            'breed' => $request->breed,
            'gender' => $request->gender,
            'birthdate' => $request->birthdate,
        ]);
        return redirect()->route('pet.index')->with('success', 'Pet updated successfully.');
    }

    public function destroy($id)
    {
        $pet = Pet::findOrFail($id);
        $pet->delete();
        return redirect()->route('pet.index')->with('success', 'Pet deleted successfully.');
    }
}
