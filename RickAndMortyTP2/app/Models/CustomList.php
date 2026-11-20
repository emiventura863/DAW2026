<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomList extends Model
{
    // Tabla asociada al modelo
    protected $table = 'custom_lists';

    // Campos que podemos asignar masivamente
    protected $fillable = [
        'user_id',
        'name',
    ];

    // Cada lista pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    // Personajes que pertenecen a la lista
    public function characters()
    {
        return $this->belongsToMany(
            Character::class,
            'custom_list_character',
            'custom_list_id',
            'character_id'
        );
    }

    // Episodios que pertenecen a la lista
    public function episodes()
    {
        return $this->belongsToMany(
            Episode::class,
            'custom_list_episode',
            'custom_list_id',
            'episode_id'
        );
    }
}
