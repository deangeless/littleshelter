<x-layout :title="$pet->name . ' - Little Shelter'">

    <div class="row justify-conten-center">

        <div class="col-12 col-md-8 col-lg-6">

            <div class="card shadow-sm">

                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <h4 class="card-title mb-0">{{ $pet->name }}</h5>
                            <span class="badge text-bg-secondary w-50">{{ $pet->species->name }}</span>
                    </div>

                    <h5 class="card-text mb-1">
                        {{ $pet->breed ?? 'Sin raza registrada' }} ·
                        @if($pet->age_months < 12)
                            {{ $pet->age_months }} meses
                        @else
                            {{ intdiv($pet->age_months, 12) }} años
                        @endif
                    </h5>

                    <h6 class="card-text">{{ $pet->description }}</h6>

                </div>

            </div>

        </div>

    </div>

</x-layout>