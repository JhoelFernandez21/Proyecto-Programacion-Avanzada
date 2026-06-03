<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Materia;

class PaginaController extends Controller
{
    /* ================= INICIO ================= */

    public function inicio()
    {
        return view('inicio');
    }

    /* ================= SOBRE MI ================= */

    public function sobreMi()
    {
        return view('sobre-mi');
    }

    /* ================= MATERIAS ================= */

    public function materias()
    {
        $materias = Materia::all();

        return view('materias', [

            'materias' => $materias

        ]);
    }

    /* ================= CONTACTO ================= */

    public function contacto()
    {
        return view('contacto');
    }

    /* ================= PROCESAR CONTACTO ================= */

    public function procesarContacto(Request $request)
    {
        $request->validate(

            [

                'nombre' => 'required|min:3|max:100',

                'correo' => 'required|email',

                'mensaje' => 'required|min:10|max:500',

            ],

            [

                /* ================= NOMBRE ================= */

                'nombre.required' => 'El nombre es obligatorio.',

                'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',

                'nombre.max' => 'El nombre no puede superar los 100 caracteres.',

                /* ================= CORREO ================= */

                'correo.required' => 'El correo electrónico es obligatorio.',

                'correo.email' => 'Ingrese un correo electrónico válido.',

                /* ================= MENSAJE ================= */

                'mensaje.required' => 'El mensaje es obligatorio.',

                'mensaje.min' => 'El mensaje debe tener mínimo 10 caracteres.',

                'mensaje.max' => 'El mensaje no puede superar los 500 caracteres.',

            ]

        );

        return redirect()

                ->route('contacto')

                ->with('success', 'Mensaje enviado correctamente.');
    }
}