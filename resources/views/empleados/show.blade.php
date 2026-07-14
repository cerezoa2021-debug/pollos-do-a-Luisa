@extends('adminlte::page')

@section('title', 'Detalle del Empleado')

@section('content_header')
    <h1>Detalle del Empleado</h1>
@stop

@section('content')

<div class="card">
    <div class="card-header bg-info text-white">
        <h3 class="card-title">Información del Empleado</h3>
    </div>

    <div class="card-body">

        <div class="row mb-3">
            <div class="col-md-4">
                <strong>ID:</strong>
            </div>
            <div class="col-md-8">
                {{ $empleado->id }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <strong>CI:</strong>
            </div>
            <div class="col-md-8">
                {{ $empleado->ci }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <strong>Nombre Completo:</strong>
            </div>
            <div class="col-md-8">
                {{ $empleado->nombre_completo }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <strong>Email:</strong>
            </div>
            <div class="col-md-8">
                {{ $empleado->email }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <strong>Rol:</strong>
            </div>
            <div class="col-md-8">
                {{ $empleado->rol }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <strong>Hora de Entrada:</strong>
            </div>
            <div class="col-md-8">
                {{ $empleado->turno->hora_entrada }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <strong>Hora de Salida:</strong>
            </div>
            <div class="col-md-8">
                {{ $empleado->turno->hora_salida }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <strong>Días de Descanso:</strong>
            </div>
            <div class="col-md-8">
                {{ $empleado->turno->dias_descanso }}
            </div>
        </div>
        <a href="{{ route('empleados.index') }}" class="btn btn-secondary">← Volver</a>
        <a href="{{ route('empleados.edit', $empleado) }}" class="btn btn-warning">✏️ Editar</a>

    </div>
</div>

@stop

@section('css')
@stop

@section('js')
<script>
    console.log('Vista: empleados show');
</script>
@stop