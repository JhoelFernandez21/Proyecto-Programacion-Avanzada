@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')

<section>

    <h2>
        Perfil Académico
    </h2>

    <p>

        Soy estudiante de Ingeniería de Sistemas apasionado por la
        tecnología, el desarrollo web y la programación moderna.
        Me gusta aprender nuevas tecnologías y desarrollar proyectos
        académicos que fortalezcan mis habilidades profesionales.

    </p>

    <div class="tarjetas">

        <div class="card">

            <h3>
                Objetivo Profesional
            </h3>

            <p>

                Especializarme en desarrollo de software y crear
                soluciones tecnológicas innovadoras para empresas
                y organizaciones.

            </p>

        </div>

        <div class="card">

            <h3>
                Habilidades
            </h3>

            <ul>

                <li>PHP y Laravel</li>

                <li>HTML y CSS</li>

                <li>Programación Orientada a Objetos</li>

                <li>Trabajo en Equipo</li>

                <li>Documentación de Proyectos</li>

            </ul>

        </div>

        <div class="card">

            <h3>
                Intereses
            </h3>

            <p>

                Desarrollo Web, Inteligencia Artificial,
                Videojuegos, Bases de Datos y Diseño de Sistemas.

            </p>

        </div>

    </div>

</section>

@endsection