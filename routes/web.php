<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SastreriaController;
Route::get('/', function () {
    return redirect()->route('sastreria.index');
});

Route::resource('sastreria', SastreriaController::class)
    ->parameters(['sastreria' => 'sastreria']);

