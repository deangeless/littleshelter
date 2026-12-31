<x-layout title="Editar especie - Little Shelter">

    <h1 class="fw-light title-luna mb-4">Editar especie</h1>

    <form method="POST" action="{{ route('admin.species.update', $species) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Nombre</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $species->name) }}">
            @error('name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-dark">Guardar especie</button>
        <a href="{{ route('admin.species.index') }}" class="btn btn-link">Cancelar</a>
    </form>

</x-layout>