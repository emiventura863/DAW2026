<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>{{ $lista->name }}</title>
</head>

<body>

    @include('parciales.navbar')

    <h1>{{ $lista->name }}</h1>

    <a href="{{ route('custom_lists.index') }}">
        Volver a mis listas
    </a>

    <hr>

    @if ($lista->type === 'characters')

    <h2>Personajes de la lista</h2>

    @forelse ($lista->characters as $character)
    <div>
        <img src="{{ $character->image }}" width="100">

        <a href="{{ url('/characters/' . $character->id) }}">
            {{ $character->name }}
        </a>

        <form action="{{ route('custom_lists.characters.destroy', [$lista->id, $character->id]) }}"
            method="POST">
            @csrf
            @method('DELETE')

            <button type="submit">Quitar personaje</button>
        </form>
    </div>
    @empty
    <p>No hay personajes en esta lista.</p>
    @endforelse

    @endif

    <hr>

    @if ($lista->type === 'episodes')

    <h2>Episodios de la lista</h2>

    @forelse ($lista->episodes as $episode)
    <div>
        <a href="{{ url('/episodes/' . $episode->id) }}">
            {{ $episode->name }}
        </a>

        <form action="{{ route('custom_lists.episodes.destroy', [$lista->id, $episode->id]) }}"
            method="POST">
            @csrf
            @method('DELETE')

            <button type="submit">Quitar episodio</button>
        </form>
    </div>
    @empty
    <p>No hay episodios en esta lista.</p>
    @endforelse

    @endif

</body>

</html>