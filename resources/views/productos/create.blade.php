@extends('layouts.app')

@section('content')
<h2>Nuevo Producto</h2>

<form action="{{ route('productos.store') }}" method="POST">
    @csrf

    <input type="text" name="nombre" placeholder="Nombre"><br>
    <input type="number" step="0.01" name="precio" placeholder="Precio"><br>
    <input type="number" name="stock" placeholder="Stock"><br>

    <button type="submit">Guardar</button>
</form>

<a href="{{ route('productos.index') }}">Volver</a>
@endsection
