<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Portafolio</title>

    <!-- Fuentes -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Estilos -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <!-- iCONOS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://creativecommons.org/licenses/by/4.0/">
    <!-- PLUGIN GALERIA -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.1/dist/fancybox/fancybox.css" />
    <template>
        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
            <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"
                d="M15 12h-3m0 0H9m3 0V9m0 3v3m10-3c0 4.714 0 7.071-1.465 8.535C19.072 22 16.714 22 12 22s-7.071 0-8.536-1.465C2 19.072 2 16.714 2 12s0-7.071 1.464-8.536C4.93 2 7.286 2 12 2s7.071 0 8.535 1.464c.974.974 1.3 2.343 1.41 4.536" />
        </svg>
    </template>

</head>

<body>

    <!-- CIRCULO DE FONDO -->
    <div class="circulo-content">
        <div class="circulo-figure"></div>
    </div>

    <!-- Capa principal de contenido -->
    <main class="contendor-global">

        <!--==================== HEADER ====================-->
        <header class="header" id="header">
            <nav class="nav container">
                <div class="nav-img">
                    <img src="{{ asset('images/logo1.png') }}" alt="">
                </div>

                <nav class="nav container">

                    <div class="nav__menu" id="menu-nav">
                        <ul class="nav__list">
                            <li class="nav__item">
                                <a href="{{ route('home') }}"
                                    class="nav__link {{ request()->routeIs('home') ? 'is-active' : '' }}">
                                    <iconify-icon class="icon_nav" icon="solar:home-angle-2-outline"></iconify-icon>
                                    <span>Inicio</span>
                                </a>
                            </li>

                            <li class="nav__item">
                                <a href="{{ route('estudios.index') }}"
                                    class="nav__link {{ request()->routeIs('estudios.index') ? 'is-active' : '' }}">
                                    <iconify-icon class="icon_nav" icon="solar:book-bookmark-linear"></iconify-icon>
                                    <span>Conocimientos</span>
                                </a>

                            </li>

                            <li class="nav__item">
                                <a href="{{ route('ejercicios.index') }}"
                                    class="nav__link {{ request()->routeIs('ejercicios.index') ? 'is-active' : '' }}">
                                    <iconify-icon class="icon_nav" icon="solar:document-add-outline"></iconify-icon>
                                    <span>Ejercicios</span>
                                </a>

                            </li>

                            <li class="nav__item">
                                <a href="{{ route('proyectos.index') }}"
                                    class="nav__link {{ request()->routeIs('proyectos.index') ? 'is-active' : '' }}">
                                    <iconify-icon class="icon_nav" icon="solar:programming-outline"></iconify-icon>
                                    <span>Proyectos</span>
                                </a>

                            </li>

                            <li class="nav__item">
                                <a href="{{ route('contacto.create') }}"
                                    class="nav__link {{ request()->routeIs('contacto.create') ? 'is-active' : '' }}">
                                    <iconify-icon class="icon_nav" icon="solar:letter-outline"></iconify-icon>
                                    <span>Contacto</span>
                                </a>

                            </li>
                            @role('Administrador')
                                <li class="nav__item">
                                    <a href="{{ route('admin.dashboard.index') }}"
                                        class="nav__link {{ request()->routeIs('admin.dashboard.index') ? 'is-active' : '' }}">
                                        <iconify-icon class="icon_nav" icon="solar:user-circle-bold"></iconify-icon>
                                        <span>Admin</span>
                                    </a>
                                </li>
                            @endrole
                        </ul>

                        <!-- Close button -->
                        <div class="nav__close" id="menu-close">
                            <iconify-icon class="icon_menu" icon="solar:close-broken"></iconify-icon>
                        </div>
                        @guest
                            {{-- Solo visible para visitantes sin sesión --}}
                            <!--=============== BOTON LOGIN ===============-->
                            <div class="nav__login">
                                <a href="{{ route('login') }}" class="link__login">
                                    <iconify-icon class="icon_login" icon="solar:login-3-linear"></iconify-icon>
                                    <span>Login</span>
                                </a>
                            </div>
                        @endguest

                        @auth
                            {{-- Solo visible para usuarios con sesión activa --}}
                            <!--=============== DROPDOWN PERFIL ===============-->
                            <div class="dashboard-perfil" id="nav-perfil">
                                <div class="dropdown__item">
                                    <div class="perfil-user">
                                        <div class="perfil-img">
                                            <img src="{{ asset('images/pic.png') }}" alt="">
                                        </div>
                                        <span class="perfil-name">{{ Auth::user()->name ?? 'sin sesion' }}</span>
                                        <iconify-icon class="dropdown__arrow"
                                            icon="solar:alt-arrow-down-outline"></iconify-icon>
                                    </div>
                                    <ul class="dropdown__menu">
                                        <li>
                                            <a href="#" class="dropdown__link">
                                                <iconify-icon class="dropdown-icon" icon="solar:user-bold"></iconify-icon>
                                                Perfil
                                            </a>
                                        </li>

                                        <li>
                                            <a href="#" class="dropdown__link">
                                                <iconify-icon class="dropdown-icon"
                                                    icon="solar:settings-bold"></iconify-icon>
                                                Ajustes
                                            </a>
                                        </li>

                                        <li>
                                            <a href="#" class="dropdown__link">
                                                <form action="{{ route('logout') }}" method="POST"
                                                    class="d-inline form-logout">
                                                    @csrf
                                                    <iconify-icon class="dropdown-icon"
                                                        icon="solar:exit-bold"></iconify-icon>
                                                    <button type="submit" class="btn-form-logout">Cerra sesion</button>
                                                </form>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        @endauth

                    </div>

                    <!-- Toggle button -->
                    <div class="nav__toggle" id="menu-toggle">
                        <iconify-icon class="icon_menu" icon="solar:hamburger-menu-line-duotone"></iconify-icon>
                    </div>
                </nav>
        </header>


        <!--=============== CONTENT ===============-->
        <div class="main_container">


            @yield('contenido')
        </div>


    </main>

    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.1/dist/fancybox/fancybox.umd.js"></script>
    <script>
        Fancybox.bind("[data-fancybox]", {
            // Opciones opcionales
        });
    </script>
</body>

</html>
