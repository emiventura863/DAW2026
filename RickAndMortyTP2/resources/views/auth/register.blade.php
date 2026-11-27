@extends('layouts.app')

@section('title', 'Registrarse - Rick & Morty Explorer')

@section('content')
    <div class="row justify-content-center py-4">
        <div class="col-md-6 col-lg-5">
            <div class="rm-panel p-4 p-md-5 shadow">
                <div class="text-center mb-4">
                    <span class="rm-logo-badge mb-2">C-137</span>
                    <h1 class="h3 fw-bold rm-brand-font text-white mb-1">Crear cuenta</h1>
                    <p class="text-secondary small mb-0">Registrate para armar tus listas de personajes y episodios</p>
                </div>

                <form action="{{ url('/register') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold">Nombre</label>
                        <input type="text"
                            id="name"
                            name="name"
                            class="form-control rm-input"
                            placeholder="Morty Smith"
                            value="{{ old('name') }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold">Correo electrónico</label>
                        <input type="email"
                            id="email"
                            name="email"
                            class="form-control rm-input"
                            placeholder="morty@earth.com"
                            value="{{ old('email') }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">Contraseña (mínimo 8 caracteres)</label>
                        <input type="password"
                            id="password"
                            name="password"
                            class="form-control rm-input"
                            placeholder="••••••••"
                            required>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label small fw-semibold">Confirmar contraseña</label>
                        <input type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control rm-input"
                            placeholder="••••••••"
                            required>
                    </div>

                    <button type="submit" class="btn btn-portal w-100 py-2 rounded-3 mb-3">
                        <i class="bi bi-person-plus-fill me-1"></i>Registrarse
                    </button>
                </form>

                <p class="text-center text-secondary small mb-0">
                    ¿Ya tenés cuenta?
                    <a href="{{ url('/login') }}" class="rm-link fw-semibold">Iniciá sesión</a>
                </p>
            </div>
        </div>
    </div>
@endsection
