<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pet;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show Owner Dashboard
     */
    public function ownerDashboard()
    {
        $user = Auth::user(); // Current logged-in user

        if (!$user) {
            return redirect()->route('login.form')->with('error', 'Please login first.');
        }

        // User ke sare pets fetch karo
        $pets = Pet::where('owner_id', $user->id)->get();

        // First pet nikal lo agar available hai
        $firstPet = $pets->first();

        return view('dashboard.dash', [
            'user'      => $user,
            'pets'      => $pets,
            'firstPet'  => $firstPet,
        ]);
    }
}
