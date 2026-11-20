<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Episodios - Rick and Morty</title>
</head>

<body>

    @include('parciales.navbar')

    <h1>Listado de episodios</h1>

    <!--  Itera sobre cada episodio en la colección $episodes -->
    @foreach ($episodes as $episode)
    <div>
        <h2>{{ $episode->name }}</h2>

        <!--  muestra el código del episodio (por ejemplo, "S01E01" para la primera temporada, primer episodio) -->
        <p>Código: {{ $episode->episode }}</p>

        <!--  muestra la fecha de estreno del episodio -->
        <p>Fecha de estreno: {{ $episode->air_date }}</p>

        <a href="{{ url('/episodes/' . $episode->id) }}">
            Ver detalle
        </a>

        <hr>
    </div>
    @endforeach

    {{ $episodes->links() }}
</body>

</html>