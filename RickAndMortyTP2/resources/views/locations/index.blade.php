<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ubicaciones - Rick and Morty</title>
</head>

<body>

    @include('parciales.navbar')

    <h1>Listado de ubicaciones</h1>

    <!--  Itera sobre cada ubicación en la colección $locations y muestra su información. permite mostrar un mensaje si no hay ubicaciones registradas -->
    @forelse ($locations as $location)
    <div>
        <!--  muestra el nombre de la ubicación en un encabezado h2 -->
        <h2>{{ $location->name }}</h2>

        <!--  muestra el tipo de la ubicación (por ejemplo, "Planeta", "Dimensión", etc.) -->
        <p>Tipo: {{ $location->type }}</p>

        <!--  muestra la dimensión a la que pertenece la ubicación -->
        <p>Dimensión: {{ $location->dimension }}</p>

        <a href="{{ url('/locations/' . $location->id) }}">
            Ver detalle
        </a>

        <hr>
    </div>

    @empty
    <p>No hay ubicaciones registradas.</p>
    @endforelse

    {{ $locations->links() }}
</body>

</html>