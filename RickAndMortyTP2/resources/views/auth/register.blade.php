<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registro - Rick and Morty</title>
</head>

<body>

    <h1>Registrarse</h1>

    <!-- // envia datos al servidor mediante el metodo POST a la ruta /register -->
    <form action="{{ url('/register') }}" method="POST">
        <!-- // token de seguridad para proteger contra solicitudes falsificadas (CSRF) -->
        @csrf

        <label>Nombre:</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <br><br>

        <label>Correo electrónico:</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <br><br>

        <label>Contraseña:</label>
        <input type="password" name="password" required>

        <br><br>

        <label>Confirmar contraseña:</label>
        <input type="password" name="password_confirmation" required>

        <br><br>

        <button type="submit">Registrarse</button>
    </form>

    <!-- // comprueba si hay errores de validación y los muestra en una lista -->
    @if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    @endif

</body>

</html>