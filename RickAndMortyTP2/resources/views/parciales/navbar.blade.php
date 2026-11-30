<nav>
    <a href="{{ url('/characters') }}">Personajes</a> |
    <a href="{{ url('/episodes') }}">Episodios</a> |
    <a href="{{ url('/locations') }}">Ubicaciones</a> |

    @auth
    <a href="{{ route('custom_lists.index') }}">Mis listas</a> |

    <span>Hola, {{ Auth::user()->name }}</span>

    <form action="{{ url('/logout') }}" method="POST"
        style="display: inline;">
        @csrf
        <button type="submit">Cerrar sesión</button>
    </form>
    @else
    <a href="{{ url('/login') }}">Iniciar sesión</a> |
    <a href="{{ url('/register') }}">Registrarse</a>
    @endauth
</nav>

<hr>