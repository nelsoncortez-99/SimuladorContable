<?php

namespace App\Models;
use App\Models\Ejercicio;
use Illuminate\Database\Eloquent\Model;

class CatalogoCuenta extends Model
{
    protected $table = 'cuentas';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id',
        'cuenta',
    ];

    public function ejerciciosPartida()
{
    return $this->hasMany(
        Ejercicio::class,
        'partida_cuenta',
        'id'
    );
}

public function ejerciciosContrapartida()
{
    return $this->hasMany(
        Ejercicio::class,
        'contrapartida_cuenta',
        'id'
    );
}
}
