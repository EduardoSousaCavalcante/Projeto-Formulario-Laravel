<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrincipalController;
use App\Http\Controllers\ContatoController;

Route::get('/', [PrincipalController::class, 'principal'])->name('site.index');
Route::get('/cursos', [PrincipalController::class, 'cursos'])->name('site.cursos');
Route::get('/oportunidades', [PrincipalController::class, 'oportunidades'])->name('site.oportunidades');
Route::get('/vestibulinho', [PrincipalController::class, 'vestibulinho'])->name('site.vestibulinho');
Route::post('/contato', [ContatoController::class, 'contato'])->name('site.contato');


// Route::get('/', function () {
//     return view('welcome');
// });

Route::fallback(function() {
    echo 'Página não encontrada. <a href="'.route('site.index'),'">Clique aqui</a> para ir a página inicial';
});