@extends('layouts.app')

@section('title', 'Personajes - Rick & Morty Explorer')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h1 class="h2 fw-bold rm-brand-font text-white mb-1">Personajes</h1>
            <p class="text-secondary small mb-0">Explorá los habitantes de todas las dimensiones</p>
        </div>
        <span class="badge badge-portal rounded-pill px-3 py-2 align-self-start align-self-md-center">
            Total: {{ $characters->total() }} personajes
        </span>
    </div>

    <!-- Buscador y filtros -->
    <div class="rm-panel p-3 p-md-4 mb-4">
        <form action="{{ url('/characters') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="search" class="form-label small text-secondary mb-1">Nombre</label>
                <input type="text"
                    id="search"
                    name="search"
                    class="form-control rm-input"
                    placeholder="Buscar personaje..."
                    value="{{ request('search') }}">
            </div>

            <div class="col-md-3">
                <label for="status" class="form-label small text-secondary mb-1">Estado</label>
                <select name="status" id="status" class="form-select rm-select">
                    <option value="">Todos</option>
                    <option value="Alive" {{ request('status') == 'Alive' ? 'selected' : '' }}>Vivo</option>
                    <option value="Dead" {{ request('status') == 'Dead' ? 'selected' : '' }}>Muerto</option>
                    <option value="unknown" {{ request('status') == 'unknown' ? 'selected' : '' }}>Desconocido</option>
                </select>
            </div>

            <div class="col-md-3">
                <label for="species" class="form-label small text-secondary mb-1">Especie</label>
                <input type="text"
                    name="species"
                    id="species"
                    class="form-control rm-input"
                    placeholder="Ej: Human, Alien..."
                    value="{{ request('species') }}">
            </div>

            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-portal w-100 rounded-3">
                    <i class="bi bi-search me-1"></i>Buscar
                </button>
                <a href="{{ url('/characters') }}" class="btn btn-outline-secondary rounded-3" title="Limpiar filtros">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Grilla de personajes -->
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 mb-4">
        @forelse ($characters as $character)
            @php
                $statusClass = match(strtolower($character->status ?? '')) {
                    'alive' => 'status-alive',
                    'dead' => 'status-dead',
                    default => 'status-unknown',
                };
                $statusLabel = match(strtolower($character->status ?? '')) {
                    'alive' => 'Vivo',
                    'dead' => 'Muerto',
                    default => 'Desconocido',
                };
            @endphp
            <div class="col">
                <div class="rm-card rm-card-hover h-100 d-flex flex-column">
                    <div class="position-relative">
                        <img src="{{ $character->image }}"
                            alt="{{ $character->name }}"
                            class="w-100 object-fit-cover"
                            style="height: 230px;">
                        <span class="position-absolute top-0 end-0 m-2 badge rounded-pill px-2 py-1" style="background: rgba(11, 15, 23, 0.85); border: 1px solid var(--rm-border);">
                            <span class="status-dot {{ $statusClass }}"></span>{{ $statusLabel }}
                        </span>
                    </div>

                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <h2 class="h6 fw-bold text-white mb-1">{{ $character->name }}</h2>
                        <p class="small text-secondary mb-3">
                            <i class="bi bi-dna me-1" style="color: var(--rm-cyan);"></i>{{ $character->species }}
                        </p>

                        <div class="mt-auto">
                            <a href="{{ url('/characters/' . $character->id) }}" class="btn btn-sm btn-outline-portal w-100 rounded-3">
                                Ver detalle <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="rm-panel p-5 text-center">
                    <i class="bi bi-emoji-dizzy fs-1 text-secondary d-block mb-2"></i>
                    <p class="text-secondary mb-3">No se encontraron personajes con esos filtros.</p>
                    <a href="{{ url('/characters') }}" class="btn btn-outline-portal btn-sm">Ver todos los personajes</a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Paginación -->
    <div class="d-flex justify-content-center">
        {{ $characters->links() }}
    </div>
@endsection
