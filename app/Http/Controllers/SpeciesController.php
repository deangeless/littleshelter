<?php

namespace App\Http\Controllers;

use App\Models\Species;

class SpeciesController extends Controller
{
    
    /**
     * Display the specified resource.
     */
    public function show(Species $species)
    {
        $pets = $species->pets()
            ->with('species')
            ->where('is_adopted', false)
            ->latest()
            ->get();

        return view('species.show', compact('species', 'pets'));        
    }  
}
