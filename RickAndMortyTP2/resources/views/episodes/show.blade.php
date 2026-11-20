<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>{{ $episode->name }} - Rick and Morty</title>
</head>

<body>

    @include('parciales.navbar')

    <h1>{{ $episode->name }}</h1>

    <p>Código: {{ $episode->episode }}</p>
    <p>Fecha de estreno: {{ $episode->air_date }}</p>

    <h2>Personajes que aparecen en este episodio</h2>


    @auth
    <h2>Agregar a una lista personalizada</h2>

    @forelse ($listas as $lista)
    <form action="{{ route('custom_lists.episodes.store', $lista->id) }}"
        method="POST">

        @csrf

        <input type="hidden" name="episode_id"
            value="{{ $episode->id }}">

        <button type="submit">
            Agregar a {{ $lista->name }}
        </button>

    </form>
    @empty
    <p>Todavía no tenés listas personalizadas.</p>

    <a href="{{ route('custom_lists.index') }}">
        Crear una lista
    </a>
    @endforelse
    @endauth

    <hr>


    <!-- // Itera sobre cada personaje asociado al episodio y muestra su información. permite mostrar un mensaje si no hay personajes asociados al episodio -->
    @forelse ($episode->characters as $character)
    <div>
        <h3>{{ $character->name }}</h3>

        <img src="{{ $character->image }}"
            alt="{{ $character->name }}"
            width="100">

        <p>
            <a href="{{ url('/characters/' . $character->id) }}">
                Ver personaje
            </a>
        </p>
    </div>

    <!--  se ejecuta si no hay personajes asociados al episodio -->
    @empty
    <p>No hay personajes registrados para este episodio.</p>
    @endforelse

    <hr>

    <a href="{{ url('/episodes') }}">
        Volver al listado de episodios
    </a>
</body>

</html>