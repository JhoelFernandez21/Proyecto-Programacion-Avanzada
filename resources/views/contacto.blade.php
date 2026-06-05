@extends('layouts.app')

@section('titulo', 'Contacto')

@section('contenido')

<section class="contenedor-formulario">

    <h2>
        Formulario de Contacto
    </h2>

    <p class="texto-contacto">

    Completa el formulario para comunicarte conmigo.

</p>

<div class="card">

    <h3>
        Información de Contacto
    </h3>

    <ul>

        <li>

            Consultas académicas relacionadas con materias, proyectos
            universitarios y actividades de Ingeniería de Sistemas.

        </li>

        <li>

            Comunicación para colaboración en proyectos de desarrollo
            web, programación y tecnologías de software.

        </li>

        <li>

            Los mensajes recibidos serán revisados y respondidos de
            acuerdo con la información proporcionada por el remitente.

        </li>

        <li>

            Se recomienda completar correctamente todos los campos
            para facilitar una respuesta adecuada y oportuna.

        </li>

    </ul>

</div>

    {{-- MENSAJE GENERAL DE ERRORES --}}

    @if ($errors->any())

        <div class="alerta-error">

            Por favor corrija los errores marcados antes de continuar.

        </div>

    @endif

    {{-- FORMULARIO --}}

    <form action="{{ route('contacto.procesar') }}"
          method="POST"
          class="formulario-contacto">

        @csrf

        {{-- NOMBRE --}}

        <div class="grupo-formulario">

            <label for="nombre">

                Nombre Completo

            </label>

            <input type="text"
                   id="nombre"
                   name="nombre"
                   value="{{ old('nombre') }}"
                   placeholder="Ingrese su nombre completo"
                   class="{{ $errors->has('nombre') ? 'input-error' : '' }}">

            @error('nombre')

                <span class="mensaje-error">

                    ⚠ {{ $message }}

                </span>

            @enderror

        </div>

        {{-- EMAIL --}}

        <div class="grupo-formulario">

            <label for="correo">

                Correo Electrónico

            </label>

            <input type="email"
                   id="correo"
                   name="correo"
                   value="{{ old('correo') }}"
                   placeholder="ejemplo@correo.com"
                   class="{{ $errors->has('correo') ? 'input-error' : '' }}">

            @error('correo')

                <span class="mensaje-error">

                    ⚠ {{ $message }}

                </span>

            @enderror

        </div>

        {{-- MENSAJE --}}

        <div class="grupo-formulario">

            <label for="mensaje">

                Mensaje

            </label>

            <textarea name="mensaje"
                      id="mensaje"
                      rows="6"
                      placeholder="Escriba su mensaje..."
                      class="{{ $errors->has('mensaje') ? 'input-error' : '' }}">{{ old('mensaje') }}</textarea>

            @error('mensaje')

                <span class="mensaje-error">

                    ⚠ {{ $message }}

                </span>

            @enderror

        </div>

        {{-- BOTON --}}

        <button type="submit"
                class="btn-enviar">

            Enviar Mensaje

        </button>

    </form>

</section>

@endsection