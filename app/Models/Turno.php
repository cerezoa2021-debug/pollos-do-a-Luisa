<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Turno extends Model
{
    use HasFactory;

    protected $table = 'turnos';

    protected $fillable = [
        'hora_entrada',
        'hora_salida',
        'dias_descanso'
    ];

    public function empleados()
    {
        return $this->hasMany(Empleado::class, 'id_turno');
    }
}