<?php

use App\Http\Controllers\api\BlogController;
use App\Http\Controllers\api\BrandController;
use App\Http\Controllers\api\CategoryController;
use App\Http\Controllers\api\MemberController;
use App\Http\Controllers\api\ProductController;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', [MemberController::class, 'index']);
});
Route::post('/member/login', [MemberController::class, 'signin']);
Route::post('/member/register', [MemberController::class, 'signup']);
Route::post('/member/update', [MemberController::class, 'update']);
Route::get('/member/product', [MemberController::class, 'getProducts']);
Route::post('/member/add-product', [MemberController::class, 'addProduct']);
Route::post('/member/edit-product/{id}', [MemberController::class, 'updateProduct']);
Route::post('/member/delete-product/{id}', [ProductController::class, 'deleteProduct']);

Route::get('/product', [ProductController::class, 'index']);
Route::get('/product/{id}', [ProductController::class, 'index2']);

Route::get('/blog', [BlogController::class, 'index']);
Route::get('/blog/{id}', [BlogController::class, 'index2']);
Route::post('/blog/rate', [BlogController::class, 'rate']);
Route::post('/blog/comment', [BlogController::class, 'comment']);

Route::get('/category', [CategoryController::class, 'index']);
Route::get('/brand', [BrandController::class, 'index']);
