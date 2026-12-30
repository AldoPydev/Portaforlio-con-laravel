@extends ("layouts.main")
@section('contenido')
    <div class="form-content">

        <div class="form-header">
            <iconify-icon class="form-icon" icon="solar:book-bookmark-linear"></iconify-icon>
            <span class="form-title">Nuevo Ejercicio</span>
        </div>
        <form method="POST" action="{{ route('admin.ejercicios.store') }}" enctype="multipart/form-data">
            @csrf

            <!-- IMAGEN HEADER-->
            <div class="form-seccion-uno">
                <div class="img-upload">
                    <label for="foto-upload" class="foto-upload" title="Cambiar foto">
                        <iconify-icon class="icon-upload" icon="solar:cloud-upload-linear"></iconify-icon>
                        <span class="form-title">Subir imagen</span>
                    </label>

                    <span class="form-subtitle">JPEG, JPG, PNG, WEBP no mayor a 2MB</span>

                    <div class="preview-wrapper" id="previewWrapper" hidden>
                        <img id="imgPreview" alt="Vista previa de la imagen seleccionada">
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
                                value="{{ old('titulo') }}" required>
                        </div>
                    </div>
                    <div class="form-item">
                        <label for="lenguaje" class="subtitle">Lenguaje</label>

                        <div class="col-md-6">
                            <input id="lenguaje" type="text" class="form-input form-control" name="lenguaje"
                                value="{{ old('lenguaje') }}">
                        </div>
                    </div>

                    <div class="form-item">
                        <label for="respuesta" class="subtitle">Respuesta</label>

                        <div class="col-md-6">
                            <input id="respuesta" type="text" class="form-input form-control" name="respuesta"
                                value="{{ old('respuesta') }}">
                        </div>
                    </div>
                </div>
            </div>
            <div class="upload-actions">
                <button type="button" id="clearPreviewBtn" hidden>Quitar imagen</button>
            </div>
            <div class="form-box-2">
                <div class="form-item">
                    <label for="descripcion" class="subtitle">Descripción</label>

                    <textarea class="form-input form-control" name="descripcion" id="descripcion" cols="30" rows="7"
                        value="{{ old('descripcion') }}" required></textarea>
                </div>
                <div class="form-item">
                    <label for="pseudocodigo" class="subtitle">Pseudocódigo</label>

                    <textarea class="form-input form-control" name="pseudocodigo" id="pseudocodigo" cols="30" rows="7"
                        value="{{ old('pseudocodigo') }}" required></textarea>
                </div>
                <div class="form-item">
                    <label for="solucion" class="subtitle">Solución</label>

                    <textarea class="form-input form-control" name="solucion" id="solucion" cols="30" rows="7"
                        value="{{ old('solucion') }}" required></textarea>
                </div>
            </div>

            <div class="form-buttons">
                <a class="btn-white" href="{{ route('admin.ejercicios.explorar') }}">
                    Cancelar
                </a>

                <button type="submit" class="btn-primary ">
                    Crear
                </button>
            </div>
        </form>
    </div>
@endsection
