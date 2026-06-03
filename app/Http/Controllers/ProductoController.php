<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = [

            [

                'nombre' => 'Laptop HP Pavillion Gaming',

                'precio' => 7250.00,

                'categoria' => 'Electrónica'

            ],

            [

                'nombre' => 'Mouse logitech g502 Gamer',

                'precio' => 560.50,

                'categoria' => 'Periféricos'

            ],

            [
                'nombre' => 'Monitor LG UltraWide',

                'precio' => 2300.00,

                'categoria' => 'Pantallas'
            ],

            [

                'nombre' => 'Teclado Mecánico Redragon',

                'precio' => 480.00,

                'categoria' => 'Periféricos'

            ],

            [
                'nombre' => 'Tarjeta Gráfica RTX 4060',

                'precio' => 4200.00,

                'categoria' => 'Hardware'
            ],

            [
                'nombre' => 'Silla Gamer Cougar Armor',

                'precio' => 2400.00,

                'categoria' => 'Gaming'
            ],

            [

                'nombre' => 'Auriculares Logitech',

                'precio' => 499.90,

                'categoria' => 'Periféricos'

            ],

        ];

        /* ================= PROMEDIO ================= */

        $suma = 0;

        foreach ($productos as $producto) {

            $suma += $producto['precio'];

        }

        $precioPromedio = $suma / count($productos);

        return view('productos', [

            'productos' => $productos,

            'precioPromedio' => $precioPromedio

        ]);
    }
}