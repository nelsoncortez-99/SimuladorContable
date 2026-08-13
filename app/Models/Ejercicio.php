<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ejercicio extends Model
{
    protected $table = 'ejercicios';

    protected $fillable = [
        'enunciado',

        'partida_grupo',
        'partida_cuenta',
        'partida_variacion',
        'partida_movimiento',

        'contrapartida_grupo',
        'contrapartida_cuenta',
        'contrapartida_variacion',
        'contrapartida_movimiento',
    ];

        public function cuentaPartida()
    {
        return $this->belongsTo(
            CatalogoCuenta::class,
            'partida_cuenta',
            'id'
        );
    }

    public function cuentaContrapartida()
    {
        return $this->belongsTo(
            CatalogoCuenta::class,
            'contrapartida_cuenta',
            'id'
        );
    }
}
