<x-layout title="Administración - Little Shelter">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-light title-luna mb-0">Administrar Especies</h1>
        <a href="{{ route('admin.species.create') }}" class="btn btn-dark">Nueva especie</a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Slug</th>
                    <th>Mascotas</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($species as $species)
                    <tr>
                        <td>{{ $species->name }}</td>
                        <td>{{ $species->slug }}</td>
                        <td>{{ $species->pets_count }}</td>
                        <td class="text-end">

                            <a href="{{ route('admin.species.edit', $species) }}"
                                class="btn btn-outline-success btn-sm">Editar</a>

                            <form method="POST" action="{{ route('admin.species.destroy', $species) }}" class="d-inline"
                                onsubmit="return confirm('¿Eliminar esta especie?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Aún no hay especies.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</x-layout>