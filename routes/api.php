<?php

use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\GroupController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\DonationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    // Articles
    Route::get('/articles', [ArticleController::class, 'index']);
    Route::get('/articles/featured', [ArticleController::class, 'featured']);
    Route::get('/articles/{article}', [ArticleController::class, 'show']);

    // Catégories
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/type/{type}', [CategoryController::class, 'byType']);

    // Groupes
    Route::get('/groups', [GroupController::class, 'index']);
    Route::get('/groups/{group}/uniforms', [GroupController::class, 'uniforms']);

    // Panier
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart/add', [CartController::class, 'add']);
    Route::patch('/cart/{cartItem}', [CartController::class, 'update']);
    Route::delete('/cart/{cartItem}', [CartController::class, 'remove']);
    Route::delete('/cart', [CartController::class, 'clear']);

    // Dons
    Route::post('/donations', [DonationController::class, 'store']);
    Route::get('/donations/{donation}', [DonationController::class, 'show']);

    // Routes protégées
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user/donations', [DonationController::class, 'userDonations']);
    });
});
