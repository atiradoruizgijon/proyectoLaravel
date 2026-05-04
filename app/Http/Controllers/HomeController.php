<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home.index', [
            'titulosRegistrados' => Libro::query()->count(),
            'ejemplaresTotales' => (int) Libro::query()->sum('ejemplares'), // cantidad total de libros disponibles
        ]);
    }
}
