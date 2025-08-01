@php
    $user = auth()->user();
    $roleCarreraMapping = [
        'docenteSistemasInformaticos' => 1,
        'docenteSecretariado'       => 2,
        'docenteAdministracion'     => 3,
        'docenteContaduria'         => 4,
        'docenteTopografia'         => 5,
        'docenteMecanica'           => 6,
        'docenteGastronomia'        => 7,
    ];
    $userRoles = $user->getRoleNames()->toArray();
    $docenteRole = collect($userRoles)->first(fn($r) => array_key_exists($r, $roleCarreraMapping));
    $userIsDocente = !is_null($docenteRole);
    $selectedCarreraId = $userIsDocente ? $roleCarreraMapping[$docenteRole] : old('carrera_id', $estudiante?->carrera_id);
@endphp

<div class="row padding-1 p-1">
    <div class="col-md-12">

        <div class="form-group mb-2 mb20">
            <label for="primer_apellido" class="form-label">{{ __('Primer Apellido') }}</label>
            <input type="text" name="primer_apellido" class="form-control @error('primer_apellido') is-invalid @enderror" value="{{ old('primer_apellido', $estudiante?->primer_apellido) }}" id="primer_apellido">
            {!! $errors->first('primer_apellido', '<div class="invalid-feedback"><strong>:message</strong></div>') !!}
        </div>

        <div class="form-group mb-2 mb20">
            <label for="segundo_apellido" class="form-label">{{ __('Segundo Apellido') }}</label>
            <input type="text" name="segundo_apellido" class="form-control @error('segundo_apellido') is-invalid @enderror" value="{{ old('segundo_apellido', $estudiante?->segundo_apellido) }}" id="segundo_apellido">
            {!! $errors->first('segundo_apellido', '<div class="invalid-feedback"><strong>:message</strong></div>') !!}
        </div>

        <div class="form-group mb-2 mb20">
            <label for="nombre" class="form-label">{{ __('Nombre') }}</label>
            <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $estudiante?->nombre) }}" id="nombre">
            {!! $errors->first('nombre', '<div class="invalid-feedback"><strong>:message</strong></div>') !!}
        </div>

        <div class="form-group mb-2 mb20">
    <label for="anio_egreso" class="form-label">{{ __('Año de Egreso') }}</label>
    <select name="anio_egreso" class="form-control @error('anio_egreso') is-invalid @enderror" id="anio_egreso">
        <option value="">Seleccione un año</option>
        @for ($year = date('Y'); $year >= 1980; $year--)
            <option value="{{ $year }}" {{ old('anio_egreso', $estudiante?->anio_egreso) == $year ? 'selected' : '' }}>
                {{ $year }}
            </option>
        @endfor
    </select>
    {!! $errors->first('anio_egreso', '<div class="invalid-feedback"><strong>:message</strong></div>') !!}
</div>


        <div class="form-group mb-2 mb20">
            <label for="carrera_id" class="form-label">{{ __('Carrera') }}</label>
            @if($userIsDocente)
                <select class="form-control" id="carrera_id" disabled>
                    <option>{{ $carreras->firstWhere('id', $selectedCarreraId)?->nombre ?? 'Carrera no asignada' }}</option>
                </select>
                <input type="hidden" name="carrera_id" value="{{ $selectedCarreraId }}">
            @else
                <select name="carrera_id" class="form-control @error('carrera_id') is-invalid @enderror" id="carrera_id">
                    <option value="">Seleccione una carrera</option>
                    @foreach($carreras as $carrera)
                        <option value="{{ $carrera->id }}" {{ $selectedCarreraId == $carrera->id ? 'selected' : '' }}>
                            {{ $carrera->nombre }}
                        </option>
                    @endforeach
                </select>
            @endif
            {!! $errors->first('carrera_id', '<div class="invalid-feedback"><strong>:message</strong></div>') !!}
        </div>

    </div>

    <div class="col-md-12 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Enviar') }}</button>
    </div>
</div>
