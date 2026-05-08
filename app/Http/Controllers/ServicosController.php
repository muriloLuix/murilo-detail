<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ServicosController extends Controller
{
    /** Página dedicada de serviços (copy detalhada + SEO). */
    public function index(): View
    {
        return view('servicos');
    }
}
