<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class GeralController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.painel.geral');
    }
}
