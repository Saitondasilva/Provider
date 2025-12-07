<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlunoController;
use App\Http\Controllers\UnidadeCurController;
use App\Http\Controllers\LogbookRegisterController;
use App\Http\Controllers\EvidenciaController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
//Alunos
Route::post('/alunos/cadastrar', [AlunoController::class, 'cadastrar']);
Route::get('/alunos', [AlunoController::class, 'verTodos']);
//Unidades curriculares 
Route::apiResource('/unidades', UnidadeCurController::class);
Route::get('/UnidadeC', [UnidadeCurController::class, 'VerUC']);
//Resister

Route::post('/logbookreg', [AlunoController::class, 'store']);
Route::get('/logbookreg', [LogbookRegisterController::class, 'index']);
 Route::get('/evidencia', [EvidenciaController::class, 'index']);        // Listar todas
    Route::post('/evidencia', [EvidenciaController::class, 'store']);       // Criar usando Builder