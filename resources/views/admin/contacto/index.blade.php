@extends ("layouts.main")
@section('contenido')
    <div class="content-correo">
        <div class="arrow-contect-back">
            <a href="{{ route('admin.dashboard.index') }}" class="btn-back">
                <iconify-icon class="card-icon" icon="solar:alt-arrow-left-outline"></iconify-icon>
                <span>volver</span>
            </a>
        </div>



        <div class="correo-body">
            <div class="correo-header">Bandeja de entrada</div>
            <div class="correo-secciones">
                <aside class="mensaje-left">
                    @foreach ($mensajes as $mensaje)
                        <button type="button"
                            class="mensaje-item {{ optional($mensajeInicial)->id === $mensaje->id ? 'is-active' : '' }}"
                            data-url="{{ route('admin.contacto.show', $mensaje) }}">
                            <div class="mesanje-datos">
                                <div class="mensaje-datos-header">
                                    <h2 class="title">{{ $mensaje->asunto }}</h2>
                                    <span
                                        class="date">{{ ucfirst($mensaje->created_at->locale('es')->translatedFormat('d M')) }}</span>

                                </div>
                                <div class="subtitle mensaje-autor">
                                    {{ $mensaje->name }}
                                </div>
                            </div>
                        </button>
                    @endforeach

                    {{-- Columna derecha: detalle del correo seleccionado --}}
                </aside>
                <aside class="mensaje-right" id="detalle-mensaje">
                    @if ($mensajeInicial)
                        <div class="mensaje-texto-heder">
                            <h2 class="title" id="detalle-asunto">{{ $mensajeInicial->asunto }}</h2>
                            <span id="detalle-nombre">De: {{ $mensajeInicial->name }}</span>
                            <span id="detalle-correo">Correo: {{ $mensajeInicial->email }}</span>
                            <span id="detalle-fecha">Fecha:
                                {{ ucfirst($mensajeInicial->created_at->locale('es')->translatedFormat('d M Y')) }}</span>
                            <div class="mensaje-btn">
                                <form action="{{ route('admin.contacto.destroy', $mensajeInicial->id) }}" method="post"
                                    class="d-inline">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="link-delete"><iconify-icon class="icon-danger"
                                            icon="solar:trash-bin-minimalistic-2-bold"></iconify-icon></button>
                                </form>
                            </div>
                        </div>
                        <div class="mensaje-texto" id="detalle-cuerpo">
                            {{ $mensajeInicial->message }}
                        </div>
                    @else
                        <p id="detalle-cuerpo">Sin dato</p>
                    @endif

                </aside>
            </div>

        </div>

    </div>
@endsection
