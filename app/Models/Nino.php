<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nino extends Model
{
    protected $fillable  = ['nombre', 'fecha_nacimiento', 'tutor_id'];


    public function tutor()
    {
        return $this->belongsTo(Tutor::class);
    }

    public function actividades()
    {
        return $this->hasMany(Actividad::class);
    }
}
