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

    Route::get('/', function () {
        return view('admin', [
            'totalNews' => News::count(),
            'publishedNews' => News::where('is_published', true)->count(),
            'draftNews' => News::where('is_published', false)->count(),
        ]);
    })->name('dashboard');

    Route::get('/news', function () {
        $news = News::with('category', 'district')->orderBy('id', 'desc')->get();
        $categories = Category::all();
        $districts = District::all();
        return view('admin_news', compact('news', 'categories', 'districts'));
    })->name('news.index');

    Route::post('/news', function () { return back(); })->name('news.store');
    Route::put('/news/{id}', function ($id) { return back(); })->name('news.update');
    Route::delete('/news/{id}', function ($id) { return back(); })->name('news.destroy');

    Route::get('/categories', function () {
        $categories = Category::withCount('news')->get();
        return view('admin_categories', compact('categories'));
    })->name('categories.index');

    Route::post('/categories', function () { return back(); })->name('categories.store');
    Route::put('/categories/{id}', function ($id) { return back(); })->name('categories.update');
    Route::delete('/categories/{id}', function ($id) { return back(); })->name('categories.destroy');

    Route::get('/users', function () {
        $users = User::orderBy('id')->get();
        return view('admin_users', compact('users'));
    })->name('users.index');

    Route::delete('/users/{id}', function ($id) { return back(); })->name('users.destroy');
});

// Личный кабинет
Route::middleware('auth')->prefix('lk')->name('lk.')->group(function () {
    Route::get('/', [LkController::class, 'index'])->name('index');
    Route::post('/', [LkController::class, 'store'])->name('store');
    Route::delete('/{id}', [LkController::class, 'destroy'])->name('destroy');
});

Route::middleware('auth')->group(function () {
    Route::post('/news/{id}/like', [App\Http\Controllers\NewsInteractionController::class, 'toggleLike'])->name('news.like');
    Route::post('/news/{id}/comment', [App\Http\Controllers\NewsInteractionController::class, 'addComment'])->name('news.comment');
    Route::delete('/comment/{id}', [App\Http\Controllers\NewsInteractionController::class, 'deleteComment'])->name('comment.delete');
});


