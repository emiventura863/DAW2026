<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión - Rick and Morty</title>
</head>

<body>

    <h1>Iniciar sesión</h1>

    @if (session('success'))
    <p>{{ session('success') }}</p>
    @endif

    <form action="{{ url('/login') }}" method="POST">
        @csrf

        <label>Correo electrónico:</label>
        <input type="email"
            name="email"
            value="{{ old('email') }}"
            required>

        <br><br>

        <label>Contraseña:</label>
        <input type="password"
            name="password"
            required>

        <br><br>

        <button type="submit">Ingresar</button>
    </form>

    @if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    @endif

    <p>
        ¿No tenés cuenta?
        <a href="{{ url('/register') }}">Registrate acá</a>
    </p>

</body>

</html>