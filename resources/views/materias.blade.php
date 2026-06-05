@extends('layouts.app')

@section('titulo', 'Materias')

@section('contenido')

<section>

    <h2>
        Materias Registradas
    </h2>

    <p>
        Lista de materias correspondientes al semestre actual.
    </p>

    <div class="card">

    <h3>
        Información Académica
    </h3>

    <p>

        Las materias registradas corresponden a áreas fundamentales de la
        Ingeniería de Sistemas, permitiendo fortalecer conocimientos en
        programación, bases de datos, análisis de sistemas, desarrollo web
        y gestión de proyectos tecnológicos.

    </p>

    <p>

        El seguimiento de créditos, notas y estado académico permite evaluar
        el rendimiento estudiantil y verificar el avance dentro del plan de
        estudios de la carrera.

    </p>

</div>

    <table>

        <thead>

            <tr>

                <th>
                    N°
                </th>

                <th>
                    Materia
                </th>

                <th>
                    Créditos
                </th>

                <th>
                    Docente
                </th>

                <th>
                    Nota
                </th>

                <th>
                    Estado
                </th>

            </tr>

        </thead>

        <tbody>

            @foreach($materias as $index => $materia)

            <tr>

                <td>
                    {{ $index + 1 }}
                </td>

                <td>
                    {{ $materia->nombre }}
                </td>

                <td>
                    {{ $materia->credito }}
                </td>

                <td>
                    {{ $materia->docente }}
                </td>

                <td>
                    {{ $materia->nota }}
                </td>

                <td>

                    @if($materia->estado == 'Aprobado')

                        <strong style="color:green">

                            {{ $materia->estado }}

                        </strong>

                    @elseif($materia->estado == 'Cursando')

                        <strong style="color:orange">

                            {{ $materia->estado }}

                        </strong>

                    @else

                        <strong style="color:red">

                            {{ $materia->estado }}

                        </strong>

                    @endif

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</section>

@endsection