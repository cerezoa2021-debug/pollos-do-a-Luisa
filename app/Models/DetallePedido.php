<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DetallePedido extends Model
{
    use HasFactory;

    protected $table = 'detalle_pedidos';
    protected $fillable = [
        'pedido_id',
        'inventario_id',
        'cantidad',
        'subtotal'
    ];
    public function pedido()
    {
        return $this->belongsTo(Pedido::class,'pedido_id');
    }
    public function inventario()
    {
        return $this->belongsTo(Inventario::class,'inventario_id');
    }
}