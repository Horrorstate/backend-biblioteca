<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LibroResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return [
            'id'       => $this->id,
            'titulo'   => $this->titulo,
            'autor'    => $this->autor->nombre,
            'anio'     => $this->anio,
            'genero'   => $this->genero,
            'paginas'  => $this->paginas,
            'portada'  => $this->portada,
            'sinopsis' => $this->sinopsis,
            'stock'    => $this->stock,
        ];
    }
}
