@extends('layouts.app')

@section('title', 'Iniciar sesión - Rick & Morty Explorer')

@section('content')
    <div class="row justify-content-center py-4">
        <div class="col-md-6 col-lg-5">
            <div class="rm-panel p-4 p-md-5 shadow">
                <div class="text-center mb-4">
                    <span class="rm-logo-badge mb-2">C-137</span>
                    <h1 class="h3 fw-bold rm-brand-font text-white mb-1">Iniciar sesión</h1>
                    <p class="text-secondary small mb-0">Ingresá para administrar tus listas personalizadas</p>
                </div>

                <form action="{{ url('/login') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold">Correo electrónico</label>
                        <input type="email"
                            id="email"
                            name="email"
                            class="form-control rm-input"
                            placeholder="rick@citadel.com"
                            value="{{ old('email') }}"
                            required>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label small fw-semibold">Contraseña</label>
                        <input type="password"
                            id="password"
                            name="password"
                            class="form-control rm-input"
                            placeholder="••••••••"
                            required>
                    </div>

                    <button type="submit" class="btn btn-portal w-100 py-2 rounded-3 mb-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Ingresar
                    </button>
                </form>

                <p class="text-center text-secondary small mb-0">
                    ¿No tenés cuenta?
                    <a href="{{ url('/register') }}" class="rm-link fw-semibold">Registrate acá</a>
                </p>
            </div>
        </div>
    </div>
@endsection
