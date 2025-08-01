<div class="row padding-1 p-1">
    <div class="col-md-12">

        <div class="form-group mb-2 mb20">
            <label for="nombre" class="form-label">{{ __('Nombre') }}</label>
            <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror"
                value="{{ old('nombre', $tipoProyecto->nombre ?? '') }}" id="nombre" placeholder="Nombre">
            {!! $errors->first('nombre', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

        <div class="form-group mb-2 mb20">
            <label for="descripcion" class="form-label">{{ __('Descripción') }}</label>
            <input type="text" name="descripcion" class="form-control @error('descripcion') is-invalid @enderror"
                value="{{ old('descripcion', $tipoProyecto->descripcion ?? '') }}" id="descripcion" placeholder="Descripción">
            {!! $errors->first('descripcion', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

        <div class="form-group mb-2 mb20">
            <label for="requisitos" class="form-label">{{ __('Requisitos') }}</label>
            <input type="text" name="requisitos" class="form-control @error('requisitos') is-invalid @enderror"
                value="{{ old('requisitos', $tipoProyecto->requisitos ?? '') }}" id="requisitos" placeholder="Requisitos">
            {!! $errors->first('requisitos', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

        <div class="form-group mb-2 mb20">
            <label for="estructura_documento" class="form-label">{{ __('Estructura Documento') }}</label>
            <input type="text" name="estructura_documento" class="form-control @error('estructura_documento') is-invalid @enderror"
                value="{{ old('estructura_documento', $tipoProyecto->estructura_documento ?? '') }}" id="estructura_documento" placeholder="Estructura Documento">
            {!! $errors->first('estructura_documento', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </
