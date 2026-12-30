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
                    Dashboard
                </a>

                <a href="#" class="nav-link text-white">
                    Mascotas
                </a>

                <a href="#" class="nav-link text-white">
                    Especies
                </a>

            </nav>

        </aside>

        <main class="container py-4 mx-4">

            @if(session('success'))
                <div class="toast toast-top toast-center">
                    <div class="alert alert-success animate-fade-out">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 stroke-current" fill="none"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            {{ $slot }}

        </main>

    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>