<?php



use App\Livewire\Tasks\Create;
use App\Livewire\Tasks\Index;
use Illuminate\Support\Facades\Route;

Route::get('/task', Create::class);
Route::get('/index', Index::class);
Route::get('/', function () {
    return view('welcome');
});
