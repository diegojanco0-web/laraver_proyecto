<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ControllerEstudiante; 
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
});
Route::get('/inicio',[ControllerEstudiante::class,'metodoinicio']);
Route::get('/categoria',[ControllerEstudiante::class,'metodocategorias']);
Route::get('/producto',[ControllerEstudiante::class,'metodoproductos']);

// Mostrar formulario de creación 
Route::get('/producto/crearproducto', [ControllerEstudiante::class, 'nuevoproducto']);
// Guardar nuevo producto - es post no get
Route::post('/producto/guardarproducto', [ControllerEstudiante::class,
'nuevoproductobd']);