<?php

namespace App\Http\Controllers;

use App\Models\Episode;
use Illuminate\Support\Facades\Auth;

class EpisodeController extends Controller
{
    // mostrar listado de recursos de la tabla episodes, 20 por pagina
    public function index()
    {
        $episodes = Episode::paginate(20); // 

        return view('episodes.index', compact('episodes')); // pasar la variable $episodes a la vista episodes.index (vista blade)
    }

    // mostrar un recurso específico de la tabla episodes por su ID

    // Muestra el detalle de un episodio
    public function show(int $id)
    {
        $episode = Episode::with('characters')->findOrFail($id);

        // Obtiene las listas si el usuario inició sesión
        if (Auth::check()) {

        // Indica al editor que $usuario es una instancia del modelo User
            /** @var \App\Models\User $usuario */
            $usuario = Auth::user();

            // Obtiene únicamente las listas de episodios del usuario
            $listas = $usuario->customLists()
                ->where('type', 'episodes')
                ->get();
        } else {
            $listas = collect();
        }

        return view('episodes.show', compact('episode', 'listas'));
    }
}
