@extends('adminlte::page')

@section('title','Detalle Pedido')

@section('content_header')
<h1>Información del Detalle</h1>
@stop

@section('content')

<div class="card">
<div class="card-body">
<p><strong>ID:</strong> {{ $detallePedido->id }}</p>
<p><strong>Pedido:</strong> {{ $detallePedido->pedido->id }}</p>
<p><strong>Producto:</strong> {{ $detallePedido->inventario->producto }}</p>
<p><strong>Cantidad:</strong> {{ $detallePedido->cantidad }}</p>
<p><strong>Subtotal:</strong> Bs. {{ number_format($detallePedido->subtotal,2) }}</p>

<a href="{{ route('detalle_pedidos.index') }}" class="btn btn-secondary">Volver</a>
<a href="{{ route('detalle_pedidos.edit',$detallePedido) }}" class="btn btn-warning">Editar</a>

</div>

</div>

@stop