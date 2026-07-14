@extends('adminlte::page')

@section('title', 'Nuevo Empleado')

@section('content_header')
    <h1>Registrar Empleado</h1>
@stop

@section('content')

<div class="card">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title">Nuevo Empleado</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('empleados.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>CI</label>
                <input type="number" name="ci" class="form-control" value="{{ old('ci') }}" required>
            </div>
            <div class="mb-3">
                <label>Nombre Completo</label>
                <input type="text" name="nombre_completo" pattern="[A-Za-z\s]+" title="Solo se permiten letras" class="form-control" value="{{ old('nombre_completo') }}" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>
            <div class="mb-3">
                <label>Rol</label>
                <input type="text" name="rol" class="form-control" value="{{ old('rol') }}" required>
            </div>
            <div class="mb-3">
                <label>Turno</label>
                <select name="id_turno" class="form-control" required>
                    <option value="">Seleccione un turno</option>
                    @foreach($turnos as $turno)
                        <option value="{{ $turno->id }}">
                            {{ $turno->hora_entrada }}
                            {{ $turno->hora_salida }}
                            ({{ $turno->dias_descanso }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mt-4">
                <button class="btn btn-success">💾 Guardar</button>
                <a href="{{ route('empleados.index') }}" class="btn btn-secondary">↩ Cancelar</a>
            </div>
        </form>
    </div>
</div>

@stop

@section('css')
@stop

@section('js')
@stop