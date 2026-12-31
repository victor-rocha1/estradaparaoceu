<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\InicioCartao;
use App\Models\InicioDestaque;
use Illuminate\View\View;

class InicioController extends Controller
{
    public function __invoke(): View
    {
        [$biblia, $cartoes] = InicioCartao::orderBy('ordem')->get()->partition('destino', 'biblia');

        return view('pages.inicio', ['biblia' => $biblia->first(), 'cartoes' => $cartoes->values(), 'destaque' => InicioDestaque::atual()]);
    }
}
