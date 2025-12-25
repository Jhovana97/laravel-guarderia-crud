<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tutor extends Model
{
    protected $table = 'tutores'; // <--- Esto indica la tabla real
    protected $fillable = ['nombre', 'telefono', 'direccion', 'correo_electronico'];

    public function ninos()
    {
        return $this->hasMany(Nino::class);
    }
}

