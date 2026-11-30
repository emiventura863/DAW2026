<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>{{ $location->name }} - Rick and Morty</title>
</head>

<body>

    @include('parciales.navbar')

    <h1>{{ $location->name }}</h1>

    <p>Tipo: {{ $location->type }}</p>
    <p>Dimensión: {{ $location->dimension }}</p>

    <hr>

    <h2>Personajes en esta ubicación</h2>

    <!-- recorre y muestra los personajes -->
    @forelse ($location->characters as $character)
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
    @empty
    <p>No hay personajes registrados en esta ubicación.</p>
    @endforelse

    <hr>

    <a href="{{ url('/locations') }}">
        Volver al listado de ubicaciones
    </a>
</body>

</html>