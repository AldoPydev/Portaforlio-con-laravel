@extends ("layouts.main")

<!-- DEFINIENDO CONTENIDO DE SECCION -->
@section('contenido')
    <div class="dashboard_container">

        <div class="card-dashboard anim">
            <img src="{{ asset('images/user-card.jpg') }}" alt="users" class="card-bg">
            <div class="card-body">

                <div class="card-link">
                    <div class="card-info">
                        <h3>Usuarios</h3>
                    </div>

                    <a href="{{ route('admin.users.index') }}" class="btn-white">
                        <span>Ir</span>
                        <iconify-icon class="card-icon" icon="solar:round-alt-arrow-right-bold"></iconify-icon>
                    </a>
                </div>

            </div>
        </div>

        <div class="card-dashboard anim">
            <img src="{{ asset('images/conocimiento-card.jpg') }}" alt="study" class="card-bg">
            <div class="card-body">

                <div class="card-link">
                    <div class="card-info">
                        <h3>Estudios</h3>
                    </div>

                    <a href="{{ route('admin.estudios.explorar') }}" class="btn-white">
                        <span>Ir</span>
                        <iconify-icon class="card-icon" icon="solar:round-alt-arrow-right-bold"></iconify-icon>
                    </a>
                </div>

            </div>
        </div>

        <div class="card-dashboard anim">
            <img src="{{ asset('images/ejercicios-card.jpg') }}" alt="training" class="card-bg">
            <div class="card-body">

                <div class="card-link">
                    <div class="card-info">
                        <h3>Ejercicios</h3>
                    </div>

                    <a href="{{ route('admin.ejercicios.explorar') }}" class="btn-white">
                        <span>Ir</span>
                        <iconify-icon class="card-icon" icon="solar:round-alt-arrow-right-bold"></iconify-icon>
                    </a>
                </div>

            </div>
        </div>

        <div class="card-dashboard anim">
            <img src="{{ asset('images/proyectos-card.jpg') }}" alt="proyect" class="card-bg">
            <div class="card-body">

                <div class="card-link">
                    <div class="card-info">
                        <h3>Proyectos</h3>
                    </div>

                    <a href="{{ route('admin.proyectos.explorar') }}" class="btn-white">
                        <span>Ir</span>
                        <iconify-icon class="card-icon" icon="solar:round-alt-arrow-right-bold"></iconify-icon>
                    </a>
                </div>

            </div>
        </div>

        <div class="card-dashboard anim">
            <img src="{{ asset('images/correos.jpg') }}" alt="proyect" class="card-bg">
            <div class="card-body">

                <div class="card-link">
                    <div class="card-info">
                        <h3>Correos</h3>
                    </div>

                    <a href="{{ route('admin.contacto.index') }}" class="btn-white">
                        <span>Ir</span>
                        <iconify-icon class="card-icon" icon="solar:round-alt-arrow-right-bold"></iconify-icon>
                    </a>
                </div>

            </div>
        </div>

    </div>
@endsection
