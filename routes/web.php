<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FactoryController;
use App\Http\Controllers\FildeController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MisionController;
use App\Http\Controllers\NewController;
use App\Http\Controllers\VisionController;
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


Route::get('/',[HomeController::class,'index'])->name('home');
Route::get('/history',[HistoryController::class,'index'])->name('history');
Route::get('/vision',[VisionController::class,'index'])->name('vision');
Route::get('/mision',[MisionController::class,'index'])->name('mision');
Route::get('/factory',[FactoryController::class,'index'])->name('factory');
Route::get('/fildes',[FildeController::class,'index'])->name('fildes');
Route::get('/filde/{id}',[FildeController::class,'show'])->name('show_filde');
Route::get('/contact',[ContactController::class,'index'])->name('contact');
Route::post('/contact_insert',[ContactController::class,'store'])->name('insert_contact');
Route::get('/about',[AboutController::class,'index'])->name('about');
Route::get('/new',[NewController::class,'index'])->name('new');


Route::get('/lang/{lang}', function ($lang) {
    if (!in_array($lang, ['en','ar','fr'])) {
        abort(404);
    }

    session(['locale' => $lang]);
    return redirect()->back();
})->name('lang.switch');
