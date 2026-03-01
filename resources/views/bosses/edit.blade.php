@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>✏️ Editar Jefe: {{ $boss->name }}</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('bosses.index') }}" class="btn btn-secondary">← Volver</a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8 offset-md-2">
            <form action="{{ route('bosses.update', $boss->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Nombre del Jefe *</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                           id="name" name="name" value="{{ old('name', $boss->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Descripción *</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" name="description" rows="4" required>{{ old('description', $boss->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="enemy_type" class="form-label">Tipo de Enemigo *</label>
                            <input type="text" class="form-control @error('enemy_type') is-invalid @enderror" 
                                   id="enemy_type" name="enemy_type" value="{{ old('enemy_type', $boss->enemy_type) }}" required>
                            @error('enemy_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="health_points" class="form-label">Puntos de Vida *</label>
                            <input type="number" class="form-control @error('health_points') is-invalid @enderror" 
                                   id="health_points" name="health_points" value="{{ old('health_points', $boss->health_points) }}" min="1" required>
                            @error('health_points')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="difficulty" class="form-label">Dificultad *</label>
                            <select class="form-control @error('difficulty') is-invalid @enderror" 
                                    id="difficulty" name="difficulty" required>
                                <option value="">Selecciona una dificultad</option>
                                <option value="Easy" {{ old('difficulty', $boss->difficulty) === 'Easy' ? 'selected' : '' }}>Fácil</option>
                                <option value="Medium" {{ old('difficulty', $boss->difficulty) === 'Medium' ? 'selected' : '' }}>Medio</option>
                                <option value="Hard" {{ old('difficulty', $boss->difficulty) === 'Hard' ? 'selected' : '' }}>Difícil</option>
                                <option value="Very Hard" {{ old('difficulty', $boss->difficulty) === 'Very Hard' ? 'selected' : '' }}>Muy Difícil</option>
                            </select>
                            @error('difficulty')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="location" class="form-label">Ubicación *</label>
                            <input type="text" class="form-control @error('location') is-invalid @enderror" 
                                   id="location" name="location" value="{{ old('location', $boss->location) }}" required>
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="soul_reward" class="form-label">Recompensa (Almas) *</label>
                            <input type="number" step="0.01" class="form-control @error('soul_reward') is-invalid @enderror" 
                                   id="soul_reward" name="soul_reward" value="{{ old('soul_reward', $boss->soul_reward) }}" min="0" required>
                            @error('soul_reward')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="weakness" class="form-label">Debilidad (Opcional)</label>
                            <input type="text" class="form-control @error('weakness') is-invalid @enderror" 
                                   id="weakness" name="weakness" value="{{ old('weakness', $boss->weakness) }}">
                            @error('weakness')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="image_url" class="form-label">URL de Imagen (Opcional)</label>
                    <input type="url" class="form-control @error('image_url') is-invalid @enderror" 
                           id="image_url" name="image_url" value="{{ old('image_url', $boss->image_url) }}">
                    @error('image_url')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="{{ route('bosses.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-warning">✏️ Actualizar Jefe</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
