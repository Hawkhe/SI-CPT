@extends('layouts.app')

@section('template_title')
    Carreras
@endsection

@section('content')
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-sm-12">
                <div class="card shadow-lg border-0">
                    <div class="card-header d-flex justify-content-between align-items-center ">
                        <h4 class="mb-0">{{ __('Carreras') }}</h4>
                        <a href="{{ route('carreras.create') }}" class="btn btn-light btn-sm bg-success">
                            <i class="fas fa-plus me-2"></i>{{ __('Nueva Carrera') }}
                        </a>
                    </div>

                    @if ($message = Session::get('success'))
                        <div class="alert alert-success m-4">
                            <p>{{ $message }}</p>
                        </div>
                    @endif

                    <div class="card-body bg-white">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="">
                                    <tr>
                                        <th>{{ __('No') }}</th>
                                        <th>{{ __('Imagen') }}</th>
                                        <th>{{ __('Nombre') }}</th>
                                        <th>{{ __('Acciones') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($carreras as $carrera)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                @php
                                                    $imageMap = [
                                                        'Técnico Superior en Sistemas Informáticos' => 'itsa_sistemas_informaticos.png',
                                                        'Técnico Superior en Secretariado Ejecutivo' => 'itsa_secretariado.png',
                                                        'Técnico Superior en Administración de Empresas' => 'itsa_administracion.png',
                                                        'Técnico Superior en Contaduría General' => 'itsa_contabilidad.png',
                                                        'Técnico Superior en Topografía y Geodesia' => 'itsa_topografia.png',
                                                        'Técnico Superior en Mecánica Automotriz' => 'itsa_mecanica.png',
                                                        'Técnico Superior en Gastronomía' => 'itsa_gastronomia.png',
                                                        'Técnico Superior en Construcción Civil' => 'itsa_construccion_civil.png',
                                                        'Técnico Superior en Informatica Industrial' => 'itsa_informatica_industrial.png'
                                                    ];

                                                    $imageName = $imageMap[$carrera->nombre] ?? null;
                                                    $imagePath = $imageName ? asset('images/'.$imageName) : null;
                                                @endphp
                                                
                                                @if($carrera->imagen && file_exists(public_path('storage/' . $carrera->imagen)))
                                                    {{-- Si tiene una imagen subida --}}
                                                    <img src="{{ asset('storage/' . $carrera->imagen) }}" 
                                                         alt="Imagen de {{ $carrera->nombre }}" 
                                                         class="rounded img-thumbnail" 
                                                         width="80">
                                                @elseif($imageName)
                                                    {{-- Si no tiene imagen subida pero está en el imageMap --}}
                                                    <img src="{{ $imagePath }}" 
                                                         alt="Imagen de {{ $carrera->nombre }}" 
                                                         class="rounded img-thumbnail" 
                                                         width="80">
                                                @else
                                                    {{-- Si no hay imagen en la BD ni en el imageMap --}}
                                                    <div class="rounded img-thumbnail d-inline-flex justify-content-center align-items-center bg-light" 
                                                         style="width: 80px; height: 80px;">
                                                        <span class="text-muted">{{ __('Sin imagen') }}</span>
                                                    </div>
                                                @endif
                                            </td>
                                            <td>{{ $carrera->nombre }}</td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a class="btn btn-sm btn-info text-white" href="{{ route('carreras.show', $carrera->id) }}">
                                                        <i class="fas fa-eye mr-2"></i> {{ __('Ver') }}
                                                    </a>
                                                    <a class="btn btn-sm btn-warning" href="{{ route('carreras.edit', $carrera->id) }}">
                                                        <i class="fas fa-edit mr-2"></i> {{ __('Editar') }}
                                                    </a>
                                                    @if($carrera->estado == 1)
                                                        <form action="{{ route('carreras.desactivar', $carrera->id) }}" method="POST" style="display:inline;">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('{{ __('¿Seguro que deseas desactivar esta carrera?') }}')">
                                                                <i class="fas fa-toggle-off mr-2"></i> {{ __('Desactivar') }}
                                                            </button>
                                                        </form>
                                                    @else
                                                        <form action="{{ route('carreras.activar', $carrera->id) }}" method="POST" style="display:inline;">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('{{ __('¿Seguro que deseas activar esta carrera?') }}')">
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
                </div>
            </div>
        </div>
    </div>
@endsection
