@extends ("layouts.main")

<!-- DEFINIENDO CONTENIDO DE SECCION -->
@section('contenido')
    <div class="home_container">
        <div class="item_img anim">
            <img src="{{ asset('images/foto1.png') }}" alt="">
        </div>

        <div class="item_texto">
            <div class="home_titulo anim">
                <span class="text_titulo">Aldo Ortiz</span>
                <br>
                <span class="text_pie"><i>Ingeniero en Sistemas | Desarrollador Web Backend</i></span>
            </div>
            <div class="home_descripcion anim">
                Apasionado por el desarrollo web full-stack. Aquí comparto los proyectos, ejercicios y arquitecturas que
                construyo día a día para perfeccionar mi lógica y aportar valor en equipo.
            </div>
            <div class="home_button anim">

                <a href="{{ route('proyectos.index') }}" class="btn-primary btn-accion">
                    Proyectos
                    <iconify-icon class="btn-accion-icon" icon="solar:arrow-right-up-outline"></iconify-icon>

                </a>


                <button class="download-btn" id="downloadBtn" data-file="{{ asset('files/cv-prueba.pdf') }}"
                    data-filename="archivo-cv.pdf">
                    <div class="progress-bar" id="progressBar"></div>
                    <div class="btn-content">
                        <svg class="icon" id="btnIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                        <span class="btn-text" id="btnText">Descargar CV</span>
                    </div>
                </button>

            </div>
        </div>


    </div>
@endsection
