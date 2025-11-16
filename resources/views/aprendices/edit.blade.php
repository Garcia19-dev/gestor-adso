@extends('layouts.app')
@section('title','Editar aprendiz')

@section('content')
<h1>Editar aprendiz</h1>
<form action="{{route('aprendices.update', $aprendiz->id)}}" method="POST">
    @csrf @method('PUT')

    <p><label>Nombre</label></p><br>
    <input name="nombre" value="{{old('nombre',$aprendiz->nombre)}}">

    <p><label>Documento</label></p><br>
    <input name="documento" value="{{old('documento',$aprendiz->documento)}}">

    <p><label>Correo</label></p><br>
    <input name="correo" value="{{old('correo',$aprendiz->correo)}}">

    <p><label>Ficha</label></p><br>
    <input name="ficha_id" value="{{old('ficha_id',$aprendiz->ficha_id)}}">

    <button type="submit">Guardar</button>
    <a href="{{route('aprendices.index')}}">Cancelcar</a>
</form>
@endsection