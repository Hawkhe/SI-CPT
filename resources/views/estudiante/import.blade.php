@extends('layouts.app')

@section('content')
<div class="container">
    @if (session('error'))
        <div class="alert alert-danger">
            <h5>{{ session('error') }}</h5>
            @if (session('details'))
                <div class="mt-3">
                    <h6>Detalles de filas omitidas:</h6>
                    <ul>
                        @foreach (session('details') as $detail)
                            <li>
                                <strong>Razón:</strong> {{ $detail['reason'] }}
                                <pre class="bg-light p-2">{{ json_encode($detail['row'], JSON_PRETTY_PRINT) }}</pre>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Importar Estudiantes mediante Excel</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('estudiantes.import') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Archivo Excel:</label>
                    <input type="file" class="form-control" name="archivo" required accept=".xlsx,.xls,.csv">
                    <div class="form-text">
                   
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Carrera:</label>
                    <select class="form-select" name="carrera_id" required>
                        <option value="">Seleccione una carrera</option>
                        @foreach($carreras as $carrera)
                            <option value="{{ $carrera->id }}">{{ $carrera->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('estudiantes.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-file-import me-1"></i> Importar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection