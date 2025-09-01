<?php


use App\Livewire\Index;
use Illuminate\Support\Facades\Route;

Route::get('/task', Index::class);
Route::get('/', function () {
    return view('welcome');
});
