<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\TestController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});

#Route::redirect('/home', '/');

Route::get('/about/{name}', function ($name) {     
    return view('about', ['name' => $name]);
});

Route::get('/user', [UserController::class, 'getUser']);
Route::get('/user/{name}', [UserController::class, 'getUserName']);
Route::view('/admin', 'admin');

Route::get('user-home', [UserController::class, 'userHome']);
Route::get('user-about/{name}', [UserController::class, 'userAbout']);
Route::get('admin-login', [UserController::class, 'adminLogin']);

Route::view('user-form', 'user-form');
Route::post('adduser', [UserController::class, 'addUser']);

//Route::view('hm', 'home');
//Route::view('home/profile/user', 'home')->name('hm');
//Route::view('home/profile/{name}', 'home')->name('user');

//Controller-Grouping
Route::controller(HomeController::class)->group(function(){
    Route::get('show', 'show');
    Route::get('user', 'user');
});
//Route::get('show', [HomeController::class, 'show']);
//Route::get('user', [HomeController::class, 'user']);

//Route::view('home', 'home')->middleware('check1');
//Route::view('about', 'about')->middleware('check1');

//middleware-Grouping
Route::middleware(['check1'])->group(function () {    
    //include Route here to apply middleware
    
});

Route::view('home', 'home');
Route::view('about', 'about');

Route::get('userlist', [UserController::class, 'users']);
Route::get('users', [UserController::class, 'getUser']);
Route::get('queries', [UserController::class, 'queries']);

//Students
Route::get('/students', [StudentController::class, 'getStudents'])->name('students.index');
Route::view('addstudent', 'add-student')->name('students.add');
Route::post('addstudent', [StudentController::class, 'addStudent']);
Route::get('deletestudent/{id}', [StudentController::class, 'delete']);
Route::get('editstudent/{id}', [StudentController::class, 'editStudent'])->name('students.edit');
Route::put('updatestudent', [StudentController::class, 'updateStudent']);

Route::get('searchstudent', [StudentController::class, 'searchStudent']);
Route::post('deletemultistudent', [StudentController::class, 'deleteMultiStudents']);

//Route::post('/student/store', [StudentController::class, 'store'])->name('student.store');

Route::view('login', 'login');
Route::view('profile', 'profile');

Route::post('login', [UserController::class, 'checkLogin']);
Route::get('logout', [UserController::class, 'logout']);

Route::view('uploadimage', 'imageupload');
Route::post('uploadimage', [ImageController::class, 'uploadImage']);
Route::get('imagedisplay', [ImageController::class, 'imageList']);

Route::get('sellerlist', [SellerController::class,'list']);
Route::get('many-rel',[SellerController::class,'manyRel']);
Route::get('many-to-one',[SellerController::class,'manyToOne']);

Route::get('test', [TestController::class, 'index']);

Route::get('seller/{key:name}', [SellerController::class, 'index']);