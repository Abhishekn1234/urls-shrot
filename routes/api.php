<?php

use App\Http\Controllers\UrlController;

Route::post('/shorten', [UrlController::class, 'shorten']);
Route::get('/u/{code}', [UrlController::class, 'redirect']);

