<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Models\User;

Route::get('/', function () {

// $posts = Auth::user()->userPost()->latest()->get(); 
    // // $posts = Post::where('user_id', auth()->id())->get();
    return view('home');
});

Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);
Route::post('/logout', [UserController::class, 'logout']);

//post realted routes   
Route::post('create-post', [PostController::class, 'createPost']);