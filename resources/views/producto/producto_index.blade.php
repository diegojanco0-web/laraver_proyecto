@extends('vistainicio')

@section('contenido')
<div class="container-fluid">

<h1 class="mt-4">PRODUCTOS</h1>

<div class="row g-4">
<div class="col-sm-12">

@if(session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif

</div>
</div>

<div class="row g-4">
<div class="col-sm-12">

<a href="<?php echo asset(''); ?>producto/crearproducto">
<button type="submit" class="btn btn-success">
CREAR PRODUCTO
</button>
</a>

</div>
</div>

<table class="table">

<thead>
<tr>
<th>#</th>
<th>Nombre</th>
<th>Precio</th>
<th>Stock</th>
</tr>
</thead>

<tbody>

@foreach ($productos as $producto)
<tr>
<td>{{ $producto->id }}</td>
<td>{{ $producto->nombre }}</td>
<td>{{ $producto->precio }}</td>
<td>{{ $producto->stock }}</td>
</tr>
@endforeach

</tbody>

</table>

</div>
@endsection