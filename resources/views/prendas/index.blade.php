@extends('layouts.app')
@section('titulo', 'Prendas')
@section('contenido')
    <div class="d-flex justify-content-between mb-3">
        <h1>Prendas</h1>
        <a href="{{ route('sastreria.create') }}" class="btn
btn-primary">Nuevo</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
            <tr>
                <th>Cedula</th>
                <th>Cliente</th>
                <th>Tipo</th>
                <th>Arreglo</th>
                <th>Telefono</th>
                <th>Estado</th>
                <th>Observaciones</th>
                <th>Fecha de Ingreso</th>
                <th>Fecha De Entrega</th>
            </tr>
            </thead>
            <tbody>
            @foreach($sastrerias as $prenda)
                <tr>
                    <td>{{ $prenda->cedula }}</td>
                    <td>{{ $prenda->cliente }}</td>
                    <td>{{ $prenda->tipo}}</td>
                    <td>{{ $prenda->arreglo}}</td>
                    <td>{{ $prenda->telefono}}</td>
                    <td>{{ $prenda->estado}}</td>
                    <td>{{ $prenda->observaciones}}</td>
                    <td>{{ $prenda->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $prenda->fechaEntrega ? $prenda->fechaEntrega->format('d/m/Y'):'-'}}</td>
                    <td>
                        <a href="{{ route('sastreria.edit', $prenda) }}"
                           class="btn btn-sm btn-warning">Editar</a>
                        <form action="{{ route('sastreria.destroy', $prenda)
}}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('¿Registrar salida?')">Salida</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection

