<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Actividad extends Model
{
    protected $table = 'actividades';

    protected $fillable = ['nino_id', 'tipo_actividad_id', 'fecha', 'descripcion'];

    public function nino()
    {
        return $this->belongsTo(Nino::class);
    }

    public function tipoActividad()
    {
        return $this->belongsTo(TipoActividad::class , 'tipo_actividad_id');
    }
}
