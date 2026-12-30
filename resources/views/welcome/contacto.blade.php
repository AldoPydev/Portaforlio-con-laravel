@extends ("layouts.main")

<!-- DEFINIENDO CONTENIDO DE SECCION -->
@section('contenido')
    <div class="contact-container">
        <div class="contact-box">
            <div class="contact-left anim">
                <img src="{{ asset('images/img-contacto.jpg') }}" alt="">
            </div>
            <div class="contact-right anim">
                <div class="contact-header">
                    <h2>Contactame</h2>
                    Ingresa tus datos, envía un mensaje y te contactare pronto.
                </div>
                <div class="contact-body">
                    <form action{{ route('contacto.store') }}" method="POST">
                        @csrf

                        <div class="form-item">
                            <label for="name">Nombre</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-input form-control" name="name"
                                    value="{{ old('name') }}" required>
                                @error('name')
                                    <p class="text-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="form-item">
                            <label for="name">Asunto</label>

                            <div class="col-md-6">
                                <input id="asunto" type="text" class="form-input form-control" name="asunto"
                                    value="{{ old('asunto') }}" required>
                                @error('asunto')
                                    <p class="text-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="form-item">
                            <label for="email">Correo</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-input form-control" name="email"
                                    value="{{ old('email') }}" required>

                                @error('email')
                                    <p class="text-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- CAMPO HONEYPOT -->
                        <div class="form-item" style="display: none">
                            <input type="text" name="honeypot" id="honeypot" value="">
                        </div>


                        <div class="form-item">
                            <label for="message">Mensaje</label>
                            @error('message')
                                <p class="text-error">{{ $message }}</p>
                            @enderror
                            <textarea class="form-control" name="message" id="message" cols="20" rows="5" value="{{ old('message') }}"
                                required></textarea>

                        </div>
                        <div class="form-buttons">
                            <button type="submit" class="btn-send">
                                Enviar
                                <iconify-icon class="contact-icon" icon="solar:plane-linear"></iconify-icon>
                            </button>
                        </div>
                    </form>
                </div>

            </div>

        </div>
    </div>
@endsection
