<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dueno extends Model
{
    // la clave primaria no se llama 'id'
    protected $primaryKey = 'id_persona'; 
    protected $fillable = ['nombre', 'apellido'];

    public function animales() {
        return $this->hasMany(Animal::class, 'dueno_id', 'id_persona');
    }
}