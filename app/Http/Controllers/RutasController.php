<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RutasController extends Controller
{
    public function mostrarAyuda(){
        //dd('ayuda');
        return view('ayuda');
    }
      public function mostrarPagina1(){
        return view('pagina1');
    }
      public function mostrarPagina2(){
        return view('pagina2');
    }
      public function mostrarPagina3(){
       return view('pagina3');
    }
     public function mostrarPagina4(){
       return view('pagina4');
    }
   public function HacerSuma(Request $request){
    $request -> validate ([
      'numero1' =>'required|numeric|max:100',
      'numero2' =>'required|numeric|max:100',
    ]);
     // dd($request->operacion);
      //dd($request->numero1);
$n1 = $request ->numero1;
      $n2 = $request ->numero2;
    //  $suma = $n1+$n2;
      //dd(suma);
    //  return back()->with('resultado', $suma);
   if ($request->operacion =="+"){
       $res = $n1 + $n2;
    }
    if ($request->operacion =="-"){
       $res = $n1 - $n2;
    }
    if ($request->operacion =="*"){
      $res = $n1 * $n2;
    }
    if ($request->operacion =="/"){
      $res = $n1 / $n2;
    }
   return back()->with('resultado', $res);
   }
   public function validarForm(Request $request)
{
    $request->validate([
        'nombre' => 'required|min:3',
        'correo' => 'required|email',
        'telefono' => 'required|digits:10',
        'sexo' => 'required|in:Masculino,Femenino,Otro',
    ]);

    return back()->with('success', 'Formulario enviado correctamente');
}

}

  