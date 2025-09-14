<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CareOption;

class CareOptionController extends Controller
{
    // Show all care options grouped by category
    public function index()
    {
        // Categories ke hisaab se care options fetch karna
        $categories = CareOption::all()->groupBy('category');

        return view('dashboard.care.index', compact('categories'));
    }
}
