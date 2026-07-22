@extends('adminlte::page')

@section('title','Nuevo Detalle')

@section('content_header')
<h1>Registrar Detalle de Pedido</h1>
@stop

@section('content')

<div class="card">
<div class="card-body">
<form action="{{ route('detalle_pedidos.store') }}" method="POST">

@csrf

<div class="mb-3">
<label>Pedido</label>
<select name="pedido_id" class="form-control">
@foreach($pedidos as $pedido)

<option value="{{ $pedido->id }}">Pedido #{{ $pedido->id }}</option>

@endforeach

</select>
</div>

<div class="mb-3">
<label>Producto</label>
<select name="inventario_id" class="form-control">
@foreach($inventarios as $inventario)
<option value="{{ $inventario->id }}">{{ $inventario->producto }}</option>

@endforeach

</select>
</div>
<div class="mb-3">
<label>Cantidad</label>

<input type="number" name="cantidad" class="form-control" required></div>

<div class="mb-3">
<label>Subtotal</label>

<input type="number" step="0.01" name="subtotal" class="form-control" required></div>

<button class="btn btn-success">💾 Guardar</button>

<a href="{{ route('detalle_pedidos.index') }}" class="btn btn-secondary">Cancelar</a>

</form>

</div>

</div>

@stop