@extends ("layouts.main")
@section('contenido')
    <div class="study-container">

        @foreach ($estudios as $estudio)
            <div class="study-item anim">
                <div class="study-img">
                    @if ($estudio->imagen)
                        <img src="{{ asset('storage/' . $estudio->imagen) }}" alt="{{ $estudio->titulo }}"
                            class="estudio-card-img" loading="lazy">
                    @endif
                </div>

                <div class="study-content">
                    <span class="title">
                        {{ $estudio->titulo }}
                    </span>
                    <hr>
                    <span class="study-descripcion">
                        {{ \Illuminate\Support\Str::limit($estudio->descripcion, 100) }}
                    </span>
                    <div class="study-buttons">
                        <a href="{{ route('estudios.show', $estudio) }}" class="btn-primary link-button">
                            <span>Leer</span>
                            <iconify-icon class="link-icon" icon="solar:round-alt-arrow-right-bold"></iconify-icon>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    </div>
@endsection
