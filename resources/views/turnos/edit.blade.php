@extends('adminlte::page')

@section('title', 'Editar Turno')

@section('content_header')
    <h1>Editar Turno</h1>
@stop

@section('content')

<div class="card">
    <div class="card-header bg-warning">
        <h3 class="card-title">Editar Turno</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('turnos.update', $turno) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Hora de Entrada</label>
                <input type="datetime-local" name="hora_entrada" class="form-control" value="{{ old('hora_entrada', \Carbon\Carbon::parse($turno->hora_entrada)->format('Y-m-d\TH:i')) }}" required>
            </div>

            <div class="mb-3">
                <label>Hora de Salida</label>
                <input type="datetime-local" name="hora_salida" class="form-control" value="{{ old('hora_salida', \Carbon\Carbon::parse($turno->hora_salida)->format('Y-m-d\TH:i')) }}" required>
            </div>

            <div class="mb-3">
                <label>Días de Descanso</label>
                <input type="text" name="dias_descanso" class="form-control" value="{{ old('dias_descanso', $turno->dias_descanso) }}" required>
            </div>

            <button type="submit" class="btn btn-primary">💾 Actualizar</button>

            <a href="{{ route('turnos.index') }}" class="btn btn-secondary">↩ Cancelar</a>

        </form>

    </div>
</div>

@stop

@section('css')
@stop

@section('js')
<script>
    console.log('Vista: turnos edit');
</script>
@stop