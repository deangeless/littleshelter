<x-layout :title="$species->name . ' en adopción - Little Shelter'">

    <h1 class="fw-light mb-4">{{ $species->name }} en adopción</h1>

    <div class="row g-4">
        @forelse($pets as $pet)
            <div class="col-12 col-md-6 col-lg-4">
                <x-pet-card :pet="$pet" />
            </div>
        @empty
            <p>Por ahora no hay {{ strtolower($species->name) }} en adopción.</p>
        @endforelse
    </div>

    <a href="{{ route('pets.index') }}" class="btn btn-outline-dark mt-4">Ver todas las mascotas</a>

</x-layout>