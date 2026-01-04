<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserdataController;

Route::get('/test', function () {
    return response()->json([
        'message' => 'API is working'
    ]);
});



Route::get('/usersapi', [UserdataController::class, 'index']);

//Route::get('/users', [UserController::class, 'index']);
Route::post('/users', [UserdataController::class, 'store']);
