@extends('layouts.app')

@section('template_title')
    {{ __('Show') }} Tipos Proyecto
@endsection

@section('content')
    <section class="content container-fluid mt-4">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-cogs me-2"></i> Detalles del Tipo de Proyecto
                        </h5>
        
                    </div>

                    <div class="card-body bg-light">
                        <div class="form-group">
                            <strong><i class="fas fa-tag me-2"></i>{{ __('Nombre') }}:</strong>
                            {{ $tipoProyecto->nombre }}
                        </div>
                        <div class="form-group">
                            <strong><i class="fas fa-info-circle me-2"></i>{{ __('Descripción') }}:</strong>
                            {{ $tipoProyecto->descripcion }}
                        </div>
                        <div class="form-group">
                            <strong><i class="fas fa-list me-2"></i>{{ __('Requisitos') }}:</strong>
                            {{ $tipoProyecto->requisitos ?? 'No disponible' }}
                        </div>
                        <div class="form-group">
                            <strong><i class="fas fa-file-alt me-2"></i>{{ __('Estructura Documento') }}:</strong>
                            {{ $tipoProyecto->estructura_documento ?? 'No disponible' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
