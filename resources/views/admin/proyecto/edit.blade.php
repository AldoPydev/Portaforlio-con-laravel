@extends ("layouts.main")
@section('contenido')
    <div class="form-content">

        <div class="form-header">
            <iconify-icon class="form-icon" icon="solar:pen-linear"></iconify-icon>
            <span class="form-title">Editar Proyecto</span>
        </div>

        @php
            $tieneImagen = filled($proyecto->imagen);
            $imagenActual = $tieneImagen ? asset('storage/' . $proyecto->imagen) : null;
        @endphp

        <form method="POST" action="{{ route('admin.proyectos.update', $proyecto) }}" enctype="multipart/form-data">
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
                        <img id="imgPreview" src="{{ $imagenActual ?? '' }}" alt="{{ $proyecto->titulo }}">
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
                                value="{{ old('titulo', $proyecto->titulo) }}" required>
                        </div>
                    </div>
                    <div class="form-item">
                        <label for="lenguaje" class="subtitle">Lenguajes</label>

                        <div class="col-md-6">
                            <input id="lenguaje" type="text" class="form-input form-control" name="lenguaje"
                                value="{{ old('lenguaje', $proyecto->lenguaje) }}">
                        </div>
                    </div>

                    <div class="form-item">
                        <label for="repositorio" class="subtitle">Link repositorio</label>

                        <div class="col-md-6">
                            <input id="repositorio" type="text" class="form-input form-control" name="repositorio"
                                value="{{ old('repositorio', $proyecto->repositorio) }}">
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
                    <label for="fecha" class="subtitle">Fecha del proyecto</label>

                    <div class="col-md-6">
                        <input id="fecha" type="date" class="form-date form-control" name="fecha"
                            value="{{ old('fecha', optional($proyecto->fecha)->format('Y-m-d')) }}">
                    </div>
                </div>
                <div class="form-item">
                    <label for="justifica" class="subtitle">Justificación</label>

                    <textarea class="form-input form-control" name="justifica" id="justifica" cols="30" rows="7">{{ old('justifica', $proyecto->justifica) }}</textarea>
                </div>
                <div class="form-item">
                    <label for="descripcion" class="subtitle">Descripción</label>

                    <textarea class="form-input form-control" name="descripcion" id="descripcion" cols="30" rows="7">{{ old('descripcion', $proyecto->descripcion) }}</textarea>
                </div>
                <div class="form-item">
                    <label for="descripcion" class="subtitle">Imágenes actuales de la galería</label>
                    @php
                        $existingGallery = $proyecto->getMedia('gallery');
                        $selectedToDelete = collect(old('delete_media', []))->map(fn($id) => (int) $id);
                    @endphp

                    <section class="show-galeria">

                        @if ($existingGallery->isNotEmpty())
                            @foreach ($existingGallery as $media)
                                <div>
                                    @php
                                        $isMarked = $selectedToDelete->contains($media->id);
                                        $imageUrl = $media->hasGeneratedConversion('thumb')
                                            ? $media->getUrl('thumb')
                                            : $media->getUrl();
                                    @endphp


                                    <img src="{{ $imageUrl }}" alt="{{ $media->name }}" loading="lazy">

                                    <div class="gallery-actions">
                                        <input type="checkbox" name="delete_media[]" value="{{ $media->id }}"
                                            class="gallery-checkbox" @checked($isMarked)>
                                        <span>Eliminar</span>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="field-hint">Este proyecto aún no tiene imágenes en su galería.</p>
                        @endif

                        @error('delete_media')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                        @error('delete_media.*')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </section>

                    <div class="field-group">

                        <label for="gallery" class="field-label">Agregar nuevas imágenes</label>
                        <br>
                        <input type="file" name="gallery[]" id="gallery"
                            class="field-input @error('gallery') is-error @enderror @error('gallery.*') is-error @enderror"
                            accept="image/jpeg,image/png,image/webp" multiple>

                        @error('gallery')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                        @error('gallery.*')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>


                </div>
            </div>

            <div class="form-buttons">
                <a class="btn-white" href="{{ route('admin.proyectos.explorar') }}">
                    Cancelar
                </a>

                <button type="submit" class="btn-primary ">
                    Actualizar
                </button>
            </div>
        </form>
    </div>
@endsection
