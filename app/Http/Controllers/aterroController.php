<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AterroController extends Controller
{
    public function calculosCaminhao(Request $req)
    {
        $pesoBruto = $req->input('pesoBruto');
        $tara = $req->input('tara');
        $valorTonelada = $req->input('valorTonelada');

        $pesoLiquido = $pesoBruto - $tara;
        $totalLiquido = $pesoLiquido * $valorTonelada;

        return view('tonelagem.index', [
            'pesoLiquido' => $pesoLiquido,
            'totalLiquido' => $totalLiquido
        ]);
    }
}