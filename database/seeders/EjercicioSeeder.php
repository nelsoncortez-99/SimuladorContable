<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ejercicio;

class EjercicioSeeder extends Seeder
{
    public function run(): void
    {
        /*Ejercicio::create([
            'enunciado' => 'Se paga la renta del local por $800 en efectivo.',
            'partida_grupo' => 'Gasto',
            'partida_cuenta' => 41031009,
            'partida_variacion' => 'Aumenta',
            'partida_movimiento' => 'Cargo',

            'contrapartida_grupo' => 'Activo',
            'contrapartida_cuenta' => 11010101,
            'contrapartida_variacion' => 'Disminuye',
            'contrapartida_movimiento' => 'Abono',
        ]);

        Ejercicio::create([
            'enunciado' => 'Se compra mercadería al contado por $1,500.',
            'partida_grupo' => 'Activo',
            'partida_cuenta' => 11020101,
            'partida_variacion' => 'Aumenta',
            'partida_movimiento' => 'Cargo',

            'contrapartida_grupo' => 'Activo',
            'contrapartida_cuenta' => 11010101,
            'contrapartida_variacion' => 'Disminuye',
            'contrapartida_movimiento' => 'Abono',
        ]);*/

            Ejercicio::create([
        'enunciado' => 'Se paga la renta del local por $800 en efectivo.',
        'partida_grupo' => 'Gasto',
        'partida_cuenta' => 41031009,
        'partida_variacion' => 'Aumenta',
        'partida_movimiento' => 'Cargo',

        'contrapartida_grupo' => 'Activo',
        'contrapartida_cuenta' => 11010101,
        'contrapartida_variacion' => 'Disminuye',
        'contrapartida_movimiento' => 'Abono',
    ]);

    Ejercicio::create([
        'enunciado' => 'La empresa recibe un pago de un cliente por $1,200 en efectivo.',
        'partida_grupo' => 'Activo',
        'partida_cuenta' => 11010101,
        'partida_variacion' => 'Aumenta',
        'partida_movimiento' => 'Cargo',

        'contrapartida_grupo' => 'Activo',
        'contrapartida_cuenta' => 11020101,
        'contrapartida_variacion' => 'Disminuye',
        'contrapartida_movimiento' => 'Abono',
    ]);

    Ejercicio::create([
        'enunciado' => 'Se compra mercadería a un proveedor nacional por $2,000 y queda pendiente de pago.',
        'partida_grupo' => 'Activo',
        'partida_cuenta' => 1105,
        'partida_variacion' => 'Aumenta',
        'partida_movimiento' => 'Cargo',

        'contrapartida_grupo' => 'Pasivo',
        'contrapartida_cuenta' => 21020101,
        'contrapartida_variacion' => 'Aumenta',
        'contrapartida_movimiento' => 'Abono',
    ]);

    Ejercicio::create([
        'enunciado' => 'La empresa paga $900 a un proveedor nacional mediante efectivo.',
        'partida_grupo' => 'Pasivo',
        'partida_cuenta' => 21020101,
        'partida_variacion' => 'Disminuye',
        'partida_movimiento' => 'Cargo',

        'contrapartida_grupo' => 'Activo',
        'contrapartida_cuenta' => 11010101,
        'contrapartida_variacion' => 'Disminuye',
        'contrapartida_movimiento' => 'Abono',
    ]);

    Ejercicio::create([
        'enunciado' => 'La empresa registra salarios por $1,500 que quedan pendientes de pago.',
        'partida_grupo' => 'Gasto',
        'partida_cuenta' => 41020101,
        'partida_variacion' => 'Aumenta',
        'partida_movimiento' => 'Cargo',

        'contrapartida_grupo' => 'Pasivo',
        'contrapartida_cuenta' => 210501,
        'contrapartida_variacion' => 'Aumenta',
        'contrapartida_movimiento' => 'Abono',
    ]);
    }
}