<?php

namespace App\Http\Controllers;

use App\Models\Ejercicio;
use App\Models\CatalogoCuenta;
use Illuminate\Http\Request;

class EjercicioController extends Controller
{
    public function index()
    {
        $ejercicio = Ejercicio::inRandomOrder()->first();

        $cuentas = CatalogoCuenta::orderBy('id')->get();

        return view('ejercicios.index', compact('ejercicio', 'cuentas'));
    }

    public function evaluar(Request $request)
    {
        $request->validate([
            'ejercicio_id' => 'required|exists:ejercicios,id',

            'partida_grupo' => 'required',
            'partida_cuenta' => 'required',
            'partida_variacion' => 'required',
            'partida_movimiento' => 'required',

            'contrapartida_grupo' => 'required',
            'contrapartida_cuenta' => 'required',
            'contrapartida_variacion' => 'required',
            'contrapartida_movimiento' => 'required',
        ]);

        $ejercicio = Ejercicio::findOrFail($request->ejercicio_id);

        $respuestas = [
            'partida_grupo' => $request->partida_grupo === $ejercicio->partida_grupo,
            'partida_cuenta' => (int) $request->partida_cuenta === (int) $ejercicio->partida_cuenta,
            'partida_variacion' => $request->partida_variacion === $ejercicio->partida_variacion,
            'partida_movimiento' => $request->partida_movimiento === $ejercicio->partida_movimiento,

            'contrapartida_grupo' => $request->contrapartida_grupo === $ejercicio->contrapartida_grupo,
            'contrapartida_cuenta' => (int) $request->contrapartida_cuenta === (int) $ejercicio->contrapartida_cuenta,
            'contrapartida_variacion' => $request->contrapartida_variacion === $ejercicio->contrapartida_variacion,
            'contrapartida_movimiento' => $request->contrapartida_movimiento === $ejercicio->contrapartida_movimiento,
        ];

        $correctas = count(array_filter($respuestas));

        return view('ejercicios.resultado', compact(
            'ejercicio',
            'respuestas',
            'correctas'
        ));
    }
}