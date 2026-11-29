@extends('layouts.app')

@section('title', 'Episodios - Rick & Morty Explorer')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h1 class="h2 fw-bold rm-brand-font text-white mb-1">Episodios</h1>
            <p class="text-secondary small mb-0">Guía completa de episodios emitidos</p>
        </div>
        <span class="badge badge-episode rounded-pill px-3 py-2 align-self-start align-self-md-center">
            Total: {{ $episodes->total() }} episodios
        </span>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-4">
        @forelse ($episodes as $episode)
            <div class="col">
                <div class="rm-card rm-card-hover p-4 h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge badge-episode px-2 py-1">{{ $episode->episode }}</span>
                        <span class="small text-secondary">
                            <i class="bi bi-calendar3 me-1"></i>{{ $episode->air_date }}
                        </span>
                    </div>

                    <h2 class="h5 fw-bold text-white mb-3">{{ $episode->name }}</h2>

                    <div class="mt-auto">
                        <a href="{{ url('/episodes/' . $episode->id) }}" class="btn btn-sm btn-outline-info w-100 rounded-3">
                            Ver detalle <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="rm-panel p-5 text-center">
                    <p class="text-secondary mb-0">No hay episodios registrados.</p>
                </div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center">
        {{ $episodes->links() }}
    </div>
@endsection
