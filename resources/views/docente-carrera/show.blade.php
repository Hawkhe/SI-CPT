@extends('layouts.app')

@section('template_title')
    {{ $docenteCarrera->user->name ?? __('Mostrar') . " " . __('Docente Carrera') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Mostrar') }} Docente Carrera</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('docente-carreras.index') }}"> {{ __('Volver') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                        <div class="form-group mb-2 mb20">
                            <strong>{{ __('Docente') }}:</strong>
                            {{ $docenteCarrera->user->name ?? __('Sin asignar') }} <!-- Muestra el nombre del docente -->
                        </div>
                        <div class="form-group mb-2 mb20">
                            <strong>{{ __('Carrera') }}:</strong>
                            {{ $docenteCarrera->carrera->nombre ?? __('Sin asignar') }} <!-- Muestra el nombre de la carrera -->
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
