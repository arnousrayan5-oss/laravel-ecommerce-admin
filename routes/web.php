<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\productController;
use App\Http\Middleware\CheckIfAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'home'])->name('home');

// Guest routes
Route::middleware('guest')->group(function(){
   Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
   Route::post('/login', [AuthController::class, 'login'])->name('loginAction');
   Route::get('/register', [AuthController::class, 'registerPage'])->name('register'); 
   Route::post('/register', [AuthController::class, 'register'])->name('registerAction');

});

// Users routes
Route::middleware('auth')->group(function(){
  Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Admin routes
Route::middleware(['auth','admin'])->group(function(){
   Route::get('/admin/main', [AdminController::class, 'main'])->name('admin.home');
   Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
   Route::post('/admin/user/role/{user}', [AdminController::class, 'toggleRole'])->name('admin.toggleRole');
   Route::post('/admin/user/delete/{user}', [AdminController::class, 'deleteUser'])->name('admin.deleteUser');
   Route::get('/admin/user/deleted', [AdminController::class, 'deletedUsers'])->name('admin.deletedUsers');
   Route::post('/admin/user/restore/{user}', [AdminController::class, 'restoreUser'])->name('admin.restoreUser');
   Route::post('/admin/user/force/{user}', [AdminController::class, 'forceDeleteUser'])->name('admin.forceDeleteUser');
   Route::get('/admin/user/allUsers', [AdminController::class, 'allUsers'])->name('admin.allUsers');
   Route::get('/admin/carousel', [AdminController::class, 'carouselPage'])->name('admin.carousel');
   Route::post('/admin/carousel', [AdminController::class, 'carouselUpload'])->name('admin.carouselUpload');
   Route::get('/admin/tags', [AdminController::class, 'tags'])->name('admin.tags');
   Route::post('/admin/tags', [AdminController::class, 'tagCreate'])->name('admin.tagCreate');
   Route::get('/admin/products', [productController::class, 'products'])->name('admin.products');
   Route::post('/admin/products', [productController::class, 'productAdd'])->name('admin.productAdd');
   Route::get('/admin/products/edit/{product}', [productController::class, 'editPage'])->name('admin.editProduct');
   Route::post('/admin/product/edit/{product}', [productController::class, 'editProduct'])->name('admin.productEditAction');
   Route::post('/admin/product/tag/add/{product}', [productController::class, 'addProductTag'])->name('admin.productAddTag');
   Route::post('/admin/product/tag/remove/{product}/{tag}', [productController::class, 'removeProductTag'])->name('admin.productRemoveTag');
   Route::post('/admin/product/image/upload/{product}', [productController::class, 'uploadProductImage'])->name('admin.productUploadImage');
});

 