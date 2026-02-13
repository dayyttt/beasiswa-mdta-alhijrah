<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Criteria Routes
Route::resource('criteria', App\Http\Controllers\CriteriaController::class);

// Student Routes
Route::resource('students', App\Http\Controllers\StudentController::class);

// Period Routes
Route::resource('periods', App\Http\Controllers\PeriodController::class);

// Application Routes
Route::resource('applications', App\Http\Controllers\ApplicationController::class);
Route::get('applications/{application}/assess', [App\Http\Controllers\ApplicationController::class, 'assess'])
    ->name('applications.assess');
Route::post('applications/{application}/assess', [App\Http\Controllers\ApplicationController::class, 'storeAssessment'])
    ->name('applications.storeAssessment');

// AHP Routes
Route::get('ahp/comparison', [App\Http\Controllers\AhpController::class, 'comparison'])
    ->name('ahp.comparison');
Route::post('ahp/comparison', [App\Http\Controllers\AhpController::class, 'storeComparison'])
    ->name('ahp.storeComparison');
Route::post('ahp/calculate-weights', [App\Http\Controllers\AhpController::class, 'calculateWeights'])
    ->name('ahp.calculateWeights');
Route::get('ahp/ranking', [App\Http\Controllers\AhpController::class, 'ranking'])
    ->name('ahp.ranking');

// SAW Routes
Route::get('saw/ranking', [App\Http\Controllers\SawController::class, 'ranking'])
    ->name('saw.ranking');
