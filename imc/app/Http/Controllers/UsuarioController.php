<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\UsuarioController;

class UsuarioController extends Controller
{
    public function form(){
        return view('usuario_form');
    }

    public function salvar(Request $request){
        //dd($request);
        $peso = $request->peso;
        $altura = $request->altura;
        $imc = $peso / ($altura * $altura);
        return view('resultado', compact('imc'));
        //return view("teste", compact("nome", "idade"));
    }

    public function classificar(){
        if($imc < 18.5){
            echo('Abaixo do peso');
        }
        else if($imc > 18.5 && $imc < 24.9){
            echo('Normal');
        }
        else if($imc > 25 && $imc < 29.9){
            echo('Sobrepeso');
        }
        else if($imc >= 30){
            echo('Obesidade');
        }
    }
}
