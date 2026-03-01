@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>🎮 {{ $boss->name }}</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('bosses.index') }}" class="btn btn-secondary">← Volver a listado</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-body">
                    @if ($boss->image_url)
                        <img src="{{ $boss->image_url }}" alt="{{ $boss->name }}" class="img-fluid mb-3 rounded" style="max-height: 400px;">
                    @else
                        <div class="alert alert-secondary">No hay imagen disponible</div>
                    @endif

                    <h3>Descripción</h3>
                    <p>{{ $boss->description }}</p>

                    <h3>Información General</h3>
                    <table class="table table-bordered">
                        <tr>
                            <td><strong>Nombre:</strong></td>
                            <td>{{ $boss->name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Tipo de Enemigo:</strong></td>
                            <td>{{ $boss->enemy_type }}</td>
                        </tr>
                        <tr>
                            <td><strong>Ubicación:</strong></td>
                            <td>{{ $boss->location }}</td>
                        </tr>
                        <tr>
                            <td><strong>Puntos de Vida:</strong></td>
                            <td>{{ $boss->health_points }} ❤️</td>
                        </tr>
                        <tr>
                            <td><strong>Dificultad:</strong></td>
                            <td>
                                <span class="badge bg-{{ $boss->difficulty === 'Easy' ? 'success' : ($boss->difficulty === 'Medium' ? 'warning' : ($boss->difficulty === 'Hard' ? 'danger' : 'dark')) }}">
                                    {{ $boss->difficulty }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Recompensa (Almas):</strong></td>
                            <td>{{ number_format($boss->soul_reward, 0, '.', ',') }} 💰</td>
                        </tr>
                        @if ($boss->weakness)
                            <tr>
                                <td><strong>Debilidad:</strong></td>
                                <td>{{ $boss->weakness }} ⚔️</td>
                            </tr>
                        @endif
                    </table>

                    <h3>Fechas</h3>
                    <p>
                        <strong>Creado:</strong> {{ $boss->created_at->format('d/m/Y H:i') }}<br>
                        <strong>Actualizado:</strong> {{ $boss->updated_at->format('d/m/Y H:i') }}
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Acciones</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('bosses.edit', $boss->id) }}" class="btn btn-warning btn-sm w-100 mb-2">
                        ✏️ Editar Jefe
                    </a>
                    <form method="POST" action="{{ route('bosses.destroy', $boss->id) }}" class="d-grid">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que deseas eliminar este jefe?')">
                            🗑️ Eliminar Jefe
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
