@extends('adminlte::page')

@section('title', 'Detalle Pedidos')

@section('content_header')
    <h1>Gestión de Detalle de Pedidos</h1>
@stop

@section('content')

<div class="mb-3">
    <a href="{{ route('detalle_pedidos.create') }}" class="btn btn-success">➕ Nuevo Detalle</a>
</div>

<div class="card">

<div class="card-body table-responsive">

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>
    <th>ID</th>
    <th>Pedido</th>
    <th>Producto</th>
    <th>Cantidad</th>
    <th>Subtotal</th>
    <th>Acciones</th>
</tr>

</thead>

<tbody>

@foreach($detallePedidos as $detalle)
<tr>

<td>{{ $detalle->id }}</td>
<td>{{ $detalle->pedido->id }}</td>
<td>{{ $detalle->inventario->producto }}</td>
<td>{{ $detalle->cantidad }}</td>
<td>Bs. {{ number_format($detalle->subtotal,2) }}</td>
<td>

<a href="{{ route('detalle_pedidos.show',$detalle) }}" class="btn btn-info btn-sm">👁️ Ver</a>
<a href="{{ route('detalle_pedidos.edit',$detalle) }}" class="btn btn-warning btn-sm">✏️ Editar</a>

<form action="{{ route('detalle_pedidos.destroy',$detalle) }}" method="POST" class="d-inline">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar detalle?')">🗑️ Eliminar</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

@stop