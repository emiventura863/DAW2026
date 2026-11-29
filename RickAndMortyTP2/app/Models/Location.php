<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $table = 'locations';

    public $timestamps = false;
    public $incrementing = false;

    protected $guarded = [];


    public function characters()
    {
        // hasMany define la relación de uno a muchos entre Location y Character, indicando que una ubicación puede tener muchos personajes asociados
        return $this->hasMany(
            Character::class,
            'location_id'
        );
    }
}
