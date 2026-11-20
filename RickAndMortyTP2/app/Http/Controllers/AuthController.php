<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Registra un nuevo usuario en la base de datos
    public function register(Request $request)
    {
        // Valida los datos enviados desde el formulario
        $datos = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Crea el usuario utilizando Eloquent
        $user = User::create($datos);

        // Devuelve una respuesta de confirmación
        return redirect('/login')
            ->with('success', 'Usuario registrado correctamente');
    }


    // Verifica los datos e inicia sesión
    public function login(Request $request)
    {
        // Valida los datos ingresados
        $datos = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Intenta autenticar al usuario
        if (Auth::attempt($datos)) {

            // Regenera la sesión por seguridad
            $request->session()->regenerate();

            // Redirige al listado de personajes
            return redirect('/characters');
        }

        // Si los datos son incorrectos, muestra un error
        return back()->withErrors([
            'email' => 'Correo o contraseña incorrectos.',
        ])->onlyInput('email');
    }


    // Cierra la sesión del usuario
    public function logout(Request $request)
    {
        // Cierra la sesión del usuario autenticado
        Auth::logout();

        // Invalida la sesión actual
        $request->session()->invalidate();

        // Genera un nuevo token de seguridad
        $request->session()->regenerateToken();

        // Redirige al formulario de inicio de sesión
        return redirect('/login');
    }
}
