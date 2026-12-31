<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\Species;
use Illuminate\Http\Request;

class PetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $speciesSlug = $request->query('species', '');

        $pets = Pet::with('species')
            ->where('is_adopted', false)
            ->when($speciesSlug !== '', function($query) use ($speciesSlug){
                $query->whereHas('species', function ($query) use ($speciesSlug){
                    $query->where('slug', $speciesSlug);
                });                  
            })
            ->latest()
            ->get();

        $species = Species::orderBy('name')->get();

        return view('pets.index', compact('pets', 'species', 'speciesSlug'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Pet $pet)
    {
        abort_if($pet->isAdopted(), 404);

        $pet->load('species');

        return view ('pets.show', compact('pet'));

    }
}
