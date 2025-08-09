<?php

use App\Http\Controllers\PostsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



Route::get('/posts', [PostsController::class,'getAllPosts']);   
Route::get('/posts/{id}', [PostsController::class,'getPostById']);
Route::post('/create', [PostsController::class,'createPost']);
Route::patch('/posts/update/{id}', [PostsController::class,'updatePost']);
Route::delete('/posts/delete/{id}', [PostsController::class,'deletePost']);