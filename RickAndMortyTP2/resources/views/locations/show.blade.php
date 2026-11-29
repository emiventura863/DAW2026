@extends('layouts.app')

@section('title', $location->name . ' - Rick & Morty Explorer')

@section('content')
    <div class="mb-3">
        <a href="{{ url('/locations') }}" class="btn btn-sm btn-outline-secondary rounded-3">
            <i class="bi bi-arrow-left me-1"></i>Volver al listado de ubicaciones
        </a>
    </div>

    <div class="rm-panel p-4 p-md-5 mb-4">
        <span class="badge rounded-pill px-3 py-2 mb-2" style="background: rgba(240, 225, 74, 0.15); color: var(--rm-yellow); border: 1px solid rgba(240, 225, 74, 0.35);">
            {{ $location->type ?: 'Ubicación' }}
        </span>
        <h1 class="display-6 fw-bold rm-brand-font text-white mb-2">{{ $location->name }}</h1>
        <p class="text-secondary mb-0">
            <i class="bi bi-stars me-1" style="color: var(--rm-cyan);"></i>
            Dimensión: <strong class="text-light">{{ $location->dimension ?: 'Desconocida' }}</strong>
        </p>
    </div>

    <div class="rm-panel p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 fw-bold rm-brand-font text-white mb-0">
                <i class="bi bi-people-fill me-2" style="color: var(--rm-portal);"></i>Personajes en esta ubicación
            </h2>
            <span class="badge badge-portal rounded-pill">{{ $location->characters->count() }} personajes</span>
        </div>

        @if ($location->characters->count() > 0)
            <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-3">
                @foreach ($location->characters as $character)
                    <div class="col">
                        <a href="{{ url('/characters/' . $character->id) }}" class="text-decoration-none">
                            <div class="rm-card rm-card-hover h-100">
                                <img src="{{ $character->image }}"
                                    alt="{{ $character->name }}"
                                    class="w-100 object-fit-cover"
                                    style="height: 160px;">
                                <div class="p-2 text-center">
                                    <div class="small fw-semibold text-white text-truncate">{{ $character->name }}</div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-secondary mb-0">No hay personajes registrados en esta ubicación.</p>
        @endif
    </div>
@endsection
