<nav class="navbar navbar-expand-lg navbar-dark rm-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold rm-brand-font" href="{{ url('/') }}">
            <span class="rm-logo-badge">C-137</span>
            <span>Rick &amp; Morty <span style="color: var(--rm-portal);">Explorer</span></span>
        </a>

        <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#rmMainNavbar" aria-controls="rmMainNavbar" aria-expanded="false" aria-label="Alternar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="rmMainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1 ms-lg-3">
                <li class="nav-item">
                    <a class="nav-link rm-nav-link {{ request()->is('characters*') ? 'active' : '' }}" href="{{ url('/characters') }}">
                        <i class="bi bi-people-fill me-1"></i>Personajes
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rm-nav-link {{ request()->is('episodes*') ? 'active' : '' }}" href="{{ url('/episodes') }}">
                        <i class="bi bi-tv-fill me-1"></i>Episodios
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rm-nav-link {{ request()->is('locations*') ? 'active' : '' }}" href="{{ url('/locations') }}">
                        <i class="bi bi-globe-americas me-1"></i>Ubicaciones
                    </a>
                </li>
                @auth
                    <li class="nav-item">
                        <a class="nav-link rm-nav-link {{ request()->is('custom-lists*') ? 'active' : '' }}" href="{{ route('custom_lists.index') }}">
                            <i class="bi bi-bookmark-star-fill me-1"></i>Mis listas
                        </a>
                    </li>
                @endauth
            </ul>

            <div class="d-flex align-items-center gap-2">
                @auth
                    <span class="badge rounded-pill px-3 py-2 fw-normal" style="background-color: var(--rm-surface-2); border: 1px solid var(--rm-border); color: var(--rm-text);">
                        <i class="bi bi-person-circle me-1" style="color: var(--rm-portal);"></i>
                        Hola, <strong>{{ Auth::user()->name }}</strong>
                    </span>

                    <form action="{{ url('/logout') }}" method="POST" class="d-inline m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
                            <i class="bi bi-box-arrow-right me-1"></i>Salir
                        </button>
                    </form>
                @else
                    <a href="{{ url('/login') }}" class="btn btn-sm btn-outline-light rounded-3 px-3">
                        Iniciar sesión
                    </a>
                    <a href="{{ url('/register') }}" class="btn btn-sm btn-portal rounded-3 px-3">
                        Registrarse
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>
