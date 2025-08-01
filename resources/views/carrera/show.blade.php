@extends('layouts.app')

@section('template_title')
    {{ $carrera->name ?? __('Show') . " " . __('Carrera') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Carrera</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('carreras.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        <div class="form-group mb-2 mb20">
                            <strong>Nombre:</strong>
                            {{ $carrera->nombre }}
                        </div>
                        
                        @if($carrera->imagen)
                            <div class="form-group">
                                <strong>Imagen:</strong>
                                <br>
                                <img src="{{ asset('images/' . $carrera->imagen) }}" class="img-thumbnail" width="200" alt="Imagen de {{ $carrera->nombre }}">
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection