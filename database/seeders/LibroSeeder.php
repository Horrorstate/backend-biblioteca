<?php

namespace Database\Seeders;


use App\Models\Autor;
use App\Models\Libro;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LibroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $libros = json_decode(
            file_get_contents(database_path('seeders/Libros.json')),
            true
        );

        foreach ($libros as $item) {
            $autor = Autor::firstOrCreate(['nombre' => $item['autor']]);


            Libro::create([
                'id' => $item['id'],
                'titulo' => $item['titulo'],
                'genero' => $item['genero'],
                'anio' => $item['anio'] ?? null,
                'paginas' => $item['paginas'] ?? null,
                'portada' => $item['portada'] ?? null,
                'sinopsis' => $item['sinopsis'] ?? null,
                'autor_id' => $autor->id,
            ]);
        }
    }
}
