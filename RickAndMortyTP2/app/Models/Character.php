<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Character extends Model
{
    protected $table = 'characters';

    public $timestamps = false; // indica a laravel que no gestione automaticamente los campos created_at y updated_at, tp1 no tiene esos campos
    public $incrementing = false;

    protected $guarded = [];
    public function episodes()
    {
        // define la relación de muchos a muchos entre Character y Episode, indicando que un personaje puede aparecer en muchos episodios y un episodio puede tener muchos personajes
        return $this->belongsToMany(
            Episode::class, // modelo con el que tenemos que relacionarnos, en este caso Episode
            'character_episode', // tabla intermedia que contiene las relaciones entre personajes y episodios
            'character_id', // columna de la tabla intermedia que hace referencia a la tabla characters
            'episode_id' // columna que identifica a los episodios
        );
    }


    public function location()
    {
        // belongsTo define la relación de uno a muchos entre Character y Location, indicando que un personaje pertenece a una ubicación específica
        return $this->belongsTo(
            Location::class,
            'location_id'
        );
    }
}
