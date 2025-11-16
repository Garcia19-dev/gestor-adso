@extends('layouts.app')
@section('title', 'Aprendices')

@section('content')
<h1>Aprendices</h1>
<p><a href="{{route('aprendices.create')}}">+ Crear aprendiz</a></p>

@if(isset($aprendices) && $aprendices->count())
<table>
    <thead>
        <tr><th>Nombre</th><th>Documento</th><th>Correo</th><th>Ficha</th><th>Acciones</th></tr>
        <tbody>
            @foreach($aprendices as $a)

            <tr>
                <td>{{$a->nombre}}</td>
                <td>{{$a->documento}}</td>
                <td>{{$a->correo}}</td>
                <td>{{$a->ficha_id}}</td>
                <td>
                    <a href="{{route('aprendices.edit',$a->id)}}">Editar</a>
                    <form action="{{ route('aprendices.destroy', $a->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Deseas eliminarlo?')">
                         @csrf
                         @method('DELETE')
                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </thead>
</table>

{{$aprendices->links()}}

@else
<p>Sin registros</p>
@endif
@endsection