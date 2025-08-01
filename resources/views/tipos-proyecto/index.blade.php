@extends('layouts.app')

@section('template_title')
    Tipos de Proyecto
@endsection

@section('content')
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-sm-12">
                <div class="card shadow-lg border-0">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">{{ __('Tipos de Proyecto') }}</h4>
                        <a href="{{ route('tipos-proyecto.create') }}" class="btn btn-light btn-sm bg-success">
                            <i class="fas fa-plus me-2"></i>{{ __('Crear Nuevo Tipo de Proyecto') }}
                        </a>
                    </div>

                    @if ($tiposProyectos->isEmpty())
                        <div class="alert alert-warning m-4">
                            {{ __('No hay tipos de proyecto registrados.') }}
                        </div>
                    @else
                        <div class="card-body bg-white">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="thead">
                                        <tr>
                                            <th>{{ __('#') }}</th>
                                            <th>{{ __('Nombre') }}</th>
                                            <th>{{ __('Descripción') }}</th>
                                            <th>{{ __('Requisitos') }}</th>
                                            <th>{{ __('Estructura Documento') }}</th>
                                            <th>{{ __('Acciones') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($tiposProyectos as $tipo)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $tipo->nombre }}</td>
                                                <td>{{ Str::limit($tipo->descripcion, 50) }}</td>
                                                <td>{{ Str::limit($tipo->requisitos, 50) }}</td>
                                                <td>{{ Str::limit($tipo->estructura_documento, 50) }}</td>
                                                <td>
                                                    <div class="d-flex gap-2">
                                                        <a class="btn btn-sm btn-info text-white" href="{{ route('tipos-proyecto.show', $tipo->id) }}">
                                                            <i class="fas fa-eye mr-2"></i> {{ __('Ver') }}
                                                        </a>
                                                        <a class="btn btn-sm btn-warning" href="{{ route('tipos-proyecto.edit', $tipo->id) }}">
                                                            <i class="fas fa-edit mr-2"></i> {{ __('Editar') }}
                                                        </a>
                                                        @if($tipo->estado_tipo_proyecto == 1)
                                                            <form action="{{ route('tipos-proyecto.desactivar', $tipo->id) }}" method="POST" style="display:inline;">
                                                                @csrf
                                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('{{ __('¿Seguro que deseas desactivar este tipo de proyecto?') }}')">
                                                                    <i class="fas fa-toggle-off mr-2"></i> {{ __('Desactivar') }}
                                                                </button>
                                                            </form>
                                                        @else
                                                            <form action="{{ route('tipos-proyecto.activar', $tipo->id) }}" method="POST" style="display:inline;">
                                                                @csrf
                                                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('{{ __('¿Seguro que deseas activar este tipo de proyecto?') }}')">
                                                                    <i class="fas fa-toggle-on mr-2"></i> {{ __('Activar') }}
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
