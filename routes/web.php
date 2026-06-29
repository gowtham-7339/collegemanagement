<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EmployeeController;

use App\Http\Controllers\EnquiryController;
// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/index', function () {
//     return view('index');
// });


Route::get("/index",[EmployeeController::class,'index']);
Route::post("/employeestore",[EmployeeController::class,'store']);
Route::get("/employeeshow",[EmployeeController::class,'show']);
Route::get("/employeedelete/{id}",[EmployeeController::class,'delete']);

Route::get('/admin', function () {
    return view('admin.admin');
});

Route::get('/admin_homepage', function () {
    return view('admin.homepage');
});

Route::get('/enquery', function () {
    return view('enquery.create');
});

Route::get('/password', function () {
    return view('password');
});


Route::get('/follows', function () {
    return view('enquery.follow');
});


Route::post("/enquirystore",[EnquiryController::class,'store']);
Route::get("/enqshow",[EnquiryController::class,'enqshow']);
Route::get("/enqthank",[EnquiryController::class,'thank']);