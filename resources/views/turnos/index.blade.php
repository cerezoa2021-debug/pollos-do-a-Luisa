@extends('adminlte::page')

@section('title', 'Turnos')

@section('content_header')
    <h1>Gestión de Turnos</h1>
@stop

@section('content')

<div class="mb-3">
    <a href="{{ route('turnos.create') }}" class="btn btn-success">
        ➕ Nuevo Turno
    </a>
</div>

<div class="card">
    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Hora Entrada</th>
                    <th>Hora Salida</th>
                    <th>Días de Descanso</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($turnos as $turno)
                <tr>
                    <td>{{ $turno->id }}</td>
                    <td>{{ $turno->hora_entrada }}</td>
                    <td>{{ $turno->hora_salida }}</td>
                    <td>{{ $turno->dias_descanso }}</td>
                    <td>
                        <a href="{{ route('turnos.show', $turno) }}" class="btn btn-info btn-sm"> 👁️ Ver</a>
                        <a href="{{ route('turnos.edit', $turno) }}" class="btn btn-warning btn-sm"> 📝 Editar</a>
                        <form action="{{ route('turnos.destroy', $turno) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Está seguro de eliminar este turno?')">🗑️ Eliminar</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">
                        No existen turnos registrados.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>
</div>

@stop

@section('css')
@stop

@section('js')
<script>
    console.log('Vista: turnos index');
</script>
@stop