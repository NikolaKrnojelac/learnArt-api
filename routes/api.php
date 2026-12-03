<?php

use App\Http\Controllers\ArtworkController;
use App\Http\Controllers\BrowseController;
use App\Http\Controllers\FilterOptionsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('throttle:api')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user())
        ->middleware('auth:sanctum');

    Route::middleware('cache.headers:public;max_age=60;etag')->group(function () {
        Route::apiResource('artworks', ArtworkController::class)->only(['index', 'show']);
        Route::get('browse', BrowseController::class);
        Route::get('filter-options', FilterOptionsController::class);
    });
});