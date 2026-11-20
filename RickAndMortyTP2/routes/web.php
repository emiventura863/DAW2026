
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\EpisodeController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomListController;

// pagina de inicio
Route::get('/', function () {
    return view('welcome');
});

// rutas de personajes
Route::get('/characters', [CharacterController::class, 'index']); // llamar al metodo index del controlador CharacterController, listar personajes
Route::get('/characters/{id}', [CharacterController::class, 'show']); // llamar al metodo show del controlador CharacterController, mostrar personaje con id especifico

// Rutas de episodios
Route::get('/episodes', [EpisodeController::class, 'index']);
Route::get('/episodes/{id}', [EpisodeController::class, 'show']);

// Rutas de ubicaciones
Route::get('/locations', [LocationController::class, 'index']);
Route::get('/locations/{id}', [LocationController::class, 'show']);


// Muestra el formulario de registro
Route::get('/register', function () {
    return view('auth.register');
});

// Procesa el formulario y registra al usuario
Route::post('/register', [AuthController::class, 'register']);


// Muestra el formulario de inicio de sesión
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Procesa el inicio de sesión
Route::post('/login', [AuthController::class, 'login']);

// Cierra la sesión del usuario autenticado
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth');

// Muestra las listas del usuario autenticado
Route::get('/custom-lists', [CustomListController::class, 'index'])
    ->middleware('auth')
    ->name('custom_lists.index');


// Guarda una nueva lista del usuario autenticado
Route::post('/custom-lists', [CustomListController::class, 'store'])
    ->middleware('auth')
    ->name('custom_lists.store');


// Muestra el detalle de una lista personalizada
Route::get('/custom-lists/{id}', [CustomListController::class, 'show'])
    ->middleware('auth')
    ->name('custom_lists.show');


// Agrega un personaje a una lista personalizada
Route::post(
    '/custom-lists/{id}/characters',
    [CustomListController::class, 'addCharacter']
)
    ->middleware('auth')
    ->name('custom_lists.characters.store');


// Quita un personaje de una lista personalizada
Route::delete(
    '/custom-lists/{id}/characters/{characterId}',
    [CustomListController::class, 'removeCharacter']
)
    ->middleware('auth')
    ->name('custom_lists.characters.destroy');


// Agrega un episodio a una lista personalizada
Route::post(
    '/custom-lists/{id}/episodes',
    [CustomListController::class, 'addEpisode']
)
    ->middleware('auth')
    ->name('custom_lists.episodes.store');

// Quita un episodio de una lista personalizada
Route::delete(
    '/custom-lists/{id}/episodes/{episodeId}',
    [CustomListController::class, 'removeEpisode']
)
    ->middleware('auth')
    ->name('custom_lists.episodes.destroy');
