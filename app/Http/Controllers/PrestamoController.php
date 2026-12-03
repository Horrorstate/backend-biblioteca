<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\Prestamo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrestamoController extends Controller
{
    const MAX_PRESTAMOS_ACTIVOS = 3;
    const DIAS_PRESTAMO = 14;

    public function index(Request $request)
    {
        $query = Prestamo::with('libro.autor');

        if ($request->boolean('activos')) {
            $query->whereNull('fecha_devolucion');
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'libro_id'     => 'required|exists:libros,id',
            'nombre_socio' => 'required|string|max:255',
            'correo_socio' => 'required|email|max:255',
        ]);

        $libro = Libro::findOrFail($datos['libro_id']);

        if ($libro->stock < 1) {
            return response()->json([
                'message' => 'No hay libros disponibles.',
            ], 409);
        }

        $activos = Prestamo::where('correo_socio', $datos['correo_socio'])
            ->whereNull('fecha_devolucion')
            ->count();

        if ($activos >= self::MAX_PRESTAMOS_ACTIVOS) {
            return response()->json([
                'message' => 'El socio ya tiene ' . self::MAX_PRESTAMOS_ACTIVOS . ' préstamos activos.',
            ], 409);
        }

        $prestamo = DB::transaction(function () use ($datos, $libro) {
            $libro->decrement('stock');

            return Prestamo::create([
                'libro_id'       => $libro->id,
                'nombre_socio'   => $datos['nombre_socio'],
                'correo_socio'   => $datos['correo_socio'],
                'fecha_prestamo' => now()->toDateString(),
                'fecha_limite'   => now()->addDays(self::DIAS_PRESTAMO)->toDateString(),
            ]);
        });

        return response()->json($prestamo->load('libro.autor'), 201);
    }

    public function devolver(Prestamo $prestamo)
    {
        if ($prestamo->fecha_devolucion !== null) {
            return response()->json([
                'message' => 'Este préstamo ya fue devuelto.',
            ], 409);
        }

        DB::transaction(function () use ($prestamo) {
            $prestamo->update(['fecha_devolucion' => now()->toDateString()]);
            $prestamo->libro->increment('stock');
        });

        $conAtraso = now()->startOfDay()->gt(Carbon::parse($prestamo->fecha_limite));

        return response()->json([
            'message'             => 'Libro devuelto correctamente.',
            'devuelto_con_atraso' => $conAtraso,
            'prestamo'            => $prestamo->load('libro.autor'),
        ]);
    }
}