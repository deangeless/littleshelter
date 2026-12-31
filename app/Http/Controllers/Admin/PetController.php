<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pet;
use App\Models\Species;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class PetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pets = Pet::with('species')->latest()->get();

        return view('admin.pets.index', compact('pets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $species = Species::orderBy('name')->get();

        return view('admin.pets.create', compact('species'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validated($request);
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('pets', 'public');
        }

        Pet::create($data);

        return redirect()->route('admin.pets.index')
            ->with('success', 'Mascota creada correctamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pet $pet)
    {
        
        $species = Species::orderBy('name')->get();

        return view('admin.pets.edit', compact('pet', 'species'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pet $pet)
    {
        
        $data = $this->validated($request);
        unset($data['image']);

        if ($request->hasFile('image')) {
            if ($pet->image_path) {
                Storage::disk('public')->delete($pet->image_path);
            }

            $data['image_path'] = $request->file('image')->store('pets', 'public');
        }

        $pet->update($data);

        return redirect()->route('admin.pets.index')
            ->with('success', 'Mascota actualizada correctamente.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pet $pet)
    {
        if($pet->image_path){
            Storage::disk('public')->delete($pet->image_path);
        }

        $pet->delete();

        return redirect()->route('admin.pets.index')
            ->with('success', 'Mascota eliminada correctamente');

    }

    public function toggleAdopted(Pet $pet)
    {
        if($pet->isAdopted()){
            $pet->markAsAvailable();
            $message = $pet->name . ' volvió a estar en adopción.';
        }else{
            $pet->markAsAdopted();
            $message = $pet->name . ' fue marcado como adoptado. ¡Felicidades!';
        }

        return redirect()->route('admin.pets.index')
            ->with('success', $message);

    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([

            'species_id' => 'required|exists:species,id',
            'name' => 'required|string|max:100',
            'breed' => 'nullable|string|max:100',
            'age_months' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',

        ], [

            'species_id.required' => 'Debes elegir una especie.',
            'species_id.exists' => 'La especie elegida no existe',
            'name.required' => 'Debes agregar un nombre.',
            'age_months.required' => 'Debes agregar la edad en meses.',
            'age_moths.integer' => 'La edad debe ser un número entero.',
            'age_moths.min' => 'La edad no puede ser negativa.',
            'image.image' => 'El archivo debe ser una imagen.',
            'image.max' => 'La imagen no debe pesar mas de 2 MB',

        ]);

        $validated['is_adopted'] = $request->boolean('is_adopted');

        return $validated;

    }
}
