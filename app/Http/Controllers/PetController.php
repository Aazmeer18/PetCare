<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PetController extends Controller
{
    // Sare pets list karega jo current user ke hain
    public function index()
    {
        $pets = Auth::user()->pets;
        return view('pets.index', compact('pets')); // resources/views/pets/index.blade.php
    }

    // New pet form show karega
    public function create()
    {
        return view('pets.create'); // resources/views/pets/create.blade.php
    }

    // Pet save karna
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'species' => 'nullable|string|max:255',
            'breed' => 'nullable|string|max:255',
            'age' => 'nullable|integer',
            'gender' => 'nullable|in:male,female,unknown',
            'medical_history' => 'nullable|string',
        ]);

        $data['owner_id'] = Auth::id(); // jis user ne add kiya

        Pet::create($data);

        return redirect()->route('pets.index')->with('success', 'Pet added successfully.');
    }

    // Edit pet form
    public function edit(Pet $pet)
    {
        if ($pet->owner_id !== Auth::id()) {
            abort(403);
        }
        return view('pets.edit', compact('pet')); // resources/views/pets/edit.blade.php
    }

    // Pet update karna
    public function update(Request $request, Pet $pet)
    {
        if ($pet->owner_id !== Auth::id()) {
            abort(403);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'species' => 'nullable|string|max:255',
            'breed' => 'nullable|string|max:255',
            'age' => 'nullable|integer',
            'gender' => 'nullable|in:male,female,unknown',
            'medical_history' => 'nullable|string',
        ]);

        $pet->update($data);

        return redirect()->route('pets.index')->with('success', 'Pet updated successfully.');
    }

    // Pet delete karna
    public function destroy(Pet $pet)
    {
        if ($pet->owner_id !== Auth::id()) {
            abort(403);
        }

        $pet->delete();

        return redirect()->route('pets.index')->with('success', 'Pet deleted successfully.');
    }
}
