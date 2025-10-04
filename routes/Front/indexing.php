<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Front\IndexingController;

Route::get('/get_front_indexing', [IndexingController::class, 'index']);