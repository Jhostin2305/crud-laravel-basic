@extends('layouts.app')

@section('content')
<h2>Editar Producto</h2>

<form action="{{ route('productos.update', $producto) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="nombre" value="{{ $producto->nombre }}"><br>
    <input type="number" step="0.01" name="precio" value="{{ $producto->precio }}"><br>
    <input type="number" name="stock" value="{{ $producto->stock }}"><br>

    <button type="submit">Actualizar</button>
</form>

<a href="{{ route('productos.index') }}">Volver</a>
@endsection
