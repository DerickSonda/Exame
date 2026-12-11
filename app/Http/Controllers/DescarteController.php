<?php

namespace App\Http\Controllers;

use App\Models\Descarte;
use App\Models\PontoColeta;
use Illuminate\Http\Request;

class DescarteController extends Controller
{
    public function store(Request $request, PontoColeta $ponto)
    {


        //salva o descarte no banco
        $descarte = new Descarte();
        $descarte->ponto_coleta_id = $ponto->id;
        $descarte->cidadao_nome = $request->cidadao_nome;
        $descarte->peso_kg = $request->peso_kg;
        $descarte->save();

        return redirect('/')->with('sucesso', 'Descarte salvo com sucesso');
    }
}
