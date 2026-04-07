<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;

use App\Http\Controllers\ServicioController;

use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\EmpleadoController;

Route::get('/', function () {
    return view('login');
})->name('login');

Route::get('/register', function () {
    return view('register');
})->name('register');



Route::get('/servicios/papelera', [ServicioController::class, 'papelera'])
    ->name('servicios.papelera');


Route::get('/logout', function () {

    Auth::logout();
    return redirect()->route('login');

})->name('logout');



Route::post('/register', [LoginController::class, 'register'])->name('register-user');




Route::post('/check', [LoginController::class, 'check'])->name('check');

  




// Rutas protegidas que requieren autenticación
Route::group(['middleware' => 'auth'], function () {
   
    Route::get('/inicio', function () {
        return view('home');
    })->name('home');

    Route::resource('servicios', ServicioController::class);
    Route::resource('empleados', EmpleadoController::class);
    

});