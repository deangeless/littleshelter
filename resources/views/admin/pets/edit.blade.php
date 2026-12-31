<x-layout title="Editar mascota - Little Shelter">

    <h1 class="fw-light mb-4">Editar mascota</h1>

    <form method="POST" action="{{ route('admin.pets.update', $pet) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Nombre</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $pet->name) }}">
            @error('name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="species_id" class="form-label">Especie</label>
            <select name="species_id" id="species_id" class="form-select">
                <option value="">Elige una especie</option>
                @foreach($species as $speciesOption)
                    <option value="{{ $speciesOption->id }}" @selected(old('species_id', $pet->species_id ?? null) == $speciesOption->id)>
                        {{ $speciesOption->name }}
                    </option>
                @endforeach
            </select>
            @error('species_id')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Raza</label>
            <input type="text" name="breed" id="breed" class="form-control" value="{{ old('breed', $pet->breed) }}">
            @error('breed')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Edad</label>
            <input type="number" min="0" name="age_months" id="age_months" class="form-control"
                value="{{ old('age_months', $pet->age_months) }}">
            @error('age_months')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Descripción</label>
            <textarea name="description" id="description" class="form-control"
                rows="3">{{ old('description', $pet->description) }}</textarea>
            @error('description')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        @if($pet->image_path)
            <img src="{{ asset('storage/' . $pet->image_path) }}" alt="{{ $pet->name }}" class="img-fluid rounded mb-2"
                style="max-height: 200px;">
        @endif
        <div class="mb-3">
            <label for="image" class="form-label">Imagen (opcional)</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
            @error('image')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-4">
            <input type="checkbox" name="is_adopted" id="is_adopted" class="form-check-input" value="1"
                @checked(old('is_adopted', $pet->is_adopted))>
            <label for="is_adopted" class="form-check-label">Adoptado</label>
        </div>

        <button type="submit" class="btn btn-dark">Guardar mascota</button>
        <a href="{{ route('admin.pets.index') }}" class="btn btn-link">Cancelar</a>
    </form>

</x-layout>