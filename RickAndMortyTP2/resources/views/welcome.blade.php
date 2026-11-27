@extends('layouts.app')

@section('title', 'Inicio - Rick & Morty Explorer')

@section('content')
    <section class="rm-hero p-4 p-md-5 mb-5 shadow-lg">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge badge-portal rounded-pill px-3 py-2 mb-3">
                    <i class="bi bi-stars me-1"></i>Base de datos del Multiverso
                </span>
                <h1 class="display-5 fw-bold rm-brand-font text-white mb-3">
                    Explorá el universo de <span style="color: var(--rm-portal);">Rick &amp; Morty</span>
                </h1>
                <p class="lead text-secondary mb-4">
                    Consultá personajes, episodios y ubicaciones, navegá entre sus relaciones y organizá tus favoritos en listas personalizadas.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ url('/characters') }}" class="btn btn-portal btn-lg px-4 rounded-3">
                        <i class="bi bi-people-fill me-2"></i>Explorar personajes
                    </a>
                    <a href="{{ url('/episodes') }}" class="btn btn-outline-light btn-lg px-4 rounded-3">
                        <i class="bi bi-tv me-2"></i>Ver episodios
                    </a>
                    @guest
                        <a href="{{ url('/register') }}" class="btn btn-outline-portal btn-lg px-4 rounded-3">
                            <i class="bi bi-person-plus me-2"></i>Crear cuenta
                        </a>
                    @else
                        <a href="{{ route('custom_lists.index') }}" class="btn btn-outline-portal btn-lg px-4 rounded-3">
                            <i class="bi bi-bookmark-star me-2"></i>Mis listas
                        </a>
                    @endguest
                </div>
            </div>
            <div class="col-lg-4 text-center">
                <div class="p-4 rounded-4" style="background: rgba(11, 15, 23, 0.65); border: 1px solid var(--rm-border);">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 96px; height: 96px; border-radius: 50%; background: radial-gradient(circle, #eaff96 0%, #97ce4c 50%, #1e6f2d 100%); box-shadow: 0 0 35px rgba(151, 206, 76, 0.5);">
                        <i class="bi bi-rocket-takeoff-fill fs-1 text-dark"></i>
                    </div>
                    <h2 class="h5 fw-bold text-white mb-1">Dimensión C-137</h2>
                    <p class="small text-secondary mb-0">Acceso público al catálogo completo + listas privadas para usuarios registrados.</p>
                </div>
            </div>
        </div>
    </section>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="rm-card rm-card-hover h-100 p-4 d-flex flex-column">
                <div class="mb-3 d-inline-flex align-items-center justify-content-center rounded-3" style="width: 48px; height: 48px; background: rgba(151, 206, 76, 0.15); color: var(--rm-portal);">
                    <i class="bi bi-people-fill fs-4"></i>
                </div>
                <h3 class="h5 fw-bold text-white">Personajes</h3>
                <p class="text-secondary small flex-grow-1">
                    Filtrá por nombre, estado (vivo, muerto o desconocido) y especie. Revisá su ubicación actual y los episodios donde aparece.
                </p>
                <a href="{{ url('/characters') }}" class="btn btn-sm btn-outline-portal align-self-start rounded-3">
                    Ir a personajes <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="rm-card rm-card-hover h-100 p-4 d-flex flex-column">
                <div class="mb-3 d-inline-flex align-items-center justify-content-center rounded-3" style="width: 48px; height: 48px; background: rgba(0, 181, 204, 0.15); color: var(--rm-cyan);">
                    <i class="bi bi-tv-fill fs-4"></i>
                </div>
                <h3 class="h5 fw-bold text-white">Episodios</h3>
                <p class="text-secondary small flex-grow-1">
                    Recorré todas las temporadas con código de emisión, fecha de estreno y el elenco completo de personajes participantes.
                </p>
                <a href="{{ url('/episodes') }}" class="btn btn-sm btn-outline-info align-self-start rounded-3">
                    Ir a episodios <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="rm-card rm-card-hover h-100 p-4 d-flex flex-column">
                <div class="mb-3 d-inline-flex align-items-center justify-content-center rounded-3" style="width: 48px; height: 48px; background: rgba(240, 225, 74, 0.15); color: var(--rm-yellow);">
                    <i class="bi bi-globe-americas fs-4"></i>
                </div>
                <h3 class="h5 fw-bold text-white">Ubicaciones</h3>
                <p class="text-secondary small flex-grow-1">
                    Descubrí planetas, estaciones espaciales y dimensiones alternativas junto con los personajes asociados a cada lugar.
                </p>
                <a href="{{ url('/locations') }}" class="btn btn-sm btn-outline-warning align-self-start rounded-3">
                    Ir a ubicaciones <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
@endsection
