<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public API endpoints for mobile app or external integrations
Route::prefix('v1')->group(function () {
    Route::get('/products', 'Api\ProductController@index');
    Route::get('/products/{id}', 'Api\ProductController@show');
    Route::get('/collections', 'Api\CollectionController@index');
    Route::get('/brands', 'Api\BrandController@index');
});
