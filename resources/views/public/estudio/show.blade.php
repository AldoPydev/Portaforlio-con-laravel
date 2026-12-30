@extends ("layouts.main")
@section('contenido')
    <div class="show-container">
        <div class="show-header">

            @if ($estudio->imagen)
                <img src="{{ asset('storage/' . $estudio->imagen) }}" alt="{{ $estudio->titulo }}" class="estudio-card-img"
                    loading="lazy">
            @endif

        </div>
        <a href="{{ route('estudios.index') }}" class="info-back">
            <iconify-icon class="" icon="solar:arrow-left-outline"></iconify-icon>
            <span class="info-text">Volver a estudios</span>
        </a>
        <div class="show-body">
            <span class="title">
                {{ $estudio->titulo }}
            </span>

            <div class="show-info">
                <div class="info-plataforma">
                    <iconify-icon class="" icon="solar:earth-outline"></iconify-icon>
                    <span class="info-text">Plataforma: {{ $estudio->plataforma }}</span>
                </div>
                <div class="info-fecha">
                    <iconify-icon class="" icon="solar:calendar-outline"></iconify-icon>
                    <span class="info-text">Fecha del curso: {{ $estudio->fecha?->format('M Y') ?: 'Sin dato' }}</span>
                </div>
            </div>
            <div class="show-description">
                <div class="info-descripcion">
                    <iconify-icon class="" icon="solar:book-outline"></iconify-icon>
                    <span class="info-text">Descripción del curso</span>
                </div>
                <span class="info-text">{{ $estudio->descripcion }}</span>
            </div>
            <div class="show-content">

                <div class="info-proyecto">
                    <iconify-icon class="" icon="solar:book-outline"></iconify-icon>
                    <span class="info-text">Proyectos realizados</span>
                </div>
                <div class="show-text">
                    {{ $estudio->proyectos }}
                </div>

                <a href="{{ $estudio->repositorio }}" class="btn-primary" target="_blank">
                    Repositorio de proyectos
                    <iconify-icon class="link-icon" icon="solar:round-arrow-right-up-linear"></iconify-icon>
                </a>
            </div>

            @role('Administrador')
                <div class="show-buttons">
                    <a href="{{ route('admin.estudios.edit', $estudio) }}" class="btn-primary">
                        <iconify-icon class="" icon="solar:pen-linear"></iconify-icon>
                        Editar
                    </a>
                    <!-- Eliminar-->
                    <a href="#" class="btn-warning js-open-modal" data-modal="modal-box-{{ $estudio->id }}">
                        <iconify-icon class="icon-danger" icon="solar:trash-bin-minimalistic-2-bold"></iconify-icon>
                        Eliminar
                    </a>

                    <!-- MODAL DE CONFIRMACIÓN -->
                    <section class="modal box" id="modal-box-{{ $estudio->id }}">
                        <div class="modal__box" aria-labelledby="modalEliminarLabel{{ $estudio->id }}">
                            <div class="modal__content">
                                <img src="{{ asset('images/alert.png') }}" alt="" class="modal__img">

                                <h1 class="modal__title" id="modalEliminarLabel{{ $estudio->id }}">
                                    Confirmación</h1>
                                <p class="modal__description">
                                    ¿Está seguro de eliminar el registro? Esta acción no se puede
                                    deshacer.
                                </p>

                                <div class="botones">
                                    <button type="button" class="modal__button-link close-modal">
                                        Cancelar
                                    </button>

                                    <form action="{{ route('admin.estudios.destroy', $estudio->id) }}" method="post"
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
