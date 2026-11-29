@extends('layouts.app')

@section('title', $character->name . ' - Rick & Morty Explorer')

@section('content')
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

    <div class="mb-3">
        <a href="{{ url('/characters') }}" class="btn btn-sm btn-outline-secondary rounded-3">
            <i class="bi bi-arrow-left me-1"></i>Volver al listado de personajes
        </a>
    </div>

    <div class="rm-panel p-4 p-md-5 mb-4">
        <div class="row g-4 align-items-center">
            <div class="col-md-4 col-lg-3 text-center">
                <img src="{{ $character->image }}"
                    alt="{{ $character->name }}"
                    class="img-fluid rounded-4 shadow"
                    style="border: 2px solid var(--rm-border); max-width: 260px;">
            </div>

            <div class="col-md-8 col-lg-9">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge rounded-pill px-3 py-2" style="background: var(--rm-surface-2); border: 1px solid var(--rm-border);">
                        <span class="status-dot {{ $statusClass }}"></span>{{ $statusLabel }}
                    </span>
                    <span class="badge badge-episode rounded-pill px-3 py-2">{{ $character->species }}</span>
                    <span class="badge rounded-pill px-3 py-2 bg-dark border border-secondary text-light">{{ $character->gender }}</span>
                </div>

                <h1 class="display-6 fw-bold rm-brand-font text-white mb-3">{{ $character->name }}</h1>

                <div class="p-3 rounded-3 mb-4" style="background-color: var(--rm-surface-2); border: 1px solid var(--rm-border);">
                    <div class="small text-secondary mb-1">
                        <i class="bi bi-geo-alt-fill me-1" style="color: var(--rm-yellow);"></i>Ubicación actual
                    </div>
                    @if ($character->location)
                        <a href="{{ url('/locations/' . $character->location->id) }}" class="fw-semibold fs-5 rm-link">
                            {{ $character->location->name }}
                        </a>
                    @else
                        <span class="text-muted">Ubicación desconocida.</span>
                    @endif
                </div>

                @auth
                    <div class="p-3 rounded-3" style="background-color: rgba(151, 206, 76, 0.08); border: 1px solid rgba(151, 206, 76, 0.3);">
                        <h2 class="h6 fw-bold text-white mb-2">
                            <i class="bi bi-bookmark-plus-fill me-1" style="color: var(--rm-portal);"></i>Agregar a una lista personalizada
                        </h2>

                        @if ($listas->count() > 0)
                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($listas as $lista)
                                    <form action="{{ route('custom_lists.characters.store', $lista->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="character_id" value="{{ $character->id }}">
                                        <button type="submit" class="btn btn-sm btn-portal rounded-3">
                                            <i class="bi bi-plus-lg me-1"></i>{{ $lista->name }}
                                        </button>
                                    </form>
                                @endforeach
                            </div>
                        @else
                            <p class="small text-secondary mb-2">Todavía no tenés listas personalizadas de personajes.</p>
                            <a href="{{ route('custom_lists.index') }}" class="btn btn-sm btn-outline-portal rounded-3">
                                Crear una lista
                            </a>
                        @endif
                    </div>
                @endauth
            </div>
        </div>
    </div>

    <!-- Episodios en los que aparece -->
    <div class="rm-panel p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 fw-bold rm-brand-font text-white mb-0">
                <i class="bi bi-tv me-2" style="color: var(--rm-cyan);"></i>Episodios en los que aparece
            </h2>
            <span class="badge badge-episode rounded-pill">{{ $character->episodes->count() }} episodios</span>
        </div>

        @if ($character->episodes->count() > 0)
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                @foreach ($character->episodes as $episode)
                    <div class="col">
                        <a href="{{ url('/episodes/' . $episode->id) }}" class="text-decoration-none">
                            <div class="rm-card rm-card-hover p-3 h-100 d-flex justify-content-between align-items-center gap-2">
                                <div>
                                    <div class="fw-semibold text-white">{{ $episode->name }}</div>
                                    <div class="small text-secondary">{{ $episode->air_date }}</div>
                                </div>
                                <span class="badge badge-episode">{{ $episode->episode }}</span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-secondary mb-0">No hay episodios registrados para este personaje.</p>
        @endif
    </div>
@endsection
