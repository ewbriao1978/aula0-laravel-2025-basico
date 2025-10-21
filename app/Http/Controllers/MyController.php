<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MyController extends Controller
{
    public function showMyView() {
        return view('briao');
    }

    public function showIndex() {
        return view('welcome');
    }

    public function recebeDados(Request $request) {
        $dados = $request->all();
        //$meus_dados = $request->input('nomeForm');
        //var_dump($meus_dados);
        // Processa os dados conforme necessário
        //return response()->json([
        //    'mensagem' => 'Dados recebidos com sucesso!',
        //    'dados' => $dados
        //]);
        return view('minhaPagina', ['dados_form' => $dados]);
    }



}
