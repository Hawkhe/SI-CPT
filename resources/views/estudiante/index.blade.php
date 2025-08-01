@extends('layouts.app')

@section('template_title')
    Estudiantes
@endsection

@section('content')
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-sm-12">
                <div class="card shadow-lg border-0">
                    <div class="card-header d-flex justify-content-between align-items-center">
    <h4 class="mb-0">{{ __('Estudiantes') }}</h4>
    <div>
        <a href="{{ route('estudiantes.import.form') }}" class="btn btn-info text-white me-2">
            <i class="fas fa-file-import me-2"></i>{{ __('Importar Excel') }}
        </a>
        <a href="{{ route('estudiantes.create') }}" class="btn btn-light bg-success">
            <i class="fas fa-plus me-2"></i>{{ __('Nuevo Estudiante') }}
        </a>
    </div>
</div>
                    </div>

                    @if ($message = Session::get('success'))
                        <div class="alert alert-success m-4">
                            <p>{{ $message }}</p>
                        </div>
                    @endif

                    <div class="card-body bg-white">
                        @php
                            $user = auth()->user();
                        @endphp

                        <!-- Filtro para 'admin' y 'personalAdministracion' -->
                        @if($user->hasRole('admin') || $user->hasRole('personalAdministracion'))
                            <form method="GET" action="{{ route('estudiantes.index') }}" class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <label for="filtro_carrera" class="form-label">Filtrar por Carrera</label>
                                    <select name="filtro_carrera" id="filtro_carrera" class="form-control">
                                        <option value="">Todas</option>
                                        @foreach($carreras as $carrera)
                                            <option value="{{ $carrera->id }}" {{ request('filtro_carrera') == $carrera->id ? 'selected' : '' }}>
                                                {{ $carrera->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label for="filtro_anio" class="form-label">Filtrar por Año de Egreso</label>
                                    <select name="filtro_anio" id="filtro_anio" class="form-control">
                                        <option value="">Todos</option>
                                        @for ($year = date('Y'); $year >= 1980; $year--)
                                            <option value="{{ $year }}" {{ request('filtro_anio') == $year ? 'selected' : '' }}>
                                                {{ $year }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary me-2">Filtrar</button>
                                    <a href="{{ route('estudiantes.index') }}" class="btn btn-secondary">Limpiar</a>
                                </div>
                            </form>
                        @endif

                        <!-- Filtro para 'docentes' -->
                        @if($user->hasRole('docenteSistemasInformaticos') || $user->hasRole('docenteSecretariado') || $user->hasRole('docenteAdministracion') || $user->hasRole('docenteContaduria') || $user->hasRole('docenteTopografia') || $user->hasRole('docenteMecanica') || $user->hasRole('docenteGastronomia'))
                            <form method="GET" action="{{ route('estudiantes.index') }}" class="row g-3 mb-4">
                        
                                <div class="col-md-4">
                                    <label for="filtro_anio" class="form-label">Filtrar por Año de Egreso</label>
                                    <select name="filtro_anio" id="filtro_anio" class="form-control">
                                        <option value="">Todos</option>
                                        @for ($year = date('Y'); $year >= 1980; $year--)
                                            <option value="{{ $year }}" {{ request('filtro_anio') == $year ? 'selected' : '' }}>
                                                {{ $year }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary me-2">Filtrar</button>
                                    <a href="{{ route('estudiantes.index') }}" class="btn btn-secondary">Limpiar</a>
                                </div>
                            </form>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Apellido Paterno</th>
                                        <th>Apellido Materno</th>
                                        <th>Nombre</th>
                                        <th>Año Egreso</th>
                                        <th>Carrera</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($estudiantes as $estudiante)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $estudiante->primer_apellido }}</td>
                                            <td>{{ $estudiante->segundo_apellido }}</td>
                                            <td>{{ $estudiante->nombre }}</td>
                                            <td>{{ $estudiante->anio_egreso }}</td>
                                            <td>{{ $estudiante->carrera->nombre ?? 'N/A' }}</td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a class="btn btn-sm btn-info text-white" href="{{ route('estudiantes.show',$estudiante->id) }}">
                                                        <i class="fas fa-eye mr-1"></i> Ver
                                                    </a>
                                                    <a class="btn btn-sm btn-warning" href="{{ route('estudiantes.edit',$estudiante->id) }}">
                                                        <i class="fas fa-edit mr-1"></i> Editar
                                                    </a>
                                                    <form action="{{ route('estudiantes.destroy',$estudiante->id) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este estudiante?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">
                                                            <i class="fas fa-trash mr-1"></i> Eliminar
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            {!! $estudiantes->links() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
