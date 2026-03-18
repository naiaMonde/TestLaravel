<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/bonjour', function () {
    return view('employes.index');
});

Route::get('/', function () {
    return view('welcome');
});

// Affiche tous les employés
Route::get('/employes', [App\Http\Controllers\EmployeController::class, 'index'])->name('employes.index');

// Affiche un employé spécifique
Route::get('/employes/{id}', [App\Http\Controllers\EmployeController::class, 'show'])->name('employes.show');

// Affiche tous les véhicules
Route::get('/voitures', [App\Http\Controllers\VehiculeController::class, 'index'])->name('voitures.index');

// Affiche un véhicule spécifique
Route::get('/voitures/{id}', [App\Http\Controllers\VehiculeController::class, 'show'])->name('voitures.show');