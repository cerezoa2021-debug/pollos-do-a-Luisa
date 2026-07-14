@extends('adminlte::page')

@section('title', 'Editar Empleado')

@section('content_header')
    <h1>Editar Empleado</h1>
@stop

@section('content')

<div class="card">
    <div class="card-header bg-warning">
        <h3 class="card-title">Editar Empleado</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('empleados.update', $empleado) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>CI</label>
                <input type="number" name="ci" class="form-control" value="{{ old('ci', $empleado->ci) }}"required>
            </div>
            <div class="mb-3">
                <label>Nombre Completo</label>
                <input type="text"  pattern="[A-Za-z\s]+" title="Solo se permiten letras" name="nombre_completo" class="form-control" value="{{ old('nombre_completo', $empleado->nombre_completo) }}"required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $empleado->email) }}"required>
            </div>
            <div class="mb-3">
                <label>Rol</label>
                <input type="text" name="rol" class="form-control"value="{{ old('rol', $empleado->rol) }}"required>
            </div>
            <div class="mb-3">
                <label>Turno</label>
                <select name="id_turno" class="form-control" required>
                    @foreach($turnos as $turno)
                        <option
                            value="{{ $turno->id }}"
                            {{ $empleado->id_turno == $turno->id ? 'selected' : '' }}>
                            {{ $turno->hora_entrada }}
                            {{ $turno->hora_salida }}
                            ({{ $turno->dias_descanso }})
                        </option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-primary">💾 Actualizar</button>
            <a href="{{ route('empleados.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

@stop

@section('css')
@stop

@section('js')
@stop