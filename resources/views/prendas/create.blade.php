@extends('layouts.app')
@section('titulo', 'Nueva Prenda')
@section('contenido')
    <h1>Registrar Prenda</h1>
    <form action="{{ route('sastreria.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Cedula *</label>
            <input type="text" name="cedula" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Cliente *</label>
            <input type="text" name="cliente" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tipo *</label>
            <select name="tipo" class="form-select" required>
                <option value="">Seleccione...</option>
                <option value="Camisa">Camisa</option>
                <option value="Pantalon">Pantalon</option>
                <option value="Leva">Leva</option>
                <option value="Chaqueta">Chaqueta</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Arreglo *</label>
            <select name="arreglo" class="form-select" required>
                <option value="">Seleccione...</option>
                <option value="Reparar">Reparar</option>
                <option value="Ajustar">Ajustar</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Telefono</label>
            <textarea name="telefono" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Estado *</label>
            <select name="estado" class="form-select" required>
                <option value="">Seleccione...</option>
                <option value="recibido">Recibido</option>
                <option value="proceso">En proceso...</option>
                <option value="terminado">Entregado</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Obesercaciones</label>
            <textarea name="observaciones" class="form-control" rows="3"></textarea>
        </div>
        <a href="{{ route('sastreria.index') }}" class="btn
btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>
@endsection

