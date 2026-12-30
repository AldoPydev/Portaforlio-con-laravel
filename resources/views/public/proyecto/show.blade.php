@extends ("layouts.main")
@section('contenido')
    <div class="show-container">
        <div class="show-header">

            @if ($proyecto->imagen)
                <img src="{{ asset('storage/' . $proyecto->imagen) }}" alt="{{ $proyecto->titulo }}" class="estudio-card-img"
                    loading="lazy">
            @endif



        </div>
        <a href="{{ route('proyectos.index') }}" class="info-back">
            <iconify-icon class="" icon="solar:arrow-left-outline"></iconify-icon>
            <span class="info-text">Volver a proyectos</span>
        </a>
        <div class="show-body">
            <span class="title">
                {{ $proyecto->titulo }}
            </span>

            <div class="show-info">
                <div class="info-plataforma">
                    <iconify-icon class="" icon="solar:code-bold"></iconify-icon>
                    <span class="info-text">Lenguaje: {{ $proyecto->lenguaje }}</span>
                </div>
                <div class="info-fecha">
                    <iconify-icon class="" icon="solar:calendar-outline"></iconify-icon>
                    <span class="info-text">Fecha : {{ $proyecto->fecha?->format('M Y') ?: 'Sin dato' }}</span>
                </div>
            </div>
            <div class="show-description">
                <div class="info-descripcion">
                    <iconify-icon class="" icon="solar:book-outline"></iconify-icon>
                    <span class="info-text">Justificación</span>
                </div>
                <span class="info-text">
                    {{ $proyecto->justifica }}
                </span>
            </div>
            <div class="show-description">
                <div class="info-descripcion">
                    <iconify-icon class="" icon="solar:book-outline"></iconify-icon>
                    <span class="info-text">Descripción</span>
                </div>
                <span class="info-text">
                    {{ $proyecto->descripcion }}
                </span>
            </div>
            <div class="show-content">

                <div class="info-proyecto">
                    <iconify-icon class="" icon="solar:gallery-bold"></iconify-icon>
                    <span class="info-text">Galería</span>
                </div>
                {{-- Galeria --}}
                <section class="show-galeria">

                    @foreach ($proyecto->getMedia('gallery') as $media)
                        <a href="{{ $media->getUrl('webp') }}" data-fancybox="gallery">
                            <img src="{{ $media->getUrl('webp') }}" alt="Sample image #1" />
                        </a>
                    @endforeach


                </section>

                <a href="{{ $proyecto->repositorio }}" class="btn-primary" target="_blank">
                    Repositorio de proyecto
                    <iconify-icon class="link-icon" icon="solar:round-arrow-right-up-linear"></iconify-icon>
                </a>
            </div>


            @role('Administrador')
                <div class="show-buttons">
                    <a href="{{ route('admin.proyectos.edit', $proyecto) }}" class="btn-primary">
                        <iconify-icon class="" icon="solar:pen-linear"></iconify-icon>
                        Editar
                    </a>
                    <!-- Eliminar-->
                    <a href="#" class="btn-warning js-open-modal" data-modal="modal-box-{{ $proyecto->id }}">
                        <iconify-icon class="icon-danger" icon="solar:trash-bin-minimalistic-2-bold"></iconify-icon>
                        Eliminar
                    </a>

                    <!-- MODAL DE CONFIRMACIÓN -->
                    <section class="modal box" id="modal-box-{{ $proyecto->id }}">
                        <div class="modal__box" aria-labelledby="modalEliminarLabel{{ $proyecto->id }}">
                            <div class="modal__content">
                                <img src="{{ asset('images/alert.png') }}" alt="" class="modal__img">

                                <h1 class="modal__title" id="modalEliminarLabel{{ $proyecto->id }}">
                                    Confirmación</h1>
                                <p class="modal__description">
                                    ¿Está seguro de eliminar el registro? Esta acción no se puede
                                    deshacer.
                                </p>

                                <div class="botones">
                                    <button type="button" class="modal__button-link close-modal">
                                        Cancelar
                                    </button>

                                    <form action="{{ route('admin.proyectos.destroy', $proyecto->id) }}" method="post"
                                        class="d-inline">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn-warning">Eliminar</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </section>


                </div>
            @endrole
        </div>
    </div>
@endsection
