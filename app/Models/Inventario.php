<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Inventario extends Model
{
    use HasFactory;

    protected $table = 'inventarios';

    protected $fillable = [
        'producto',
        'stock_actual',
        'stock_minimo',
        'precio'
    ];

    public function detallePedidos()
    {
        return $this->hasMany(DetallePedido::class,'inventario_id');
    }
}