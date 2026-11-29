<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Episode extends Model
{
    protected $table = 'episodes'; // indica el nombre de la tabla en la base de datos que este modelo representa

    public $timestamps = false; // evita que Eloquent intente actualizar automáticamente las columnas created_at y updated_at, que no utilizampos en tp1
    public $incrementing = false;

    protected $guarded = [];
    public function characters()

    {
        // define la relación de muchos a muchos entre Episode y Character, indicando que un episodio puede tener muchos personajes y un personaje puede aparecer en muchos episodios
        return $this->belongsToMany(
            Character::class, // modelo con el que tenemos que relacionarnos, en este caso Character
            'character_episode', // tabla intermedia que contiene las relaciones entre episodios y personajes
            'episode_id', // columna de la tabla intermedia que hace referencia a la tabla episodes
            'character_id' // columna que identifica a los personajes
        );
    }
}
