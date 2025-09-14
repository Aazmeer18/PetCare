<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HealthRecord;
use App\Models\Pet;

class HealthRecordController extends Controller
{
    /**
     * Show all health records for a pet
     */
    public function index(Pet $pet)
    {
        $healthRecords = $pet->healthRecords()->latest()->get();
        return view('health.index', compact('pet', 'healthRecords'));
    }

    /**
     * Show form to create a new health record for a pet
     */
    public function create(Pet $pet)
    {
        return view('health.create', compact('pet'));
    }

    /**
     * Store new health record for a pet
     */
    public function store(Request $request, Pet $pet)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'record_type' => 'required|in:vaccination,allergy,illness,treatment',
            'description' => 'nullable|string',
            'date'        => 'required|date',
        ]);

        $pet->healthRecords()->create($data);

        return redirect()->route('pets.health.index', ['pet' => $pet->id])
                         ->with('success', 'Health record added successfully.');
    }

    /**
     * Show form to edit a specific health record of a pet
     */
    public function edit(Pet $pet, HealthRecord $healthRecord)
    {
        return view('health.edit', compact('pet', 'healthRecord'));
    }

    /**
     * Update a specific health record of a pet
     */
    public function update(Request $request, Pet $pet, HealthRecord $healthRecord)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'record_type' => 'required|in:vaccination,allergy,illness,treatment',
            'description' => 'nullable|string',
            'date'        => 'required|date',
        ]);

        $healthRecord->update($data);

        return redirect()->route('pets.health.index', ['pet' => $pet->id])
                         ->with('success', 'Health record updated successfully.');
    }

    /**
     * Delete a specific health record of a pet
     */
    public function destroy(Pet $pet, HealthRecord $healthRecord)
    {
        $healthRecord->delete();

        return redirect()->route('pets.health.index', ['pet' => $pet->id])
                         ->with('success', 'Health record deleted successfully.');
    }
}
