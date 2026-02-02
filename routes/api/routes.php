<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\AuthController;

Route::post("login",AuthController::class);


Route::prefix("v1")->as("v1.")->middleware("auth:sanctum")->group(function(){
require   base_path("routes/api/v1/routes.php");
});