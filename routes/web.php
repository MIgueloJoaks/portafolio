<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortafolioController;

Route::get('/', [PortafolioController::class, 'index']);
