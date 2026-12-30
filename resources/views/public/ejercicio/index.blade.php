@extends ("layouts.main")
@section('contenido')
    <div class="traini-container">
        @foreach ($ejercicios as $ejercicio)
            <article class="traini-card anim">
                <!-- Imagen de fondo principal -->
                <div class="traini-card__bg-img">
                    @if ($ejercicio->imagen)
                        <img src="{{ asset('storage/' . $ejercicio->imagen) }}" alt="{{ $ejercicio->titulo }}"
                            class="estudio-card-img" loading="lazy">
                    @endif
                </div>
                <!-- Capa de degradado y desenfoque inferior -->
                <div class="traini-card__overlay">
                </div>

                <!-- Contenido textual y botón -->
                <div class="traini-card-content">
                    <h2 class="-traini-card-title">{{ $ejercicio->titulo }}</h2>
                    <p class="traini-card-description">
                        {{ $ejercicio->lenguaje }}
                    </p>
                    <a href="{{ route('ejercicios.show', $ejercicio->id) }}" class="btn-white btn-traini">
                        Ver ejercicio
                        <iconify-icon class="traini-card-icon" icon="solar:round-arrow-right-outline"></iconify-icon>
                    </a>
                </div>
            </article>
        @endforeach


    </div>
@endsection
