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
                <h2>Usuarios</h2>
                <a class="btn-primary" href="{{ route('admin.users.create') }}">Nuevo</a>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Creado</th>
                            <th>Nombre</th>
                            <th>Rol</th>
                            <th>Accciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td data-label="ID">
                                    <span>{{ $user->id }}</< /span>
                                        <iconify-icon class="toggle-btn" icon="solar:alt-arrow-down-bold"></iconify-icon>
                                </td>
                                <td data-label="Creado"><span>{{ $user->created_at?->format('d-m-Y') ?: 'Sin dato' }}</span>
                                </td>
                                <td data-label="Nombre"><span>{{ $user->name }}</< /span>
                                </td>
                                <td data-label="Rol"><span>{{ $user->getRoleNames()->implode(', ') ?: 'Sin rol' }}
                                    </span>
                                </td>
                                <td data-label="Acciones">
                                    <span class="icon-accions">
                                        <!-- Editar -->
                                        <a href="{{ route('admin.users.edit', $user) }}">
                                            <iconify-icon class="icon-primary" icon="solar:pen-bold"></iconify-icon>
                                        </a>

                                        <!-- Eliminar-->
                                        <a href="#" class="js-open-modal" data-modal="modal-box-{{ $user->id }}">
                                            <iconify-icon class="icon-danger"
                                                icon="solar:trash-bin-minimalistic-2-bold"></iconify-icon>
                                        </a>

                                        <!-- MODAL DE CONFIRMACIÓN -->
                                        <section class="modal box" id="modal-box-{{ $user->id }}">
                                            <div class="modal__box" aria-labelledby="modalEliminarLabel{{ $user->id }}">
                                                <div class="modal__content">
                                                    <img src="{{ asset('images/alert.png') }}" alt=""
                                                        class="modal__img">

                                                    <h1 class="modal__title" id="modalEliminarLabel{{ $user->id }}">
                                                        Confirmación</h1>
                                                    <p class="modal__description">
                                                        ¿Está seguro de eliminar el registro? Esta acción no se puede
                                                        deshacer.
                                                    </p>

                                                    <div class="botones">
                                                        <button type="button" class="modal__button-link close-modal">
                                                            Cancelar
                                                        </button>

                                                        <form action="{{ route('admin.users.destroy', $user->id) }}"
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
