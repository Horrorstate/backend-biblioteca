<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{
    protected $fillable = [
        'libro_id', 'nombre_socio', 'correo_socio',
        'fecha_prestamo', 'fecha_devolucion', 'fecha_limite'
    ];


    public function libro()
    {
        return $this->belongsTo(Libro::class);
    }
}
