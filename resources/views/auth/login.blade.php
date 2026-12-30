@extends ("layouts.main")

<!-- DEFINIENDO CONTENIDO DE SECCION -->
@section('contenido')
    <div class="login-container">
        <div class="login-content">
            <div class="login-box">
                <div class="login-left anim">
                    <img src="{{ asset('images/img-login.jpg') }}" alt="">
                </div>
                <div class="login-right anim">
                    <div class="login-header">
                        <h2>Inicia Sesión</h2>
                    </div>
                    <div class="login-body">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="form-item">
                                <label for="name">Email</label>

                                <div class="col-md-6">
                                    <input id="email" type="email"
                                        class="form-input form-control @error('email') is-invalid @enderror" name="email"
                                        value="{{ old('email') }}" required autofocus>

                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-item">
                                <label for="name">Contraseña</label>

                                <input id="password" type="password"
                                    class=" form-input form-control @error('password') is-invalid @enderror" name="password"
                                    required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-6 offset-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                        {{ old('remember') ? 'checked' : '' }}>

                                    <label class="form-check-label" for="remember">
                                        Recordarme
                                    </label>
                                </div>
                            </div>
                            <div class="form-buttons">
                                <button type="submit" class="btn-send">
                                    Acceder
                                </button>
                            </div>
                        </form>
                    </div>

                </div>

            </div>
        </div>
    </div>
@endsection
