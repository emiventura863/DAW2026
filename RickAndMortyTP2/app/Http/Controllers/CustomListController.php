<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomListController extends Controller
{
    // Muestra las listas del usuario autenticado
    public function index(Request $request)
    {
        // Obtiene las listas del usuario que inició sesión
        $listas = $request->user()
            ->customLists()
            ->get();

        // Envía las listas a la vista Blade
        return view('custom_lists.index', compact('listas'));
    }


    // Crea una nueva lista para el usuario autenticado
    public function store(Request $request)
    {
        // Valida el nombre de la lista
        $datos = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:characters,episodes'
        ]);

        // Guarda la lista asociada al usuario autenticado
        $request->user()->customLists()->create($datos);

        // Redirige al listado de listas personalizadas
        return redirect()->route('custom_lists.index')
            ->with('success', 'Lista creada correctamente.');
    }


    // Muestra el detalle de una lista del usuario autenticado
    public function show(Request $request, $id)
    {
        $lista = $request->user()->customLists()
            ->with(['characters', 'episodes'])
            ->findOrFail($id);

        return view('custom_lists.show', compact('lista'));
    }

    // Agrega un personaje a una lista del usuario autenticado
    public function addCharacter(Request $request, $id)
    {
        $datos = $request->validate([
            'character_id' => 'required|integer|exists:characters,id',
        ]);

        $lista = $request->user()->customLists()
            ->where('type', 'characters')
            ->findOrFail($id);

        $lista->characters()->syncWithoutDetaching([
            $datos['character_id']
        ]);

        return redirect()->route('custom_lists.show', $lista->id)
            ->with('success', 'Personaje agregado correctamente.');
    }


    // Quita un personaje de una lista del usuario autenticado
    public function removeCharacter(Request $request, $id, $characterId)
    {
        $lista = $request->user()->customLists()->findOrFail($id);

        $lista->characters()->detach($characterId); // 	detach elimina una asociacion 

        return redirect()->route('custom_lists.show', $lista->id)
            ->with('success', 'Personaje quitado correctamente.');
    }


    // Agrega un episodio a una lista del usuario autenticado
    public function addEpisode(Request $request, $id)
    {
        $datos = $request->validate([
            'episode_id' => 'required|integer|exists:episodes,id',
        ]);

        $lista = $request->user()->customLists()
            ->where('type', 'episodes')
            ->findOrFail($id);

        $lista->episodes()->syncWithoutDetaching([
            $datos['episode_id']
        ]);

        return redirect()->route('custom_lists.show', $lista->id)
            ->with('success', 'Episodio agregado correctamente.');
    }

    // Quita un episodio de una lista del usuario autenticado
    public function removeEpisode(Request $request, $id, $episodeId)
    {
        $lista = $request->user()->customLists()->findOrFail($id);

        $lista->episodes()->detach($episodeId);

        return redirect()->route('custom_lists.show', $lista->id)
            ->with('success', 'Episodio quitado correctamente.');
    }
}
