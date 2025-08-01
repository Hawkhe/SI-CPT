@extends('layouts.app')

@section('template_title')
    {{ $proyecto->titulo ?? __('Proyecto Detalles') }}
@endsection

@section('content')
<section class="content container-fluid mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-project-diagram me-2"></i> Detalles del Proyecto
                    </h5>
                    <a class="btn btn-sm btn-dark" href="{{ route('proyectos.index') }}">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>

                <div class="card-body bg-light">
                    <ul class="list-group list-group-flush mb-4">
                        <li class="list-group-item"><strong><i class="fas fa-heading me-2"></i>Título:</strong> {{ $proyecto->titulo }}</li>
                        <li class="list-group-item"><strong><i class="fas fa-align-left me-2"></i>Descripción:</strong> {{ $proyecto->descripcion }}</li>
                         <li class="list-group-item"><strong><i class="fas fa-user-graduate me-2"></i>Estudiante:</strong> {{ $proyecto->estudiante->primer_apellido , $proyecto->estudiante->segundo_apellido , $proyecto->estudiante->nombre  }}</li>
                    
                        <li class="list-group-item"><strong><i class="fas fa-building me-2"></i>Carrera:</strong> {{ $proyecto->carrera->nombre ?? 'N/A' }}</li>
                        <li class="list-group-item">
                            <strong><i class="fas fa-chalkboard-teacher me-2"></i>Docente Tutor:</strong>
                            {{ $proyecto->docente_tutor->name }}
                            @php
                                $tutorRol = $proyecto->docente_tutor->getRoleNames()->first();
                            @endphp
                            @if($tutorRol)
                                <span class="badge bg-secondary ms-2">{{ $tutorRol }}</span>
                            @endif
                        </li>
                        <li class="list-group-item"><strong><i class="fas fa-calendar-alt me-2"></i>Fecha de Publicación:</strong>
                            {{ \Carbon\Carbon::parse($proyecto->fecha_de_publicacion)->format('d/m/Y') }}
                        </li>
                        <li class="list-group-item"><strong><i class="fas fa-eye me-2"></i>Vistas:</strong> {{ $proyecto->contador_vistas }}</li>
                    </ul>

                    <!-- PDFs lado a lado -->
                                        
                    <div class="row">
                        <!-- Documento principal -->
                        <div class="col-md-6 mb-4">
                            <h5 class="mb-2">📄 Documento PDF</h5>
                            @if($proyecto->documento)
                                <!-- Enlace al documento -->
                                <div class="mb-2">
                                    <a href="{{ asset('storage/' . $proyecto->documento) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Ver Documento
                                    </a>
                                    <a href="{{ asset('storage/' . $proyecto->documento) }}" download class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-download"></i> Descargar Documento
                                    </a>
                                </div>

                                <!-- Canvas para vista previa -->
                                <canvas data-pdf-url="{{ asset('storage/' . $proyecto->documento) }}" class="w-100 border rounded shadow"></canvas>
                            @else
                                <p class="text-muted">Documento no disponible</p>
                            @endif
                        </div>

                        <!-- Resumen PDF -->
                        <div class="col-md-6 mb-4">
                            <h5 class="mb-2">📝 Resumen PDF</h5>
                            @php
                                $nombreSinExtension = pathinfo($proyecto->documento, PATHINFO_FILENAME);
                                $rutaResumen = 'storage/resumenes/' . $nombreSinExtension . '_resumen.pdf';
                            @endphp
                            @if(file_exists(public_path($rutaResumen)))
                                <!-- Enlace al resumen -->
                                <div class="mb-2">
                                    <a href="{{ asset($rutaResumen) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-eye"></i> Ver Resumen
                                    </a>
                                    <a href="{{ asset($rutaResumen) }}" download class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-download"></i> Descargar Resumen
                                    </a>
                                </div>

                                <!-- Canvas para vista previa -->
                                <canvas data-pdf-url="{{ asset($rutaResumen) }}" class="w-100 border rounded shadow"></canvas>
                            @else
                                <p class="text-muted">Resumen no disponible</p>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
@endsection
