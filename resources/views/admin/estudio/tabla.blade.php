@extends ("layouts.main")
@section('contenido')
    <div class="content-table">
        <div class="arrow-contect-back">
            <a href="{{ route('admin.dashboard.index') }}" class="btn-back">
                <iconify-icon class="card-icon" icon="solar:alt-arrow-left-outline"></iconify-icon>
                <span>volver</span>
            </a>
        </div>

        <div class="table-view">
            <div class="header">
                <h2>Aprendisaje</h2>
                <a class="btn-primary" href="{{ route('admin.estudios.create') }}">Nuevo</a>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>N.</th>
                            <th>Fecha</th>
                            <th>Titulo</th>
                            <th>Plataforma</th>
                            <th>Accciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($estudios as $estudio)
                            <tr>
                                <td data-label="ID">
                                    <span>{{ $estudio->id }}</span>
                                    <iconify-icon class="toggle-btn" icon="solar:alt-arrow-down-bold"></iconify-icon>
                                </td>
                                <td data-label="Fecha"><span>{{ $estudio->fecha?->format('d-m-Y') ?: 'Sin dato' }}</span>
                                </td>
                                <td data-label="Titulo"><span>{{ $estudio->titulo }}</span>
                                </td>
                                <td data-label="Plataforma">{{ $estudio->plataforma }}<span>
                                    </span>
                                </td>
                                <td data-label="Acciones">
                                    <span class="icon-accions">
                                        <!-- VER -->
                                        <a href="{{ route('estudios.show', $estudio) }}">
                                            <iconify-icon class="icon-primary" icon="solar:eye-linear"></iconify-icon>
                                        </a>
                                        <!-- Editar -->
                                        <a href="{{ route('admin.estudios.edit', $estudio->id) }}">
                                            <iconify-icon class="icon-primary" icon="solar:pen-bold"></iconify-icon>
                                        </a>

                                        <!-- Eliminar-->
                                        <a href="#" class="js-open-modal" data-modal="modal-box-{{ $estudio->id }}">
                                            <iconify-icon class="icon-danger"
                                                icon="solar:trash-bin-minimalistic-2-bold"></iconify-icon>

                                        </a>

                                        <!-- MODAL DE CONFIRMACIÓN -->
                                        <section class="modal box" id="modal-box-{{ $estudio->id }}">
                                            <div class="modal__box"
                                                aria-labelledby="modalEliminarLabel{{ $estudio->id }}">
                                                <div class="modal__content">
                                                    <img src="{{ asset('images/alert.png') }}" alt=""
                                                        class="modal__img">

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

                                                        <form action="{{ route('admin.estudios.destroy', $estudio->id) }}"
                                                            method="post" class="d-inline">
                                                            @csrf
                                                            @method('delete')
                                                            <button type="submit" class="btn-warning">Eliminar</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </section>

                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
