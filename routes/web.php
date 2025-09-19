<?php
use App\Http\Controllers\RutasController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('index');

Route::get('Ayuda',[RutasController::class,('mostrarAyuda')])->name('mostrar-ayuda');
Route::get('Pagina1',[RutasController::class,('mostrarPagina1')])->name('mostrar-pagina1');
Route::get('Pagina2',[RutasController::class,('mostrarPagina2')])->name('mostrar-pagina2');
Route::get('Pagina3',[RutasController::class,('mostrarPagina3')])->name('mostrar-pagina3');
Route::get('Pagina4',[RutasController::class,('mostrarPagina4')])->name('mostrar-pagina4');
Route::post('/suma', [RutasController::class, 'HacerSuma'])->name('suma');
Route::post('/resta', [RutasController::class, 'HacerResta'])->name('resta');
Route::post('/validar-form', [RutasController::class, 'validarForm'])->name('validarForm');


