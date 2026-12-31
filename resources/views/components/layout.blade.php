@props(['title' => 'Little Shelter'])

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body>

    <div class="d-flex">

        <aside class="sidebar text-white">

            <div class="d-flex justify-content-center py-4">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('images/ls-white.svg') }}" alt="Little Shelter" class="logo-ls">
                </a>
            </div>

            <hr>

            <nav class="nav flex-column px-3 gap-2">

                <a href="{{ url('/') }}" class="nav-link text-white">
                    Inicio
                </a>

                @auth
                    <a href="{{ route('admin.species.index') }}" class="nav-link text-white">
                        Especies
                    </a>
                    <a href="{{ route('admin.pets.index') }}" class="nav-link text-white">
                        Mascotas
                    </a>
                    <form method="POST" action="/logout" class="inline">
                        @csrf
                        <button type="submit" class="nav-link text-white">Logout</button>
                    </form>
                @else
                    <a href="/login" class="nav-link text-white">Iniciar Sesión</a>
                @endauth

            </nav>

        </aside>

        <main class="container py-4 mx-4">

            @if(session('success'))
                <div class="daisy-toast toast-top toast-center" style="position: fixed; z-index: 9999;">
                    <div class="alert alert-success animate-fade-out">
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @elseif (session('error'))
                <div class="daisy-toast toast-top toast-center" style="position: fixed; z-index: 9999;">
                    <div class="alert alert-danger animate-fade-out">
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            {{ $slot }}

        </main>

    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>