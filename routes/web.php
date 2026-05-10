<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public routes
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Public signup routes
Route::get('/members/create', [MemberController::class, 'create'])->name('members.create');
Route::post('/members', [MemberController::class, 'store'])->name('members.store');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware([\App\Http\Middleware\EnsureAuthenticated::class])->group(function () {
    Route::get('/welcome', [AuthController::class, 'welcome'])->name('welcome');

    Route::resource('members', MemberController::class)->except(['create', 'store']);
    Route::resource('promotions', PromotionController::class);
    Route::get('/rewards', [RewardController::class, 'index'])->name('rewards.index');
    Route::get('/rewards/statistics', [RewardController::class, 'statistics'])->name('rewards.statistics');
    Route::get('/rewards/export', [RewardController::class, 'export'])->name('rewards.export');
});
