<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NinjaController;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/ninjas',[NinjaController::class,'getalldata'])->name('ninjas.getalldata');
Route::get('/ninjas/create',[NinjaController::class,'createNinja'])->name('ninjas.createNinja');
Route::get('/ninjas/{id}',[NinjaController::class,'show'])->name('ninjas.show');
Route::post('/ninjas/create',[NinjaController::class,'create'])->name('ninjas.create');
Route::delete('/ninjas/{id}',[NinjaController::class,'destroy'])->name('ninjas.destroy');
