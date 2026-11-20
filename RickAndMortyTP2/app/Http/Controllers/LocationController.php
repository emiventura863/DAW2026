<?php

namespace App\Http\Controllers;

use App\Models\Location;

class LocationController extends Controller
{
    // obtiene las ubicaciones de MySQL, mostrando 20 por página
    public function index()
    {
        $locations = Location::paginate(20);

        return view('locations.index', compact('locations'));
    }

    public function show($id)
    {
        $location = Location::with('characters')->findOrFail($id);

        return view('locations.show', compact('location'));
    }
}
