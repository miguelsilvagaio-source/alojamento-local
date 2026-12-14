<?php

namespace App\Http\Controllers;

use App\Models\Cidade;

class CidadeController extends Controller
{
    public function show($id)
    {
        $cidade = Cidade::with('alojamentos')->findOrFail($id);

        return view('cidades.show', compact('cidade'));
    }
}