@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>🗡️ Catálogo de Jefes de Dark Souls</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('bosses.create') }}" class="btn btn-primary">
                ➕ Agregar Jefe
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($bosses->isEmpty())
        <div class="alert alert-info">
            No hay jefes registrados aún. 
            <a href="{{ route('bosses.create') }}">¡Crea tu primer jefe!</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Ubicación</th>
                        <th>Dificultad</th>
                        <th>Puntos de Vida</th>
                        <th>Recompensa (Almas)</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bosses as $boss)
                        <tr>
                            <td>
                                <strong>{{ $boss->name }}</strong>
                            </td>
                            <td>{{ $boss->enemy_type }}</td>
                            <td>{{ $boss->location }}</td>
                            <td>
                                <span class="badge bg-{{ $boss->difficulty === 'Easy' ? 'success' : ($boss->difficulty === 'Medium' ? 'warning' : ($boss->difficulty === 'Hard' ? 'danger' : 'dark')) }}">
                                    {{ $boss->difficulty }}
                                </span>
                            </td>
                            <td>{{ $boss->health_points }}</td>
                            <td>{{ number_format($boss->soul_reward, 0, '.', ',') }}</td>
                            <td>
                                <a href="{{ route('bosses.show', $boss->id) }}" class="btn btn-sm btn-info">👁️ Ver</a>
                                <a href="{{ route('bosses.edit', $boss->id) }}" class="btn btn-sm btn-warning">✏️ Editar</a>
                                <form method="POST" action="{{ route('bosses.destroy', $boss->id) }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro?')">🗑️ Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
