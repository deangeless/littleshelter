@props(['pet'])

<div class="card h-100 shadow-sm">
    @if($pet->image_path)
        <img src="{{ asset('storage/' . $pet->image_path) }}" class="card-img-top" alt="{{ $pet->name }}">
    @endif

    <div class="card-body">
        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
            <h5 class="card-title mb-0">{{ $pet->name }}</h5>
            <span class="badge text-bg-secondary">{{ $pet->species->name }}</span>
        </div>

        <p class="card-text mb-1">
            {{ $pet->breed ?? 'Sin raza registrada' }} ·
            @if($pet->age_months < 12)
                {{ $pet->age_months }} meses
            @else
                {{ intdiv($pet->age_months, 12) }} años
            @endif
        </p>

        <p class="card-text">{{ $pet->description }}</p>
    </div>

    <div class="card-footer bg-white border-0">
        <a href="{{ route('pets.show', $pet) }}" class="btn btn-dark btn-sm w-100">Conocer a {{ $pet->name }}</a>
    </div>
</div>