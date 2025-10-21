<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Projek;

class ProjekController extends Controller
{
    /**
     * Display the public projects page.
     */
    public function index()
    {
        // Get only active projects, ordered by date descending
        $projeks = Projek::where('is_active', true)
                         ->orderBy('tanggal_projek', 'desc')
                         ->get();
        
        return view('pages.projek', compact('projeks'));
    }
}