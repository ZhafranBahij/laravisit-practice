<?php

use App\Http\Controllers\NoteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/note/visitor', [App\Http\Controllers\NoteController::class, 'visitor'])->name('note.visitor');
Route::resource('note', NoteController::class)->names('note');
