@extends('layouts.app')

@section('title', 'Ubicaciones - Rick & Morty Explorer')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h1 class="h2 fw-bold rm-brand-font text-white mb-1">Ubicaciones</h1>
            <p class="text-secondary small mb-0">Planetas, dimensiones y escenarios del multiverso</p>
        </div>
        <span class="badge badge-portal rounded-pill px-3 py-2 align-self-start align-self-md-center">
            Total: {{ $locations->total() }} ubicaciones
        </span>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-4">
        @forelse ($locations as $location)
            <div class="col">
                <div class="rm-card rm-card-hover p-4 h-100 d-flex flex-column">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge rounded-pill" style="background: rgba(240, 225, 74, 0.15); color: var(--rm-yellow); border: 1px solid rgba(240, 225, 74, 0.35);">
                            <i class="bi bi-planet me-1"></i>{{ $location->type ?: 'Sin tipo' }}
                        </span>
                    </div>

                    <h2 class="h5 fw-bold text-white mb-2">{{ $location->name }}</h2>

                    <p class="small text-secondary mb-3">
                        <i class="bi bi-stars me-1" style="color: var(--rm-cyan);"></i>
                        Dimensión: <span class="text-light">{{ $location->dimension ?: 'Desconocida' }}</span>
                    </p>

                    <div class="mt-auto">
                        <a href="{{ url('/locations/' . $location->id) }}" class="btn btn-sm btn-outline-warning w-100 rounded-3">
                            Ver detalle <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="rm-panel p-5 text-center">
                    <p class="text-secondary mb-0">No hay ubicaciones registradas.</p>
                </div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center">
        {{ $locations->links() }}
    </div>
@endsection
