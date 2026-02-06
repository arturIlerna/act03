<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Animal extends Model
{
    protected $table = 'animals';
    protected $primaryKey = 'id_animal';

    // camos que se puede rellenar
    protected $fillable = ['nombre', 'tipo', 'peso', 'enfermedad', 'comentarios', 'dueno_id'];

    public function dueno() {
        return $this->belongsTo(Dueno::class, 'dueno_id', 'id_persona');
    }
}
