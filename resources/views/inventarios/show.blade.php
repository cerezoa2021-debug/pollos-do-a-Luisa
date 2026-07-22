@extends('adminlte::page')

@section('title','Detalle Producto')

@section('content_header')
<h1>Detalle del Producto</h1>
@stop

@section('content')

<div class="card">
<div class="card-body">

<p><strong>ID:</strong> {{ $inventario->id }}</p>
<p><strong>Producto:</strong> {{ $inventario->producto }}</p>
<p><strong>Stock Actual:</strong> {{ $inventario->stock_actual }}</p>
<p><strong>Stock Mínimo:</strong> {{ $inventario->stock_minimo }}</p>
<p><strong>Precio:</strong> Bs. {{ number_format($inventario->precio,2) }}</p>

<a href="{{ route('inventarios.index') }}" class="btn btn-secondary">Volver</a>
<a href="{{ route('inventarios.edit',$inventario) }}" class="btn btn-warning">Editar</a>

</div>

</div>

@stop