<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function index()
    {
        // Owner appointments
        $appointments = Appointment::where('user_id', Auth::id())->with('pet','vet')->get();
        return view('dashboard.appointments.index', compact('appointments'));
    }

    public function create()
    {
        // pets ke liye owner_id use karna hai
        $pets = Pet::where('owner_id', Auth::id())->get();
        $vets = User::where('role', 1)->get(); // Role 1 = Vet
        return view('dashboard.appointments.create', compact('pets','vets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'vet_id' => 'nullable|exists:users,id',
            'condition' => 'required|string',
            'appointment_time' => 'required|date|after:now'
        ]);

        Appointment::create([
            'pet_id' => $request->pet_id,
            'user_id' => Auth::id(), // appointments table me user_id theek hai
            'vet_id' => $request->vet_id,
            'condition' => $request->condition,
            'appointment_time' => $request->appointment_time
        ]);

        return redirect()->route('dashboard.appointments.index')->with('success','Appointment requested successfully!');
    }
}
