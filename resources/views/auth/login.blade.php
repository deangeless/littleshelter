<x-layout title="Iniciar sesión - Little Shelter">

    <div class="row justify-content-center">
        <div class="col-12 col-md-6 col-lg-4">
            <h1 class="fw-light title-luna mb-4">Iniciar sesión</h1>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Correo</label>
                    <input type="email" name="email" id="email" class="form-control"
                           value="{{ old('email') }}" autocomplete="email">
                    @error('email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" name="password" id="password" class="form-control"
                           autocomplete="current-password">
                    @error('password')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-dark w-100">Entrar</button>
            </form>
        </div>
    </div>

</x-layout>