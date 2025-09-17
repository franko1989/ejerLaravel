<?php

use App\Http\Controllers\UsuarioController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');



Route::get('usuarios',[UsuarioController::class,'index']);

Route::post('usuarios',[UsuarioController::class,'store']);

Route::get('usuarios/{id}',[UsuarioController::class,'show']);

Route::put('usuarios/{id}',[UsuarioController::class,'update']);

Route::delete('usuarios/{id}',[UsuarioController::class,'destroy' ]);
