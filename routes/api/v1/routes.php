<?php
declare(strict_types=1);


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\V1\UserControllerStore;



















Route::prefix("users")->group(function(){
  Route::post("/",UserControllerStore::class);
});
