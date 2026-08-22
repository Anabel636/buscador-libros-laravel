<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $pagina = $request->input('pagina', 1);
        $categoria = $request->input('categoria');
        $libros = [];

        if ($buscar) {
            $libros = Libro::buscar($buscar, $pagina, $categoria);
        }

        return view('libros.index', compact('buscar', 'libros', 'pagina','categoria'));
    }
}