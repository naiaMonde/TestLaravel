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

Route::get('/', function () {
    return view('welcome');
});

// Affiche tous les employés
Route::get('/Employes', [App\Http\Controllers\EmployeController::class, 'index'])->name('employes.index');

// Affiche un employé spécifique
Route::get('/Employes/{id}', [App\Http\Controllers\EmployeController::class, 'show'])->name('employes.show');

// Affiche tous les véhicules
Route::get('/Voitures', [App\Http\Controllers\VehiculeController::class, 'index'])->name('voitures.index');

// Affiche un véhicule spécifique
Route::get('/Voitures/{id}', [App\Http\Controllers\VehiculeController::class, 'show'])->name('voiture.show');

Route::get('/Employes/{id}', [App\Http\Controllers\EmployeController::class, 'show'])
    ->middleware('employe.has.voiture')
    ->name('employes.show');

Route::get('/Employes/{id}/ajouter-voiture', [App\Http\Controllers\VehiculeController::class, 'createForEmploye'])
    ->name('voitures.create.for.employe');

Route::get('/Employes/{id}', [App\Http\Controllers\EmployeController::class, 'show'])
    ->middleware(['employe.has.campus', 'employe.has.voiture'])
    ->name('employes.show');

Route::get('/Voitures/{id}', [App\Http\Controllers\VehiculeController::class, 'show'])
    ->middleware('voiture.places')
    ->name('voitures.show');
