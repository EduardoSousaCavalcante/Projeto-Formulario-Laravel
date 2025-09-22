<?php

namespace App\Http\Controllers;

class PrincipalController extends Controller
{
    public function principal(){
        return view('site.principal');
    }
    public function cursos(){
        return view('site.cursos');
    }
    public function oportunidades(){
        return view('site.oportunidades');
    }
    public function vestibulinho(){
        return view('site.vertibulinho');
    }
    public function contato(){
        return view('site.contato');
    }
}
