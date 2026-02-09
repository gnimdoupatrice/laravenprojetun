<?php

use Illuminate\Support\Facades\Route;

Route::get('/',  [App\Http\controllers\welcomecontroller::class, 'index'])->name('home');







Route::get('/categories/create',  [App\Http\controllers\categoriecontroller::class, 'create']);
Route::post('/categories/create',  [App\Http\controllers\categoriecontroller::class, 'store']);
Route::get('/categories',  [App\Http\controllers\categoriecontroller::class, 'index']);
Route::get('/posts/create',  [App\Http\controllers\postcontroller::class,'create'])->name('posts.create');
Route::post('/posts/create',  [App\Http\controllers\postcontroller::class,'store'])->name('posts.store');
Route::resource()








// Route::get('/text', function () {
//     return view('text.text');
// });