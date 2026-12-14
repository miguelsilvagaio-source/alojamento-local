<?php

namespace App\Http\Controllers;

use App\Models\Alojamento;
use Illuminate\Http\Request;

class AlojamentoController extends Controller
{
    public function index(Request $request)
    {
        $query = Alojamento::with('cidade');

        if ($request->filled('tipologia')) {
            $query->where('tipologia', $request->tipologia);
        }

        $alojamentos = $query->get();

        return view('alojamentos.index', compact('alojamentos'));
    }

    public function show($id)
    {
        $alojamento = Alojamento::with('cidade')->findOrFail($id);

        return view('alojamentos.show', compact('alojamento'));
    }
}