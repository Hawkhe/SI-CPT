@extends('layouts.app')

@section('template_title')
    Proyectos
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">

            <div class="card">

                <!-- ENCABEZADO (SOLO TITULO) -->
                <div class="card-header">
                    <h4 class="font-weight-bold mb-0">
                        {{ __('Proyectos') }}
                        @if(request()->carrera)
                            - {{ $carreras->firstWhere('id', request()->carrera)?->nombre }}
                        @endif
                        @if(request()->tipo)
                            - {{ $tiposProyecto->firstWhere('id', request()->tipo)?->nombre }}
                        @endif
                    </h4>
                </div>

                <!-- FILTROS Y CREAR NUEVO -->
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">

                        <!-- Formulario Filtros -->
                        <form method="GET" action="{{ route('proyectos.index') }}" class="d-flex flex-wrap gap-2 align-items-center mb-0">
                            <select name="year" class="form-control" style="width: auto;">
                                <option value="">Año</option>
                                @foreach(range(date('Y'), 2000) as $año)
                                    <option value="{{ $año }}" {{ request()->year == $año ? 'selected' : '' }}>
                                        {{ $año }}
                                    </option>
                                @endforeach
                            </select>

                           <select name="tipo" class="form-control" style="width: auto;">
                                <option value="">Tipo de Proyecto</option>
                                @foreach($tipos_proyecto as $tipo)
                                    <option value="{{ $tipo->id }}" {{ request()->tipo == $tipo->id ? 'selected' : '' }}>
                                        {{ $tipo->nombre }}
                                    </option>
                                @endforeach
                            </select>

                            <!-- Mantener carrera si venía de app.blade.php -->
                            @if(request()->carrera)
                                <input type="hidden" name="carrera" value="{{ request()->carrera }}">
                            @endif

                            <button type="submit" class="btn btn-primary">
                                Filtrar
                            </button>
                        </form>

                        <!-- Botón Crear -->
                        <a href="{{ route('proyectos.create') }}" class="btn btn-success">
                            Crear Nuevo
                        </a>

                    </div>

                    <!-- Mensaje de éxito -->
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success">
                            <p>{{ $message }}</p>
                        </div>
                    @endif

                    <!-- TABLA PROYECTOS -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="thead">
                                <tr>
                                    <th>Carrera</th>
                                    <th>Título</th>
                                    <th>Estudiante</th>
                                    <th>Docente Tutor</th>
                                    <th>Tipo de Proyecto</th>
                                    <th>Descripción</th>
                                    <th>Documento</th>
                                    <th>Resumen</th>
                                    <th>Fecha Publicación</th>
                                    <th>Vistas</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($proyectos as $proyecto)
                                    <tr>
                                        <td>{{ $proyecto->carrera->nombre ?? 'N/A' }}</td>
                                        <td>{{ $proyecto->titulo }}</td>
                                        <td>
                                            @if($proyecto->estudiante)
                                                {{ $proyecto->estudiante->primer_apellido }}
                                                {{ $proyecto->estudiante->segundo_apellido }}
                                                {{ $proyecto->estudiante->nombre }}
                                            @else
                                                <em>Estudiante no disponible</em>
                                            @endif
                                        </td>
                                        <td>{{ $proyecto->docente_tutor->name ?? 'No asignado' }}</td>
                                        <td>{{ $proyecto->tipoProyecto->nombre ?? 'No especificado' }}</td>
                                        <td>{{ Str::limit($proyecto->descripcion, 50) }}</td>

                                        <td>
                                            @if($proyecto->documento)
                                                <a href="{{ asset('storage/' . $proyecto->documento) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-file-pdf"></i> Ver Documento
                                                </a>
                                            @else
                                                <span class="text-muted">No disponible</span>
                                            @endif
                                        </td>

                                        <td>
                                            @php
                                                $nombreSinExtension = pathinfo($proyecto->documento, PATHINFO_FILENAME);
                                                $rutaResumen = 'storage/resumenes/' . $nombreSinExtension . '_resumen.pdf';
                                            @endphp

                                            <a href="{{ asset($rutaResumen) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                                <i class="fas fa-file-pdf"></i> Ver Resumen
                                            </a>
                                        </td>

                                        <td>{{ $proyecto->fecha_de_publicacion ? \Carbon\Carbon::parse($proyecto->fecha_de_publicacion)->format('d/m/Y') : 'N/A' }}</td>
                                        <td>{{ $proyecto->contador_vistas }}</td>

                                        <td>
                                            <div class="d-flex flex-column gap-2">
                                                <a class="btn btn-primary" href="{{ route('proyectos.show', $proyecto->id) }}">
                                                    <i class="fa fa-eye mr-2"></i> Detalles
                                                </a>
                                                <a class="btn btn-success" href="{{ route('proyectos.edit', $proyecto->id) }}">
                                                    <i class="fa fa-edit mr-2"></i> Modificar
                                                </a>
                                                <form action="{{ route('proyectos.destroy', $proyecto->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger w-100" onclick="return confirm('¿Confirmas que deseas eliminar este proyecto?')">
                                                        <i class="fa fa-trash mr-2"></i> Eliminar
                                                    </button>
                                                </form>
                                            </div>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                  
                    </div>

                </div>

            </div>

        </div>
    </div>
</div>
@endsection
