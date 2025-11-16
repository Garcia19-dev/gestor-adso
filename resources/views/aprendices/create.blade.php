@extends('layouts.app')
@section('title','Crear aprendiz')

@section('content')
<h1>Crear aprendiz</h1>
<form action="{{route('aprendices.store')}}" method="POST">
    @csrf

    <p>
        <label>Nombre</label><br>
        <input name="nombre" value="{{ old('nombre') }}">
        @error('nombre')
            <span class="danger">{{ $message }}</span>
        @enderror
    </p>

    <p>
        <label>Documento</label><br>
        <input name="documento" value="{{ old('documento') }}">
        @error('documento')
            <span class="danger">{{ $message }}</span>
        @enderror
    </p>

    <p>
        <label>Correo</label><br>
        <input type="email" name="correo" value="{{ old('correo') }}">
        @error('correo')
            <span class="danger">{{ $message }}</span>
        @enderror
    </p>

    <p>
        <label>Ficha</label><br>
        <input name="ficha_id" value="{{ old('ficha_id') }}">
    </p>

    <button type="submit">Guardar</button>
    <a href="{{ route('aprendices.index') }}">Cancelar</a>
</form>
@endsection