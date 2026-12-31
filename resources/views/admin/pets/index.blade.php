<x-layout title="Administración - Little Shelter">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-light mb-0">Administrar Mascotas</h1>
        <a href="{{ route('admin.pets.create') }}" class="btn btn-dark">Nueva mascota</a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Raza</th>
                    <th>Edad</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pets as $pet)
                    <tr>
                        <td>
                            {{ $pet->name }} -
                            <span class="badge text-bg-secondary">{{ $pet->species->name }}</span>
                        </td>
                        <td>{{ $pet->breed ?? 'Sin raza registrada' }}</td>
                        <td>

                            @if($pet->age_months < 12)
                                {{ $pet->age_months }} meses
                            @else
                                {{ intdiv($pet->age_months, 12) }} años
                            @endif

                        </td>
                        <td>{{ $pet->description }}</td>
                        <td>
                            @if($pet->isAdopted())
                                <span class="badge text-bg-success">Adoptado</span>
                            @else
                                <span class="badge text-bg-secondary">No adoptado</span>
                            @endif
                        </td>
                        <td class="text-end">

                            <form method="POST" action="{{ route('admin.pets.toggle-adopted', $pet) }}" class="d-inline">
                                @csrf
                                @method('PATCH')
                                
                                <button type="submit" class="btn btn-outline-dark btn-sm">
                                    {{ $pet->isAdopted() ? 'En adopcion' : 'Adoptado' }}
                                </button>
                            </form>

                            <a href="{{ route('admin.pets.edit', $pet) }}" class="btn btn-outline-success btn-sm">Editar</a>

                            <form method="POST" action="{{ route('admin.pets.destroy', $pet) }}" class="d-inline"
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