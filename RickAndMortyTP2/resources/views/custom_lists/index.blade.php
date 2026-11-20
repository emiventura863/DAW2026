<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Mis listas - Rick and Morty</title>
</head>

<body>

    <!--  reutiliza la barra de navegación -->
    @include('parciales.navbar')

    <h1>Mis listas personalizadas</h1>


    <!-- Mensaje de confirmación -->
    @if (session('success'))
    <p>{{ session('success') }}</p>
    @endif

    <!-- Formulario para crear una lista -->
    <form action="{{ url('/custom-lists') }}" method="POST">
        @csrf

        <label for="name">Nombre de la lista:</label>

        <input type="text"
            name="name"
            id="name"
            value="{{ old('name') }}"
            placeholder="Mis favoritos..."
            maxlength="255"
            required>

        <!-- Selección del tipo de contenido de la lista -->
        <label for="type">Tipo de lista:</label>

        <select name="type" id="type" required>
            <option value="">Seleccionar tipo</option>
            <option value="characters">Personajes</option>
            <option value="episodes">Episodios</option>
        </select>

        <button type="submit">Crear lista</button>
    </form>

    <!-- Muestra los errores de validación -->
    @error('name')
    <p>{{ $message }}</p>
    @enderror

    <hr>


    @forelse ($listas as $lista)
    <div>
        <h2>{{ $lista->name }}</h2>

        <a href="{{ route('custom_lists.show', $lista->id) }}">
            Ver detalle
        </a>
    </div>
    <hr>
    @empty
    <p>Todavía no tenés listas personalizadas.</p>
    @endforelse

</body>

</html>