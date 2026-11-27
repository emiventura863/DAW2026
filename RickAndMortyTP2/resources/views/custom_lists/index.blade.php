@extends('layouts.app')

@section('title', 'Mis listas personalizadas - Rick & Morty Explorer')

@section('content')
    <div class="mb-4">
        <h1 class="h2 fw-bold rm-brand-font text-white mb-1">Mis listas personalizadas</h1>
        <p class="text-secondary small mb-0">Creá colecciones temáticas de personajes o episodios</p>
    </div>

    <!-- Formulario para crear una lista -->
    <div class="rm-panel p-4 mb-4">
        <h2 class="h6 fw-bold text-white mb-3">
            <i class="bi bi-plus-circle-fill me-2" style="color: var(--rm-portal);"></i>Nueva lista
        </h2>

        <form action="{{ url('/custom-lists') }}" method="POST" class="row g-3 align-items-end">
            @csrf

            <div class="col-md-5">
                <label for="name" class="form-label small text-secondary mb-1">Nombre de la lista</label>
                <input type="text"
                    name="name"
                    id="name"
                    class="form-control rm-input"
                    value="{{ old('name') }}"
                    placeholder="Ej: Mis favoritos de la Ciudadela..."
                    maxlength="255"
                    required>
            </div>

            <div class="col-md-4">
                <label for="type" class="form-label small text-secondary mb-1">Tipo de contenido</label>
                <select name="type" id="type" class="form-select rm-select" required>
                    <option value="">Seleccionar tipo...</option>
                    <option value="characters" {{ old('type') == 'characters' ? 'selected' : '' }}>Personajes</option>
                    <option value="episodes" {{ old('type') == 'episodes' ? 'selected' : '' }}>Episodios</option>
                </select>
            </div>

            <div class="col-md-3">
                <button type="submit" class="btn btn-portal w-100 rounded-3">
                    <i class="bi bi-plus-lg me-1"></i>Crear lista
                </button>
            </div>
        </form>
    </div>

    <!-- Listado de listas -->
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @forelse ($listas as $lista)
            <div class="col">
                <div class="rm-card rm-card-hover p-4 h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        @if ($lista->type === 'characters')
                            <span class="badge badge-portal rounded-pill px-3 py-1">
                                <i class="bi bi-people-fill me-1"></i>Personajes
                            </span>
                        @else
                            <span class="badge badge-episode rounded-pill px-3 py-1">
                                <i class="bi bi-tv-fill me-1"></i>Episodios
                            </span>
                        @endif
                    </div>

                    <h2 class="h5 fw-bold text-white mb-3">{{ $lista->name }}</h2>

                    <div class="mt-auto">
                        <a href="{{ route('custom_lists.show', $lista->id) }}" class="btn btn-sm btn-outline-portal w-100 rounded-3">
                            Administrar lista <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="rm-panel p-5 text-center">
                    <i class="bi bi-bookmark-star fs-1 text-secondary d-block mb-2"></i>
                    <p class="text-secondary mb-0">Todavía no tenés listas personalizadas. Creá la primera arriba.</p>
                </div>
            </div>
        @endforelse
    </div>
@endsection
