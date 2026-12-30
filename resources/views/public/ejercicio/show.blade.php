@extends('layouts.main')
@section('contenido')
    <div class="show-container">
        <div class="show-header">

            @if ($ejercicio->imagen)
                <img src="{{ asset('storage/' . $ejercicio->imagen) }}" alt="{{ $ejercicio->titulo }}" class="estudio-card-img"
                    loading="lazy">
            @endif

        </div>
        <a href="{{ route('ejercicios.index') }}" class="info-back">
            <iconify-icon class="" icon="solar:arrow-left-outline"></iconify-icon>
            <span class="info-text">Volver a ejercicios</span>
        </a>
        <div class="show-body">
            <span class="title">
                {{ $ejercicio->titulo }}
            </span>

            <div class="show-info">
                <div class="info-plataforma">
                    <iconify-icon class="" icon="solar:code-bold"></iconify-icon>
                    <span class="info-text">Lenguaje: {{ $ejercicio->lenguaje }}</span>
                </div>
                <div class="info-fecha">
                    <iconify-icon class="" icon="solar:calendar-outline"></iconify-icon>
                    <span class="info-text">Fecha : {{ $ejercicio->created_at?->format('M Y') ?: 'Sin dato' }}</span>
                </div>
            </div>
            <div class="show-description">
                <div class="info-descripcion">
                    <iconify-icon class="" icon="solar:book-outline"></iconify-icon>
                    <span class="info-text">Descripción del curso</span>
                </div>
                <span class="info-text">{!! nl2br(e($ejercicio->descripcion)) !!}</span>
            </div>

            {{-- Acordeon --}}

            <div class="acordeon-container">
                <div class="acordeon acordeon-borde">
                    <details class="acordeon-item">
                        <summary class="acordeon-header">
                            <span class="subtitle">Pseudocódigo</span>
                            <iconify-icon class="acordeon-icon" icon="solar:alt-arrow-down-outline"></iconify-icon>
                        </summary>
                        <div class="acordeon-collapse">
                            <div class="acordeon-content">
                                <p>{!! nl2br(e($ejercicio->pseudocodigo)) !!}</p>
                            </div>
                        </div>
                    </details>
                </div>
                <div class="acordeon acordeon-borde">
                    <details class="acordeon-item">
                        <summary class="acordeon-header">
                            <span class="subtitle">Solución</span>
                            <iconify-icon class="acordeon-icon" icon="solar:alt-arrow-down-outline"></iconify-icon>
                        </summary>
                        <div class="acordeon-collapse">
                            <div class="acordeon-content">
                                <p>{!! nl2br(e($ejercicio->solucion)) !!}</p>
                            </div>
                        </div>
                    </details>
                </div>
                <div class="acordeon">
                    <details class="acordeon-item">
                        <summary class="acordeon-header">
                            <span class="subtitle">Respuesta Final</span>
                            <iconify-icon class="acordeon-icon" icon="solar:alt-arrow-down-outline"></iconify-icon>
                        </summary>
                        <div class="acordeon-content">

                            <p>Resultado esperado: {{ $ejercicio->respuesta }}</p>
                        </div>
                    </details>
                </div>
            </div>


            @role('Administrador')
                <div class="show-buttons">
                    <a href="{{ route('admin.ejercicios.edit', $ejercicio) }}" class="btn-primary">
                        <iconify-icon class="" icon="solar:pen-linear"></iconify-icon>
                        Editar
                    </a>
                    <!-- Eliminar-->
                    <a href="#" class="btn-warning js-open-modal" data-modal="modal-box-{{ $ejercicio->id }}">
                        <iconify-icon class="icon-danger" icon="solar:trash-bin-minimalistic-2-bold"></iconify-icon>
                        Eliminar
                    </a>

                    <!-- MODAL DE CONFIRMACIÓN -->
                    <section class="modal box" id="modal-box-{{ $ejercicio->id }}">
                        <div class="modal__box" aria-labelledby="modalEliminarLabel{{ $ejercicio->id }}">
                            <div class="modal__content">
                                <img src="{{ asset('images/alert.png') }}" alt="" class="modal__img">

                                <h1 class="modal__title" id="modalEliminarLabel{{ $ejercicio->id }}">
                                    Confirmación</h1>
                                <p class="modal__description">
                                    ¿Está seguro de eliminar el registro? Esta acción no se puede
                                    deshacer.
                                </p>

                                <div class="botones">
                                    <button type="button" class="modal__button-link close-modal">
                                        Cancelar
                                    </button>

                                    <form action="{{ route('admin.ejercicios.destroy', $ejercicio->id) }}" method="post"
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
