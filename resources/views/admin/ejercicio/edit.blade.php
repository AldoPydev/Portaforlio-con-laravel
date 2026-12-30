@extends ("layouts.main")
@section('contenido')
    <div class="form-content">

        <div class="form-header">
            <iconify-icon class="form-icon" icon="solar:pen-linear"></iconify-icon>
            <span class="form-title">Editar Ejercicio</span>
        </div>
        @php
            $removeFlag = (string) old('remove_imagen', '0') === '1';
            $tieneImagen = !$removeFlag && filled($ejercicio->imagen);
            $imagenActual = $tieneImagen ? asset('storage/' . $ejercicio->imagen) : null;
        @endphp

        <form method="POST" action="{{ route('admin.ejercicios.update', $ejercicio) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <input type="hidden" name="remove_imagen" id="removeImagenInput" value="{{ old('remove_imagen', '0') }}">
            <!-- IMAGEN HEADER-->
            <div class="form-seccion-uno">
                <div class="img-upload {{ $tieneImagen ? 'has-preview' : '' }}"
                    data-current-src="{{ $imagenActual ?? '' }}">
                    <label for="foto-upload" class="foto-upload" title="Cambiar foto">
                        <iconify-icon class="icon-upload" icon="solar:cloud-upload-linear"></iconify-icon>
                        <span class="form-title">Subir imagen</span>
                    </label>

                    <span class="form-subtitle">JPEG, JPG, PNG, WEBP no mayor a 2MB</span>

                    <div class="preview-wrapper" id="previewWrapper" @unless ($tieneImagen) hidden @endunless>
                        <img id="imgPreview" src="{{ $imagenActual ?? '' }}" alt="{{ $ejercicio->titulo }}">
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
                                value="{{ old('titulo', $ejercicio->titulo) }}">
                        </div>
                    </div>
                    <div class="form-item">
                        <label for="lenguaje" class="subtitle">Lenguaje</label>

                        <div class="col-md-6">
                            <input id="lenguaje" type="text" class="form-input form-control" name="lenguaje"
                                value="{{ old('lenguaje', $ejercicio->lenguaje) }}">
                        </div>
                    </div>

                    <div class="form-item">
                        <label for="respuesta" class="subtitle">Respuesta</label>

                        <div class="col-md-6">
                            <input id="respuesta" type="text" class="form-input form-control" name="respuesta"
                                value="{{ old('respuesta', $ejercicio->respuesta) }}">
                        </div>
                    </div>
                </div>
            </div>
            <input type="hidden" name="remove_imagen" id="removeImagenInput" value="{{ old('remove_imagen', 0) }}">

            <div class="upload-actions">
                <button type="button" id="clearPreviewBtn" @unless ($tieneImagen) hidden @endunless>
                    Quitar imagen
                </button>
            </div>

            @error('imagen')
                <small class="text-danger">{{ $message }}</small>
            @enderror


            <div class="form-box-2">
                <div class="form-item">
                    <label for="descripcion" class="subtitle">Descripción</label>

                    <textarea class="form-input form-control" name="descripcion" id="descripcion" cols="30" rows="7">{{ old('descripcion', $ejercicio->descripcion) }}</textarea>
                </div>
                <div class="form-item">
                    <label for="pseudocodigo" class="subtitle">Pseudocódigo</label>

                    <textarea class="form-input form-control" name="pseudocodigo" id="pseudocodigo" cols="30" rows="7">{{ old('pseudocodigo', $ejercicio->pseudocodigo) }}</textarea>
                </div>
                <div class="form-item">
                    <label for="solucion" class="subtitle">Solución</label>

                    <textarea class="form-input form-control" name="solucion" id="solucion" cols="30" rows="7">{{ old('solucion', $ejercicio->solucion) }}</textarea>
                </div>
            </div>

            <div class="form-buttons">
                <a class="btn-white" href="{{ route('admin.ejercicios.explorar') }}">
                    Cancelar
                </a>

                <button type="submit" class="btn-primary ">
                    Actualizar
                </button>
            </div>
        </form>
    </div>
@endsection
