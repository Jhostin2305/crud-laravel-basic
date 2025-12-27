@extends('layouts.app')

@section('content')
<h2>Lista de Productos</h2>

<a href="{{ route('productos.create') }}">Nuevo Producto</a>

<ul>
@foreach($productos as $producto)
    <li>
        {{ $producto->nombre }} - S/ {{ $producto->precio }} - Stock: {{ $producto->stock }}

        <a href="{{ route('productos.edit', $producto) }}">Editar</a>

        <form action="{{ route('productos.destroy', $producto) }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button type="submit">Eliminar</button>
        </form>
    </li>
@endforeach
</ul>
@endsection
