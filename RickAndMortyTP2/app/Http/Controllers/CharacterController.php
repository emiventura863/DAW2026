<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Character;
use Illuminate\Support\Facades\Auth;

class CharacterController extends Controller
{
    // mostrar listado de recursos de la tabla characters

    public function index(Request $request)
    {
        // Obtiene los filtros enviados desde el formulario
        $search = $request->input('search');
        $status = $request->input('status');
        $species = $request->input('species');

        // Prepara la consulta de personajes
        $query = Character::query();

        // Filtra por nombre
        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        // Filtra por estado
        if (in_array($status, ['Alive', 'Dead', 'unknown'], true)) {
            $query->where('status', $status);
        }

        // Filtra por especie
        if ($species) {
            $query->where('species', 'like', '%' . $species . '%');
        }

        // Obtiene los resultados paginados
        $characters = $query->paginate(20)
            ->withQueryString();

        return view('characters.index', compact('characters'));
    }


    // Muestra el detalle de un personaje

    // Muestra el detalle de un personaje
    public function show(int $id)
    {
        $character = Character::with(['episodes', 'location'])
            ->findOrFail($id);

        // Obtiene las listas si el usuario inició sesión
        if (Auth::check()) {
            // Indica al editor que $usuario es una instancia del modelo User
            /** @var \App\Models\User $usuario */
            $usuario = Auth::user();

            // Obtiene únicamente las listas de personajes del usuario
            $listas = $usuario->customLists()
                ->where('type', 'characters')
                ->get();
        } else {
            $listas = collect();
        }


        return view('characters.show', compact('character', 'listas'));
    }
}
