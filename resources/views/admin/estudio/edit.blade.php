@extends ("layouts.main")
@section('contenido')
    <div class="form-content">

        <div class="form-header">
            <iconify-icon class="form-icon" icon="solar:pen-linear"></iconify-icon>
            <span class="form-title">Editar Conocimiento</span>
        </div>

        @php
            $tieneImagen = filled($estudio->imagen);
            $imagenActual = $tieneImagen ? asset('storage/' . $estudio->imagen) : null;
        @endphp

        <form method="POST" action="{{ route('admin.estudios.update', $estudio) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- IMAGEN HEADER-->
            <div class="form-seccion-uno">
                <div class="img-upload {{ $tieneImagen ? 'has-preview' : '' }}" data-current-src="{{ $imagenActual ?? '' }}">

                    <label for="foto-upload" class="foto-upload" title="Cambiar foto">
                        <iconify-icon class="icon-upload" icon="solar:cloud-upload-linear"></iconify-icon>
                        <span class="form-title">Subir imagen</span>
                    </label>

                    <span class="form-subtitle">JPEG, JPG, PNG, WEBP no mayor a 2MB</span>

                    <div class="preview-wrapper" id="previewWrapper" @unless ($tieneImagen) hidden @endunless>
                        <img id="imgPreview" src="{{ $imagenActual ?? '' }}" alt="{{ $estudio->titulo }}">
                    </div>

                    <input type="file" id="foto-upload" name="imagen" accept="image/jpeg,image/png,image/webp"
                        class="d-none">
                </div>

                <!-- DATOS BASE -->
                <div class="form-box-1">
                    <div class="form-item">
                        <label for="titulo" class="subtitle">Titulo</label>
                        <div class="col-md-6">
                            <input id="titulo" type="text" class="form-input form-control" name="titulo"
                                value="{{ old('titulo', $estudio->titulo) }}">
                        </div>
                    </div>
                    <div class="form-item">
                        <label for="plataforma" class="subtitle">Plataformas</label>
                        <div class="col-md-6">
                            <input id="plataforma" type="text" class="form-input form-control" name="plataforma"
                                value="{{ old('plataforma', $estudio->plataforma) }}">
                        </div>
                    </div>
                    <div class="form-item">
                        <label for="proyectos" class="subtitle">Proyectos</label>
                        <div class="col-md-6">
                            <input id="proyectos" type="text" class="form-input form-control" name="proyectos"
                                value="{{ old('proyectos', $estudio->proyectos) }}">
                        </div>
                    </div>
                    <div class="form-item">
                        <label for="repositorio" class="subtitle">Link repositorio</label>
                        <div class="col-md-6">
                            <input id="repositorio" type="text" class="form-input form-control" name="repositorio"
                                value="{{ old('repositorio', $estudio->repositorio) }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="upload-actions">
                <button type="button" id="clearPreviewBtn" @unless ($tieneImagen) hidden @endunless>
                    Quitar imagen
                </button>
            </div>

            <input type="hidden" name="remove_imagen" id="removeImagenInput" value="0">

            <div class="form-box-2">
                <div class="form-item">
                    <label for="fecha" class="subtitle">Fecha del curso</label>
                    <div class="col-md-6">
                        <input id="fecha" type="date" class="form-date form-control" name="fecha"
                            value="{{ old('fecha', optional($estudio->fecha)->format('Y-m-d')) }}">
                    </div>
                </div>
                <div class="form-item">
                    <label for="descripcion" class="subtitle">Descripción</label>
                    <textarea class="form-tarea form-control" name="descripcion" id="descripcion" cols="30" rows="10">{{ old('descripcion', $estudio->descripcion) }}</textarea>
                </div>
            </div>

            <div class="form-buttons">
                <a class="btn-white" href="{{ route('admin.estudios.explorar') }}">
                    Cancelar
                </a>
                <button type="submit" class="btn-primary">
                    Actualizar
                </button>
            </div>
        </form>
    </div>
@endsection
