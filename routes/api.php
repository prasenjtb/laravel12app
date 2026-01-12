<?php

use App\Http\Controllers\UserAuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserdataController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\MemberController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//simple API example
Route::get('/test', function () {
    return response()->json([
        'message' => 'API is working'
    ]);
});


Route::post('addstudent', [StudentController::class, 'addStudentData']);
Route::put('updatestudent', [StudentController::class, 'updateStudentData']);



Route::get('/usersapi', [UserdataController::class, 'index']);

//Route::get('/users', [UserController::class, 'index']);
Route::post('/users', [UserdataController::class, 'store']);

Route::resource('member', MemberController::class);

Route::post('signup', [UserAuthController::class, 'signUp']);
Route::post('login', [UserAuthController::class, 'login']);

Route::group(['middleware' => "auth:sanctum"], function () {    
    //include Route here to apply middleware
    Route::get('students', [StudentController::class, 'list']);
    Route::delete('deletestudent/{id}', [StudentController::class, 'deleteStudentData']);
});

//If AuthToken not provided for group-middleware (auth:sanctum)
Route::get('login', [UserAuthController::class, 'login'])->name('login');