@extends('adminlte::page')

@section('title','Editar Producto')

@section('content_header')
<h1>Editar Producto</h1>
@stop

@section('content')

<div class="card">
<div class="card-body">
<form action="{{ route('inventarios.update',$inventario) }}" method="POST">
@csrf
@method('PUT')

<div class="mb-3">
<label>Producto</label>
<input type="text" name="producto" class="form-control" value="{{ $inventario->producto }}" required>
</div>

<div class="mb-3">
<label>Stock Actual</label>
<input type="number" name="stock_actual" class="form-control" value="{{ $inventario->stock_actual }}"required>
</div>

<div class="mb-3">
<label>Stock Mínimo</label>
<input type="number" name="stock_minimo" class="form-control" value="{{ $inventario->stock_minimo }}"required>
</div>

<div class="mb-3">
<label>Precio</label>
<input type="number"step="0.01" name="precio" class="form-control" value="{{ $inventario->precio }}" required></div>
<button class="btn btn-primary">Actualizar</button>
<a href="{{ route('inventarios.index') }}" class="btn btn-secondary">Cancelar</a>

</form>

</div>

</div>

@stop