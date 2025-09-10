<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;


Route::get('/', function () {
    return view('welcome');
});

//Route::get('users', 'UserController@index');

//Route::get('users', [UserController::class, 'index']);
Route::resource('users', UserController::class);

Route::get('/test-buttons', function () {
    return view('test-buttons');
});



