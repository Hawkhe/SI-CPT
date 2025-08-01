@extends('layouts.app')

@section('template_title')
    {{ $estudiante->name ?? __('Show') . " " . __('Estudiante') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Estudiante</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('estudiantes.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                        <div class="form-group mb-2 mb20">
                            <strong>Primer Apellido:</strong>
                            {{ $estudiante->primer_apellido }}
                        </div>
                        <div class="form-group mb-2 mb20">
                            <strong>Segundo Apellido:</strong>
                            {{ $estudiante->segundo_apellido }}
                        </div>
                        <div class="form-group mb-2 mb20">
                            <strong>Nombre:</strong>
                            {{ $estudiante->nombre }}
                        </div>
                        <div class="form-group mb-2 mb20">
                            <strong>Anio Egreso:</strong>
                            {{ $estudiante->anio_egreso }}
                        </div>
                        <div class="form-group mb-2 mb20">
                            <strong>Carrera Id:</strong>
                            {{ $estudiante->carrera_id }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
