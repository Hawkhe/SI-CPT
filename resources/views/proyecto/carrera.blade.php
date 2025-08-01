@extends('layouts.app')


@section('content')
<div class="container">
        <h2>Proyectos de {{ $carrera->nombre }}</h2>
        
        <ul class="list-group">
            @foreach ($proyectos as $proyecto)
                <li class="list-group-item">
                    <a href="{{ route('proyectos.show', $proyecto->id) }}">{{ $proyecto->titulo }}</a>
                </li>
            @endforeach
        </ul>

        {{ $proyectos->links() }} <!-- Paginación -->
    </div>
@endsection
