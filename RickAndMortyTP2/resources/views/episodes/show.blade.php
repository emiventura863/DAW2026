@extends('layouts.app')

@section('title', $episode->name . ' - Rick & Morty Explorer')

@section('content')
    <div class="mb-3">
        <a href="{{ url('/episodes') }}" class="btn btn-sm btn-outline-secondary rounded-3">
            <i class="bi bi-arrow-left me-1"></i>Volver al listado de episodios
        </a>
    </div>

    <div class="rm-panel p-4 p-md-5 mb-4">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
            <span class="badge badge-episode px-3 py-2 fs-6">{{ $episode->episode }}</span>
            <span class="text-secondary small">
                <i class="bi bi-calendar-event me-1"></i>Estreno: {{ $episode->air_date }}
            </span>
        </div>

        <h1 class="display-6 fw-bold rm-brand-font text-white mb-4">{{ $episode->name }}</h1>

        @auth
            <div class="p-3 rounded-3" style="background-color: rgba(151, 206, 76, 0.08); border: 1px solid rgba(151, 206, 76, 0.3);">
                <h2 class="h6 fw-bold text-white mb-2">
                    <i class="bi bi-bookmark-plus-fill me-1" style="color: var(--rm-portal);"></i>Agregar a una lista personalizada
                </h2>

                @if ($listas->count() > 0)
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($listas as $lista)
                            <form action="{{ route('custom_lists.episodes.store', $lista->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="episode_id" value="{{ $episode->id }}">
                                <button type="submit" class="btn btn-sm btn-portal rounded-3">
                                    <i class="bi bi-plus-lg me-1"></i>{{ $lista->name }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                @else
                    <p class="small text-secondary mb-2">Todavía no tenés listas personalizadas de episodios.</p>
                    <a href="{{ route('custom_lists.index') }}" class="btn btn-sm btn-outline-portal rounded-3">
                        Crear una lista
                    </a>
                @endif
            </div>
        @endauth
    </div>

    <div class="rm-panel p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 fw-bold rm-brand-font text-white mb-0">
                <i class="bi bi-people-fill me-2" style="color: var(--rm-portal);"></i>Personajes que aparecen en este episodio
            </h2>
            <span class="badge badge-portal rounded-pill">{{ $episode->characters->count() }} personajes</span>
        </div>

        @if ($episode->characters->count() > 0)
            <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-3">
                @foreach ($episode->characters as $character)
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
            <p class="text-secondary mb-0">No hay personajes registrados para este episodio.</p>
        @endif
    </div>
@endsection
