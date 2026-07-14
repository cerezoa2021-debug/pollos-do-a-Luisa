@extends('adminlte::page')

@section('title', 'Detalle del Turno')

@section('content_header')
    <h1>Detalle del Turno</h1>
@stop

@section('content')

<div class="card">
    <div class="card-header bg-info text-white">
        <h3 class="card-title">Información del Turno</h3>
    </div>

    <div class="card-body">

        <div class="row mb-3">
            <div class="col-md-4">
                <strong>ID:</strong>
            </div>
            <div class="col-md-8">
                {{ $turno->id }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <strong>Hora de Entrada:</strong>
            </div>
            <div class="col-md-8">
                {{ $turno->hora_entrada }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <strong>Hora de Salida:</strong>
            </div>
            <div class="col-md-8">
                {{ $turno->hora_salida }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <strong>Días de Descanso:</strong>
            </div>
            <div class="col-md-8">
                {{ $turno->dias_descanso }}
            </div>
        </div>

        <a href="{{ route('turnos.index') }}" class="btn btn-secondary">← Volver</a>
        <a href="{{ route('turnos.edit', $turno) }}" class="btn btn-warning">✏️ Editar</a>

    </div>
</div>

@stop

@section('css')
@stop

@section('js')
<script>
    console.log('Vista: turnos show');
</script>
@stop