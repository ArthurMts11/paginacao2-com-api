<?php

namespace App\Controllers;

class ErroController extends BaseController
{
    public function naoAutorizado(): string
    {
        return view('pages/erros/401', [
            'titulo' => 'Acesso não autorizado',
        ]);
    }
}
