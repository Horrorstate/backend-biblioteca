<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    protected $fillable =['titulo', 'genero', 'anio', 
    'paginas', 'sinopsis', 'stock', 'autor_id'];

    public function autor()
    {
        return $this->belongsTo(Autor::class);
    }

    public function prestamos()
    {
        return $this->hasMany(Prestamo::class);
    }
}
