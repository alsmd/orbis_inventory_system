<?php

use Illuminate\Support\Facades\Route;


// Rotas protegidas por autenticação
Route::middleware('auth:sanctum')->group(function () {
    
});


// Rotas protegidas pelo middleware personalizado (web)
Route::middleware(['auth.user-or-employee'])->group(function () {
});