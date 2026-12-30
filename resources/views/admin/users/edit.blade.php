@extends ("layouts.main")
@section('contenido')
    <div class="form-container">
        <div class="form-body">
            <div class="form-header">
                <iconify-icon class="form-icon" icon="solar:pen-new-round-outline"></iconify-icon>
                <span class="form-title">Editar Usuario</span>
            </div>
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')
                <div class="row mb-3">
                    <label for="name" class="col-md-4 col-form-label text-md-end">Nombre</label>

                    <div class="col-md-6">
                        <input id="name" type="text" class="form-input form-control" name="name"
                            value="{{ old('name', $user->name) }}" autofocus>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="email" class="col-md-4 col-form-label text-md-end">Correo</label>

                    <div class="col-md-6">
                        <input id="email" type="email" class="form-input form-control" name="email"
                            value="{{ old('email', $user->email) }}" autofocus>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="password" class="col-md-4 col-form-label text-md-end">Contraseña</label>

                    <div class="col-md-6">
                        <input id="password" type="password" class="form-input form-control" name="password" autofocus>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="password-confirm" class="col-md-4 col-form-label text-md-end">Confirmar contraseña</label>

                    <div class="col-md-6">
                        <input id="password-confirm" type="password" class="form-input form-control"
                            name="password_confirmation" autofocus>
                    </div>
                </div>

                <!--ROL DE USUARIO-->

                <div class="user_item">
                    <label for="roles" class="form-label">Rol de usuario</label>
                    <ul>
                        @foreach ($roles as $role)
                            <li>
                                <input type="checkbox" name="roles[]" value="{{ $role->id }}"
                                    @checked(in_array($role->id, old('roles', $user->roles->pluck('id')->toArray())))>
                                <span>
                                    {{ $role->name }}
                                </span>

                            </li>
                        @endforeach
                    </ul>

                </div>

                <div class="row mb-0">
                    <div class="col-md-6 offset-md-4">
                        <button type="submit" class="btn-primary form-button">
                            Actualizar
                        </button>
                    </div>
                    <div class="col-md-6 offset-md-4">
                        <a class="btn-off form-button-off" href="{{ route('admin.users.index') }}">
                            Cancelar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
