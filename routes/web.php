<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\ProductCrud;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/products', ProductCrud::class);
