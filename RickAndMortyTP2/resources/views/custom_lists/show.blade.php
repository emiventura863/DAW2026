@extends('layouts.app')

@section('title', $lista->name . ' - Mis listas')

@section('content')
    <div class="mb-3">
        <a href="{{ route('custom_lists.index') }}" class="btn btn-sm btn-outline-secondary rounded-3">
            <i class="bi bi-arrow-left me-1"></i>Volver a mis listas
        </a>
    </div>

    <div class="rm-panel p-4 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            @if ($lista->type === 'characters')
                <span class="badge badge-portal rounded-pill px-3 py-1 mb-2">
                    <i class="bi bi-people-fill me-1"></i>Lista de personajes
                </span>
            @else
                <span class="badge badge-episode rounded-pill px-3 py-1 mb-2">
                    <i class="bi bi-tv-fill me-1"></i>Lista de episodios
                </span>
            @endif
            <h1 class="h2 fw-bold rm-brand-font text-white mb-0">{{ $lista->name }}</h1>
        </div>

        <div>
            @if ($lista->type === 'characters')
                <a href="{{ url('/characters') }}" class="btn btn-sm btn-portal rounded-3">
                    <i class="bi bi-plus-lg me-1"></i>Explorar personajes para agregar
                </a>
            @else
                <a href="{{ url('/episodes') }}" class="btn btn-sm btn-cyan rounded-3">
                    <i class="bi bi-plus-lg me-1"></i>Explorar episodios para agregar
                </a>
            @endif
        </div>
    </div>

    @if ($lista->type === 'characters')
        <div class="rm-panel p-4">
            <h2 class="h5 fw-bold text-white mb-3">
                Personajes guardados ({{ $lista->characters->count() }})
            </h2>

            @if ($lista->characters->count() > 0)
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                    @foreach ($lista->characters as $character)
                        <div class="col">
                            <div class="rm-card h-100 d-flex flex-column">
                                <img src="{{ $character->image }}"
                                    alt="{{ $character->name }}"
                                    class="w-100 object-fit-cover"
                                    style="height: 200px;">

                                <div class="p-3 d-flex flex-column flex-grow-1">
                                    <h3 class="h6 fw-bold mb-1">
                                        <a href="{{ url('/characters/' . $character->id) }}" class="text-white text-decoration-none">
                                            {{ $character->name }}
                                        </a>
                                    </h3>
                                    <p class="small text-secondary mb-3">{{ $character->species }}</p>

                                    <div class="mt-auto d-flex gap-2">
                                        <a href="{{ url('/characters/' . $character->id) }}" class="btn btn-sm btn-outline-light flex-grow-1 rounded-3">
                                            Ver
                                        </a>
                                        <form action="{{ route('custom_lists.characters.destroy', [$lista->id, $character->id]) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Quitar de la lista">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-secondary mb-0">No hay personajes en esta lista todavía.</p>
            @endif
        </div>
    @endif

    @if ($lista->type === 'episodes')
        <div class="rm-panel p-4">
            <h2 class="h5 fw-bold text-white mb-3">
                Episodios guardados ({{ $lista->episodes->count() }})
            </h2>

            @if ($lista->episodes->count() > 0)
                <div class="row row-cols-1 row-cols-md-2 g-3">
                    @foreach ($lista->episodes as $episode)
                        <div class="col">
                            <div class="rm-card p-3 d-flex justify-content-between align-items-center gap-3">
                                <div>
                                    <span class="badge badge-episode mb-1">{{ $episode->episode }}</span>
                                    <h3 class="h6 fw-bold mb-0">
                                        <a href="{{ url('/episodes/' . $episode->id) }}" class="text-white text-decoration-none">
                                            {{ $episode->name }}
                                        </a>
                                    </h3>
                                    <span class="small text-secondary">{{ $episode->air_date }}</span>
                                </div>

                                <div class="d-flex gap-2">
                                    <a href="{{ url('/episodes/' . $episode->id) }}" class="btn btn-sm btn-outline-light rounded-3">
                                        Ver
                                    </a>
                                    <form action="{{ route('custom_lists.episodes.destroy', [$lista->id, $episode->id]) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Quitar de la lista">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-secondary mb-0">No hay episodios en esta lista todavía.</p>
            @endif
        </div>
    @endif
@endsection
