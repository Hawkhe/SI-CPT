@php
    $user = auth()->user();
    $isDocente = $user->hasRole('docente');
@endphp

<div class="alert alert-info mb-4">
    <h5><strong>¿Cómo funciona este sistema?</strong></h5>
    <p>Este sistema permite gestionar proyectos de estudiantes y generar resúmenes automáticos por IA. Solo se permiten crear proyectos asociados a la carrera del docente y sus estudiantes asignados.</p>
</div>

<!-- Título -->
<div class="form-group mb-3">
    <label for="titulo">Título</label>
    <input type="text" name="titulo" id="titulo" class="form-control @error('titulo') is-invalid @enderror"
        value="{{ old('titulo', $proyecto->titulo ?? '') }}" required>
    @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
    <div id="titulo-error" class="alert alert-warning mt-2" style="display: none;"></div>
</div>

<!-- Descripción -->
<div class="form-group mb-3">
    <label for="descripcion">Descripción</label>
    <textarea name="descripcion" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $proyecto->descripcion ?? '') }}</textarea>
    @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<!-- Documento -->
<div class="form-group mb-3">
    <label for="documento">Documento (PDF)</label>
    <input type="file" name="documento" accept="application/pdf" class="form-control @error('documento') is-invalid @enderror">
    @error('documento') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<!-- Campo Estudiante -->
<div class="form-group mb-3">
    <label for="estudiante_id">Estudiante</label>
    <select name="estudiante_id" class="form-control">
    <option value="">Seleccione un estudiante</option>
    @foreach ($estudiantes as $estudiante)
        <option value="{{ $estudiante->id }}"
            {{ old('estudiante_id', $proyecto->estudiante_id ?? '') == $estudiante->id ? 'selected' : '' }}>
           {{ $estudiante->primer_apellido }} {{ $estudiante->segundo_apellido }} {{ $estudiante->nombre }} 
            ({{ $estudiante->carrera->nombre ?? 'Sin carrera' }}, {{ $estudiante->anio_egreso }})
        </option>
    @endforeach
</select>
</div>

<!-- Carrera -->
    <div class="form-group mb-3">
        <label for="carrera_id">Carrera</label>
        <select name="carrera_id" class="form-control @error('carrera_id') is-invalid @enderror" {{ $isDocente ? 'disabled' : '' }}>
        @foreach ($carreras as $carrera)
            <option value="{{ $carrera->id }}"
                {{ old('carrera_id', $proyecto->carrera_id ?? '') == $carrera->id ? 'selected' : '' }}>
                {{ $carrera->nombre }}
            </option>
        @endforeach
    </select>

    @if ($isDocente)
        <input type="hidden" name="carrera_id" value="{{ old('carrera_id', $proyecto->carrera_id ?? $user->carreras->first()->id) }}">
    @endif

        @error('carrera_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

<!-- Docente Tutor -->
<div class="form-group mb-3">
    <label for="docente_tutor_id">Docente Tutor</label>
    <select name="docente_tutor_id" class="form-control @error('docente_tutor_id') is-invalid @enderror" {{ $isDocente ? 'disabled' : '' }}>
        @if (!$isDocente)
            <option value="">Seleccione un docente tutor</option>
            @foreach ($docentes as $docente)
                <option value="{{ $docente->id }}"
                    {{ old('docente_tutor_id', $proyecto->docente_tutor_id ?? '') == $docente->id ? 'selected' : '' }}>
                    {{ $docente->name }} - 
                    {{ $docente->carreras->pluck('nombre')->join(', ') }}
                </option>
            @endforeach
        @else
            <option value="{{ $user->id }}" selected>
                {{ $user->name }} - 
                {{ $user->carreras->pluck('nombre')->join(', ') }}
            </option>
        @endif
    </select>

    @if ($isDocente)
        <input type="hidden" name="docente_tutor_id" value="{{ $user->id }}">
    @endif

    @error('docente_tutor_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>


<!-- Tipo de Proyecto -->
<div class="form-group mb-3">
    <label for="tipo_proyecto_id">Tipo de Proyecto</label>
    <select name="tipo_proyecto_id" class="form-control @error('tipo_proyecto_id') is-invalid @enderror">
        <option value="">Seleccione un tipo</option>
        @foreach ($tipos_proyecto as $tipo)
            <option value="{{ $tipo->id }}"
                {{ old('tipo_proyecto_id', $proyecto->tipo_proyecto_id ?? '') == $tipo->id ? 'selected' : '' }}>
                {{ $tipo->nombre }}
            </option>
        @endforeach
    </select>
    @error('tipo_proyecto_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

 <!-- Fecha -->
 <div class="form-group mb-2 mb20">
            <label for="fecha" class="form-label">{{ __('Fecha') }}</label>
            <input type="date" name="fecha" class="form-control @error('fecha') is-invalid @enderror" id="fecha" value="{{ old('fecha', now()->format('Y-m-d')) }}" min="{{ now()->format('Y-m-d') }}" readonly>
            {!! $errors->first('fecha', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>


<!-- Botón -->
<div class="form-group mt-4">
    <button type="submit" class="btn btn-primary">Guardar Proyecto</button>
</div>

 
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tituloInput = document.getElementById('titulo');
    const carreraSelect = document.getElementById('carrera_id');
    const tituloError = document.getElementById('titulo-error');
    
    // Verificación cuando se sale del campo o se cambia la carrera
    tituloInput.addEventListener('blur', verificarTitulo);
    if (carreraSelect) {
        carreraSelect.addEventListener('change', verificarTitulo);
    }
    
    async function verificarTitulo() {
        const titulo = tituloInput.value.trim();
        let carreraId;
        
        // Obtener el ID de la carrera según el rol
        @if($isDocente)
            carreraId = document.querySelector('input[name="carrera_id"]').value;
        @else
            carreraId = carreraSelect.value;
        @endif
        
        if (!titulo || !carreraId) return;
        
        try {
            const response = await fetch(`/proyectos/verificar-titulo?titulo=${encodeURIComponent(titulo)}&carrera_id=${carreraId}`);
            const data = await response.json();
            
            if (data.existe) {
                mostrarError('Error: Este título ya existe para esta carrera.');
            } else if (data.similares.length > 0) {
                mostrarError('Advertencia: Títulos similares encontrados: ' + data.similares.join(', '), 'warning');
            } else {
                ocultarError();
            }
        } catch (error) {
            console.error('Error al verificar título:', error);
        }
    }
    
    function mostrarError(mensaje, tipo = 'danger') {
        tituloError.textContent = mensaje;
        tituloError.className = 'alert alert-' + tipo + ' mt-2';
        tituloError.style.display = 'block';
    }
    
    function ocultarError() {
        tituloError.style.display = 'none';
    }
});
</script>
@endpush