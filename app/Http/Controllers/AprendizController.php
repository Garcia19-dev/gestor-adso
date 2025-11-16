<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aprendiz;

class AprendizController extends Controller
{
    //
    public function store(Request $request){
        $data = $request->validate([
         'nombre'=>['required','string','max:120'],
         'documento'=>['required','string','max:40','unique:aprendices,documento'],
         'correo'=>['nullable','email'],
         'ficha_id'=>['nullable','integer'],
        ]);

        Aprendiz::create($data);
        return redirect()->route('aprendices.index')->with('ok','Aprendiz creado');
    }

    public function create(Request $request){
        return view('aprendices.create');
    }
   
    public function index(){
        $aprendices = Aprendiz::latest()->paginate(10);
        return view('aprendices.index',compact('aprendices'));
    }

     public function edit(Aprendiz $aprendiz){
        return view('aprendices.edit',compact('aprendiz'));
    }

    public function update(Request $request){
       $data = $request->validate([
         'nombre'=>['required','string','max:120'],
         'documento'=>['required','string','max:40','unique:aprendices,documento'],
         'correo'=>['nullable','email'],
         'ficha_id'=>['nullable','integer'],
        ]);
        Aprendiz::update($data);
        return redirect()->route('aprendices.index')->with('ok','Aprendiz actualizado correctamente');
    }

    public function destroy(Request $request){
        $aprendiz->delete();
        return redirect()->route('aprendices.index')->with('ok','Aprendiz eliminado correctamente');
    }

     public function show(Request $request){

    }


}
