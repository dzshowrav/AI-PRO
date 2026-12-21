<?php

use App\Http\Controllers\Api\CatalogApiController;
use Illuminate\Support\Facades\Route;

Route::get('/plans', [CatalogApiController::class, 'plans'])->name('api.plans');
Route::get('/faqs', [CatalogApiController::class, 'faqs'])->name('api.faqs');
Route::post('/verify/check-email', [CatalogApiController::class, 'checkEmail'])->name('api.verify.check-email');
