<div class="row p-1"> 
    <div class="col-md-12">
        <!-- Select de Docentes -->
        <div class="form-group mb-3">
            <label for="docente_id" class="form-label">Docente</label>
            <select name="docente_id" id="docente_id" class="form-control @error('docente_id') is-invalid @enderror">
                <option value="">Seleccione un docente</option>
                @foreach ($usuarios as $usuario)
                    <option value="{{ $usuario->id }}" {{ old('docente_id', $docenteCarrera?->docente_id) == $usuario->id ? 'selected' : '' }}>
                        {{ $usuario->name }}
                    </option>
                @endforeach
            </select>
            {!! $errors->first('docente_id', '<div class="invalid-feedback">:message</div>') !!}
        </div>

        <!-- Select de Carreras -->
        <div class="form-group mb-3">
            <label for="carrera_id" class="form-label">Carrera</label>
            <select name="carrera_id" id="carrera_id" class="form-control @error('carrera_id') is-invalid @enderror">
                <option value="">Seleccione una carrera</option>
                @foreach ($carreras as $carrera)
                    <option value="{{ $carrera->id }}" {{ old('carrera_id', $docenteCarrera?->carrera_id) == $carrera->id ? 'selected' : '' }}>
                        {{ $carrera->nombre }}
                    </option>
                @endforeach
            </select>
            {!! $errors->first('carrera_id', '<div class="invalid-feedback">:message</div>') !!}
        </div>
    </div>

    <div class="col-md-12 mt-2">
        <button type="submit" class="btn btn-primary">Guardar</button>
    </div>
</div>
