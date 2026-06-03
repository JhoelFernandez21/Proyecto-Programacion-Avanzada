<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        @yield('titulo', 'Proyecto Final')
    </title>

    <link rel="stylesheet"
          href="{{ asset('css/style.css') }}">

</head>

<body>

    <!-- ================= HEADER ================= -->

    <header>

        <div class="contenedor-header">

            <div class="perfil-box">

                <img src="{{ asset('img/Perfil_Luffy.png') }}"
                     alt="Perfil">

            </div>

            <div class="info-header">

                <h1>
                    Jhoel Kevin Fernandez Chino
                </h1>

                <h2>
                    Ingeniería de Sistemas
                </h2>

                <p>
                    Universidad Privada San Francisco de Asís
                </p>

                <p>
                    Séptimo Semestre
                </p>

                <p class="frase">
                    "NO SUEÑES TU VIDA, VIVE TU SUEÑO"
                </p>

            </div>

        </div>

    </header>

    <!-- ================= NAV ================= -->

    <nav>

        <a href="{{ route('inicio') }}">
            Inicio
        </a>

        <a href="{{ route('sobre-mi') }}">
            Sobre mí
        </a>

        <a href="{{ route('materias') }}">
            Materias
        </a>

        <a href="{{ route('contacto') }}">
            Contacto
        </a>

        <a href="{{ route('productos.index') }}">
            Productos
        </a>

    </nav>

    <!-- ================= CONTENIDO ================= -->

    <main>

        {{-- ALERTA GLOBAL --}}
        @include('partials.alerta')

        {{-- CONTENIDO DINÁMICO --}}
        @yield('contenido')

    </main>

    <!-- ================= FOOTER ================= -->

    <footer>

        <p>

            © {{ date('Y') }}
            | Programación Avanzada |
            Jhoel Kevin Fernandez Chino

        </p>

    </footer>

</body>

</html>