@extends('layouts.app')

@section('title', $producto->nombre)

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">{{ $producto->nombre }}</h3>
                    <a href="{{ route('productos.index') }}" class="btn btn-sm btn-secondary">Volver</a>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th class="bg-light" style="width: 120px">ID</th>
                            <td>{{ $producto->id }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Nombre</th>
                            <td>{{ $producto->nombre }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Precio</th>
                            <td>$ {{ number_format($producto->precio, 2) }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Stock</th>
                            <td>
                                <span class="badge bg-{{ $producto->stock > 10 ? 'success' : ($producto->stock > 0 ? 'warning' : 'danger') }}">
                                    {{ $producto->stock }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light">Creado</th>
                            <td>{{ $producto->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Actualizado</th>
                            <td>{{ $producto->updated_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('productos.edit', $producto) }}" class="btn btn-warning">Editar</a>
                        <form action="{{ route('productos.destroy', $producto) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"
                                    onclick="return confirm('¿Eliminar este producto?')">
                                Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
