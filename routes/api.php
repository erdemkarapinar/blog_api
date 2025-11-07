<?php 

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\TagController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/user/{slug}/posts', [PostController::class,'publicListByUser']);

Route::get('/user/{slug}/tags', [TagController::class,'publicListByUser']);

Route::get('/user/{slug}/categories', [CategoryController::class,'publicListByUser']);

Route::middleware('auth:sanctum')->group(function(){

	Route::apiResource('documents', DocumentController::class)->only(['store','show','update','destroy']);

	Route::apiResource('categories', CategoryController::class)->only(['index','store','show','update']);

    Route::apiResource('tags', TagController::class)->only(['index','store','show','update']);

    Route::apiResource('posts', PostController::class)->only(['index','store','show','update','destroy']);
    
    Route::get('/me/activity', [PostController::class,'activityLog']);
    
    Route::post('/logout', [AuthController::class, 'logout']);

});
