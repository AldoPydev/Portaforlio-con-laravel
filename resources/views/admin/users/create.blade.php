@extends ("layouts.main")
@section('contenido')
    <div class="form-container">
        <div class="form-body">
            <div class="form-header">
                <iconify-icon class="form-icon" icon="solar:user-linear"></iconify-icon>
                <span class="form-title">Nuevo Usuario</span>
            </div>
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf

                <div class="row mb-3">
                    <label for="name" class="col-md-4 col-form-label text-md-end">Nombre</label>

                    <div class="col-md-6">
                        <input id="name" type="text"
                            class="form-input form-control @error('name') is-invalid @enderror" name="name"
                            value="{{ old('name') }}" required autocomplete="name" autofocus>

                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="email" class="col-md-4 col-form-label text-md-end">Correo</label>

                    <div class="col-md-6">
                        <input id="email" type="email"
                            class="form-input form-control @error('email') is-invalid @enderror" name="email"
                            value="{{ old('email') }}" required autocomplete="email">

                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="password" class="col-md-4 col-form-label text-md-end">Contraseña</label>

                    <div class="col-md-6">
                        <input id="password" type="password"
                            class="form-input form-control @error('password') is-invalid @enderror" name="password" required
                            autocomplete="new-password">

                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="password-confirm" class="col-md-4 col-form-label text-md-end">Confirmar contraseña</label>

                    <div class="col-md-6">
                        <input id="password-confirm" type="password" class="form-input form-control"
                            name="password_confirmation" required autocomplete="new-password">
                    </div>
                </div>

                <!--ROL DE USUARIO-->

                <div class="user_item">
                    <label for="roles" class="form-label">Rol de usuario</label>
                    <ul>
                        @foreach ($roles as $role)
                            <li>
                                <input type="checkbox" name="roles[]" value="{{ $role->id }}"
                                    @checked(in_array($role->id, old('roles', [])))>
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
                            Crear
                        </button>
                    </div>
                    <div class="col-md-6 offset-md-4">
                        <a class="btn-white" style="width: 100%" href="{{ route('admin.users.index') }}">
                            Cancelar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
