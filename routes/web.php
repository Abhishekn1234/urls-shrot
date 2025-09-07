<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UrlController;
use Illuminate\Http\Request;

Route::get('/token', function (Request $request) {
    return response()->json([
        'csrf_token' => $request->session()->token(), 
    ]);
});

Route::get('/', function () {
    return view('welcome');
});

Route::post('/shorten', [UrlController::class, 'shorten'])->name('shorten');

Route::get('/u/{code}', [UrlController::class, 'redirect'])->name('redirect');
