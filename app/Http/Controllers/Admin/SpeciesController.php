<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Species;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;


class SpeciesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $species = Species::withCount('pets')->orderBy('name')->get();
        return view('admin.species.index', compact('species'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.species.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Species::create($this->validated($request));

        return redirect()->route('admin.species.index')
            ->with('success', 'Especie creada correctamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Species $species)
    {
        return view('admin.species.edit', compact('species'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Species $species)
    {
        $species->update($this->validated($request, $species));

        return redirect()->route('admin.species.index')
            ->with('success', 'Especie editada correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Species $species)
    {
        if ($species->pets()->exists()) {
            return redirect()->route('admin.species.index')
                ->with('success', 'No puedes eliminar una especie que todavía tiene mascotas');
        }

        $species->delete();

        return redirect()->route('admin.species.index')
            ->with('success', 'Especie eliminada correctamente');

    }

    private function validated(Request $request, ?Species $species = null): array
    {

        $validated = $request->validate([

            'name' => [

                'required',
                'string',
                'max:100',
                Rule::unique('species', 'name')->ignore($species?->id),

            ],
        ], [

            'name.required' => 'Debes agregar un nombre',
            'name.unique' => 'Esta especie ya existe',

        ]);

        $validated['slug'] = Str::slug($validated['name']);

        return $validated;

    }

}
