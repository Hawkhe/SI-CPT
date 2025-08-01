@extends('layouts.app')

@section('template_title')
    Docentes por Carrera
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="h5 mb-0">Listado de Docentes por Carrera</span>
                    <a href="{{ route('docente-carreras.create') }}" class="btn btn-primary btn-sm">
                        <i class="fa fa-plus"></i> Nuevo Registro
                    </a>
                </div>

                @if ($message = Session::get('success'))
                    <div class="alert alert-success m-4">
                        <p>{{ $message }}</p>
                    </div>
                @endif

                <div class="card-body bg-white">
                    <!-- Filtro de Carrera -->
                    <form method="GET" action="{{ route('docente-carreras.index') }}" class="mb-3">
                        <div class="d-flex justify-content-between">
                            <div class="form-group">
                                <label for="carrera_id" class="form-label">Filtrar por Carrera</label>
                                <select name="carrera_id" id="carrera_id" class="form-control">
                                    <option value="">Seleccionar carrera</option>
                                    @foreach ($carreras as $carrera)
                                        <option value="{{ $carrera->id }}" {{ request('carrera_id') == $carrera->id ? 'selected' : '' }}>
                                            {{ $carrera->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary" style="margin-top: 32px;">Filtrar</button>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>Nombre del Docente</th>
                                    <th>Carrera</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($docenteCarreras as $docenteCarrera)
                                    <tr>
                                        <td>{{ $docenteCarrera->user->name ?? 'Sin asignar' }}</td>
                                        <td>{{ $docenteCarrera->carrera->nombre ?? 'Sin asignar' }}</td>
                                        <td>
                                            <form action="{{ route('docente-carreras.destroy', $docenteCarrera->id) }}" method="POST">
                                                <a class="btn btn-sm btn-primary" href="{{ route('docente-carreras.show', $docenteCarrera->id) }}"><i class="fa fa-eye"></i> Ver</a>
                                                <a class="btn btn-sm btn-success" href="{{ route('docente-carreras.edit', $docenteCarrera->id) }}"><i class="fa fa-edit"></i> Editar</a>
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i> Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {!! $docenteCarreras->links() !!}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
