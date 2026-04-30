<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\bookcontroller;
Route::redirect('/', '/book');
Route::resource('book', bookcontroller::class);
