<?php

use Illuminate\Support\Facades\Route;
 use Illuminate\Support\Facades\DB;
 use App\Http\Controllers\CropController;
 use App\Http\Controllers\FertilizerLogController;
 use App\Http\Controllers\DashboardController;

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

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');


// Route::get('/db-test', function () {
//     DB::connection()->getPdo();
//     return "Database connected successfully 👍";
// });
// Route::get('/db-test', function () {
//     return DB::connection()->getDatabaseName();
// });

Route::get('/crops', [CropController::class, 'index'])->name('crops.index');
Route::get('/crops/create', [CropController::class, 'create'])->name('crops.create');
Route::post('/crops/store', [CropController::class, 'store'])->name('crops.store');
Route::get('/crops/{id}/edit', [CropController::class, 'edit'])->name('crops.edit');
Route::post('/crops/{id}/update', [CropController::class, 'update'])->name('crops.update');
Route::get('/crops/{id}/delete', [CropController::class, 'delete'])->name('crops.delete');

Route::get('/fertilizer', [FertilizerLogController::class, 'index'])->name('fertilizer.index');
Route::get('/fertilizer/create', [FertilizerLogController::class, 'create'])->name('fertilizer.create');
Route::post('/fertilizer/store', [FertilizerLogController::class, 'store'])->name('fertilizer.store');
Route::get('/fertilizer/{id}/edit', [FertilizerLogController::class, 'edit'])->name('fertilizer.edit');
Route::post('/fertilizer/{id}/update', [FertilizerLogController::class, 'update'])->name('fertilizer.update');
Route::get('/fertilizer/{id}/delete', [FertilizerLogController::class, 'delete'])->name('fertilizer.delete');
