<?php

use App\Http\Middleware\SetFrontendLocale;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';
Route::middleware(SetFrontendLocale::class)->group(__DIR__.'/frontend.php');
require __DIR__.'/backend.php';
