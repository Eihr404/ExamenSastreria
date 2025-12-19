@extends('layouts.app')
@section('titulo', 'Editar Prenda')

@section('contenido')
    <h1>Editar Prenda</h1>

    <form action="{{ route('sastreria.update', $sastreria) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Cédula *</label>
            <input type="text" name="cedula" class="form-control"
                   value="{{ $sastreria->cedula }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tipo *</label>
            <select name="tipo" class="form-select" required>
                <option value="Camisa" {{ $sastreria->tipo == 'Camisa' ? 'selected' : '' }}>Camisa</option>
                <option value="Pantalon" {{ $sastreria->tipo == 'Pantalon' ? 'selected' : '' }}>Pantalon</option>
                <option value="Leva" {{ $sastreria->tipo == 'Leva' ? 'selected' : '' }}>Leva</option>
                <option value="Chaqueta" {{ $sastreria->tipo == 'Chaqueta' ? 'selected' : '' }}>Chaqueta</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Arreglo *</label>
            <select name="arreglo" class="form-select" required>
                <option value="Reparar" {{ $sastreria->arreglo == 'Reparar' ? 'selected' : '' }}>Reparar</option>
                <option value="Ajustar" {{ $sastreria->arreglo == 'Ajustar' ? 'selected' : '' }}>Ajustar</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control"
                   value="{{ $sastreria->telefono }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Estado *</label>
            <select name="estado" class="form-select" required>
                <option value="recibido" {{ $sastreria->estado == 'recibido' ? 'selected' : '' }}>Recibido</option>
                <option value="proceso" {{ $sastreria->estado == 'proceso' ? 'selected' : '' }}>En proceso</option>
                <option value="terminado" {{ $sastreria->estado == 'terminado' ? 'selected' : '' }}>Entregado</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Observaciones</label>
            <textarea name="observaciones" class="form-control" rows="3">{{ $sastreria->observaciones }}</textarea>
        </div>

        <a href="{{ route('sastreria.index') }}" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary">Actualizar</button>
    </form>
@endsection
