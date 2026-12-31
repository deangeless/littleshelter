<x-layout title="Mascotas en adopcion - Little Shelter">

    <h1 class="fw-light mb-4">Mascotas en adopción</h1>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('pets.index') }}"
            class="btn btn-sm {{ $speciesSlug === '' ? 'btn-dark' : 'btn-outline-dark' }}">
            Todas
        </a>

        @foreach($species as $speciesOption)
            <a href="{{ route('pets.index', ['species' => $speciesOption->slug]) }}"
                class="btn btn-sm {{ $speciesSlug === $speciesOption->slug ? 'btn-dark' : 'btn-outline-dark' }}">
                {{ $speciesOption->name }}
            </a>
        @endforeach
    </div>

    <div class="row g-4">
        @forelse($pets as $pet)
            <div class="col-12 col-md-6 col-lg-4">
                <x-pet-card :pet="$pet" />
            </div>
        @empty
            <p>Por ahora no hay mascotas en adopción.</p>
        @endforelse
    </div>

</x-layout>