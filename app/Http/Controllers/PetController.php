<?php

namespace App\Http\Controllers;

use App\Models\Pet;

class PetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $pets = Pet::with('species')
            ->where('is_adopted', false)
            ->latest()
            ->get();

        return view('pets.index', compact('pets'));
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
