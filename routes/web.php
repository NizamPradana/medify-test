<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MasterItemsController;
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

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/master-items', [App\Http\Controllers\MasterItemsController::class, 'index']);
Route::get('/master-items/search', [App\Http\Controllers\MasterItemsController::class, 'search']);
Route::get('/master-items/form/{method}/{id?}', [App\Http\Controllers\MasterItemsController::class, 'formView']);
Route::post('/master-items/form/{method}/{id?}', [App\Http\Controllers\MasterItemsController::class, 'formSubmit']);

Route::get('/master-items/view/{kode}', [App\Http\Controllers\MasterItemsController::class, 'singleView']);
Route::get('/master-items/delete/{id}', [App\Http\Controllers\MasterItemsController::class, 'delete']);


Route::get('/master-items/update-random-data', [App\Http\Controllers\MasterItemsController::class, 'updateRandomData']);

Route::get('/category', [App\Http\Controllers\CategoryController::class, 'index']);
Route::get('/category/search', [App\Http\Controllers\CategoryController::class, 'search']);
Route::get('/category/form/{method}/{id?}', [App\Http\Controllers\CategoryController::class, 'formView']);
Route::post('/category/form/{method}/{id?}', [App\Http\Controllers\CategoryController::class, 'formSubmit']);
Route::get('/category/view/{kode}', [App\Http\Controllers\CategoryController::class, 'singleView']);
Route::get('/category/delete/{id}', [App\Http\Controllers\CategoryController::class, 'delete']);


Route::get('/category/{id}/print',[CategoryController::class, 'printPdf'])->name('categories.print');

Route::get('/master-items/export/excel',[MasterItemsController::class, 'exportExcel'])->name('master-items.export.excel');

