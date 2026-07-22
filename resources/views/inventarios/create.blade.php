@extends('adminlte::page')

@section('title','Nuevo Producto')

@section('content_header')
<h1>Registrar Producto</h1>
@stop

@section('content')

<div class="card">
<div class="card-body">
<form action="{{ route('inventarios.store') }}" method="POST">

@csrf

<div class="mb-3">
<label>Producto</label>
<input type="text" name="producto" class="form-control"required>
</div>

<div class="mb-3">
<label>Stock Actual</label>
<input type="number" name="stock_actual" class="form-control"required>
</div>

<div class="mb-3">
<label>Stock Mínimo</label>
<input type="number" name="stock_minimo" class="form-control"required>
</div>

<div class="mb-3">
<label>Precio</label>
<input type="number" step="0.01" name="precio" class="form-control"required>
</div>

<button class="btn btn-success">💾 Guardar</button>
<a href="{{ route('inventarios.index') }}" class="btn btn-secondary">Cancelar</a>

</form>

</div>

</div>

@stop