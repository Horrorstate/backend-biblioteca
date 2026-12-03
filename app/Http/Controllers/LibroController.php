<?php

namespace App\Http\Controllers;
use App\Http\Requests\LibroRequest;
use App\Http\Resources\LibroResource;
use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return LibroResource::collection(Libro::with('autor')->get());
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'titulo'   => 'required|string|max:255',
            'genero'   => 'required|string|max:100',
            'anio'     => 'nullable|integer|min:1|max:' . date('Y'), //para la fecha maxima, hoy. 
            'paginas'  => 'nullable|integer|min:1',
            'portada'  => 'nullable|string',
            'sinopsis' => 'nullable|string',
            'stock'    => 'nullable|integer|min:0',
            'autor_id' => 'required|exists:autores,id',
    ]);

    $libro = Libro::create($datos);

    return response()->json($libro->load('autor'), 201);

    }

    /**
     * Display the specified resource.
     */
    public function show(Libro $libro)
    {
         return new LibroResource($libro->load('autor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LibroRequest $request, Libro $libro)
    {
        $libro->update($request->validated());

        return new LibroResource($libro->load('autor'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Libro $libro)
    {
        $libro->delete();

        return response()->noContent(); //error 204
    }
}

//borrar esto cuando escriba el readme
// Ejemplos de prueba para put y post 
// {
//   "titulo": "El túnel",
//   "genero": "Novela",
//   "anio": 1948,
//   "paginas": 160,
//   "stock": 2,
//   "autor_id": 1
// }