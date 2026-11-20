<?php

namespace App\Http\Controllers;

use App\Models\Episode;

class EpisodeController extends Controller
{
    // mostrar listado de recursos de la tabla episodes, 20 por pagina
    public function index()
    {
        $episodes = Episode::paginate(20); // 

        return view('episodes.index', compact('episodes')); // pasar la variable $episodes a la vista episodes.index (vista blade)
    }

    // mostrar un recurso específico de la tabla episodes por su ID
    public function show($id)
    {
        $episode = Episode::with('characters')->findOrFail($id);

        return view('episodes.show', compact('episode'));
    }
}
