@extends ("layouts.main")
@section('contenido')
    <div class="project-container">

        @foreach ($proyectos as $proyecto)
            <div class="project-card anim">
                @if ($proyecto->imagen)
                    <img src="{{ asset('storage/' . $proyecto->imagen) }}" alt="{{ $proyecto->titulo }}"
                        class="estudio-card-img" loading="lazy">
                @endif
                <div class="project-card-body">

                    <div class="project-card-link">
                        <div class="project-card-info">
                            <h3>{{ $proyecto->titulo }}</h3>
                            <h5>{{ $proyecto->lenguaje ?: 'Sin dato' }}</h5>
                        </div>

                        <a href="{{ route('proyectos.show', $proyecto) }}" class="btn-white">
                            Ver
                            <iconify-icon class="project-card-icon" icon="solar:round-alt-arrow-right-bold"></iconify-icon>
                        </a>
                    </div>

                </div>
            </div>
        @endforeach



    </div>
@endsection
