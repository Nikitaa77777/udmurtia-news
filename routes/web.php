<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicNewsController;
use App\Http\Controllers\AdminController;
use App\Models\Category;
use App\Models\News;
use App\Models\District;
use App\Models\User;
use App\Http\Controllers\DistrictController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LkController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Auth::routes();
Route::get('/', [PublicNewsController::class, 'index']);
Route::get('/news/{id}', [App\Http\Controllers\NewsInteractionController::class, 'show']);
Route::view('/about', 'about');
Route::get('/contacts', [ContactController::class, 'index']);
Route::post('/contacts', [ContactController::class, 'store'])->name('contacts.store');
Route::get('/categories', function () {
    $categories = Category::withCount('news')->get();
    return view('categories', compact('categories'));
});
Route::get('/districts', [DistrictController::class, 'index']);
Route::get('/district/{id}', [DistrictController::class, 'show']);

// Админ-панель
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/news', [AdminController::class, 'news'])->name('news.index');
    Route::post('/news', [AdminController::class, 'storeNews'])->name('news.store');
    Route::put('/news/{id}', [AdminController::class, 'updateNews'])->name('news.update');
    Route::delete('/news/{id}', [AdminController::class, 'destroyNews'])->name('news.destroy');
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories.index');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/categories/{id}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{id}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    Route::delete('/comment/{id}', [AdminController::class, 'destroyComment'])->name('comment.destroy');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::get('/moderate', [AdminController::class, 'moderateComments'])->name('moderate.index');
    Route::post('/comment/{id}/approve', [AdminController::class, 'approveComment'])->name('comment.approve');
    Route::delete('/comment/{id}/reject', [AdminController::class, 'rejectComment'])->name('comment.reject');
});
// Личный кабинет
Route::middleware('auth')->prefix('lk')->name('lk.')->group(function () {
    Route::get('/', [LkController::class, 'index'])->name('index');
    Route::post('/', [LkController::class, 'store'])->name('store');
    Route::put('/{id}', [LkController::class, 'update'])->name('update');
    Route::delete('/{id}', [LkController::class, 'destroy'])->name('destroy');
});
Route::middleware('auth')->group(function () {
    Route::post('/news/{id}/like', [App\Http\Controllers\NewsInteractionController::class, 'toggleLike'])->name('news.like');
    Route::post('/news/{id}/comment', [App\Http\Controllers\NewsInteractionController::class, 'addComment'])->name('news.comment');
    Route::delete('/comment/{id}', [App\Http\Controllers\NewsInteractionController::class, 'deleteComment'])->name('comment.delete');
});
