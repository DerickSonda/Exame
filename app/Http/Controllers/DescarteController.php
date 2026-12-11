<?php

namespace App\Http\Controllers;

use App\Models\Descarte;
use App\Models\PontoColeta;
use Illuminate\Http\Request;

class DescarteController extends Controller
{
    public function store(Request $request, PontoColeta $ponto)
    {
        //verifica se o ponto ta ativo
        if($ponto->ativo == false){
            return redirect('/')->with('erro', 'Esse ponto de coleta esta inativo!');
        }else{

            $request->validate([
                'cidadao_nome' => 'required',
                'peso_kg' => 'required|numeric|gt:0',
            ],[
                'cidadao_nome.required' => 'Coloque o nome',
                'peso_kg.required' => 'Coloque o peso',
                'peso_kg.numeric' => 'O peso tem que ser numero',
                'peso_kg.gt' => 'O peso tem que ser maior que 0',
            ]);

            //salva o descarte no banco
            $descarte = new Descarte();
            $descarte->ponto_coleta_id = $ponto->id;
            $descarte->cidadao_nome = $request->cidadao_nome;
            $descarte->peso_kg = $request->peso_kg;
            $descarte->save();

            return redirect('/')->with('sucesso', 'Descarte salvo com sucesso');
        }
    }
}
