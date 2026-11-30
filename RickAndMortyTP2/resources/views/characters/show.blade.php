<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>{{ $character->name }} - Rick and Morty</title>
</head>

<body>

    @include('parciales.navbar')

    <h1>{{ $character->name }}</h1>

    <img src="{{ $character->image }}"
        alt="{{ $character->name }}"
        width="250">

    <p>Estado: {{ $character->status }}</p>
    <p>Especie: {{ $character->species }}</p>
    <p>Género: {{ $character->gender }}</p>


    <h3>Ubicación actual</h3>

    <!-- // accede a la ubicacion relacionada mediante eloquent -->
    @if ($character->location)
    <p>
        <a href="{{ url('/locations/' . $character->location->id) }}">
            {{ $character->location->name }}
        </a>
    </p>
    @else
    <p>Ubicación desconocida.</p>
    @endif


    <hr>


    @auth
    <h2>Agregar a una lista personalizada</h2>

    @forelse ($listas as $lista)
    <form action="{{ route('custom_lists.characters.store', $lista->id) }}"
        method="POST">

        @csrf

        <input type="hidden" name="character_id"
            value="{{ $character->id }}">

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


    <h2>Episodios en los que aparece</h2>

    @forelse ($character->episodes as $episode)
    <div>
        <p>
            <a href="{{ url('/episodes/' . $episode->id) }}">
                {{ $episode->name }}
            </a>
            - {{ $episode->episode }}
        </p>
    </div>

    @empty
    <p>No hay episodios registrados para este personaje.</p>
    @endforelse

    <hr>

    <a href="{{ url('/characters') }}">
        Volver al listado de personajes
    </a>
</body>

</html>