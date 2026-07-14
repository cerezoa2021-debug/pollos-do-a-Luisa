@extends('adminlte::page')

@section('title', 'Nuevo Turno')

@section('content_header')
    <h1>Registrar Turno</h1>
@stop

@section('content')

<div class="card">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title">Nuevo Turno</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('turnos.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Hora de Entrada</label>
                <input type="datetime-local" name="hora_entrada" class="form-control" value="{{ old('hora_entrada') }}" required>
            </div>

            <div class="mb-3">
                <label>Hora de Salida</label>
                <input type="datetime-local" name="hora_salida" class="form-control" value="{{ old('hora_salida') }}" required>
            </div>

            <div class="mb-3">
                <label>Días de Descanso</label>
                <input type="text" name="dias_descanso" class="form-control" value="{{ old('dias_descanso') }}" required>
            </div>

            <button type="submit" class="btn btn-success">💾 Guardar</button>

            <a href="{{ route('turnos.index') }}" class="btn btn-secondary">↩ Cancelar</a>

        </form>

    </div>
</div>

@stop

@section('css')
@stop

@section('js')
<script>
    console.log('Vista: turnos create');
</script>
@stop