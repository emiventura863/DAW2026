<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Personajes - Rick and Morty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <!--  include le indica a laravel que inserte el contenido de otra vista blade -->
    @include('parciales.navbar')

    <h1>Personajes de Rick and Morty</h1>


    <!-- Formulario para buscar personajes por nombre -->
    <form action="{{ url('/characters') }}" method="GET">

        <input
            type="text"
            name="search"
            placeholder="Buscar personaje..."
            value="{{ request('search') }}">


        <!-- Filtro de personajes por estado -->
        <label for="status">Estado:</label>

        <select name="status" id="status">
            <option value="">Todos</option>

            <option value="Alive"
                {{ request('status') == 'Alive' ? 'selected' : '' }}>
                Vivo
            </option>

            <option value="Dead"
                {{ request('status') == 'Dead' ? 'selected' : '' }}>
                Muerto
            </option>

            <option value="unknown"
                {{ request('status') == 'unknown' ? 'selected' : '' }}>
                Desconocido
            </option>
        </select>

        <!-- Filtro de personajes por especie -->
        <label for="species">Especie:</label>

        <input
            type="text"
            name="species"
            id="species"
            placeholder="Ej: Human, Alien..."
            value="{{ request('species') }}">


        <button type="submit">Buscar</button>

        <a href="{{ url('/characters') }}">Limpiar</a>

    </form>

    <hr>


    @auth
    <p>Bienvenido, {{ Auth::user()->name }}</p>

    <form action="{{ url('/logout') }}" method="POST">
        @csrf
        <button type="submit">Cerrar sesión</button>
    </form>
    @endauth

    <h1>Personajes de Rick and Morty</h1>

    @foreach ($characters as $character) {{-- Itera sobre cada personaje en la colección $characters --}}
    <div>
        <h2>{{ $character->name }}</h2> {{-- obtiene el nombre del personaje y lo muestra en un encabezado h2 --}}
        <p>Estado: {{ $character->status }}</p>
        <p>Especie: {{ $character->species }}</p>

        <img src="{{ $character->image }}"
            alt="{{ $character->name }}"
            width="150">

        <p>
            <!-- genera un enlace a la ruta /characters/{id} para mostrar los detalles del personaje -->
            <a href="{{ url('/characters/' . $character->id) }}">
                Ver detalle
            </a>
        </p>

    </div>
    @endforeach

    {{ $characters->links() }}
</body>

</html>