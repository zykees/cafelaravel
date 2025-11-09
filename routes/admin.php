<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\FoodController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Auth\AdminAuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    // Admin Auth Routes
    Route::middleware('guest:admin')->group(function () {
        Route::get('login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('login', [AdminAuthController::class, 'login'])->name('login.submit');
        Route::get('forgot-password', [AdminAuthController::class, 'showForgotPasswordForm'])->name('password.request');
        Route::post('forgot-password', [AdminAuthController::class, 'forgotPassword'])->name('password.email');
    });

    // Logout Route
    Route::post('logout', [AdminAuthController::class, 'logout'])
        ->name('logout')
        ->middleware('auth:admin');

    // Admin Protected Routes
    Route::middleware(['auth:admin'])->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Bookings Management
    Route::prefix('bookings')->name('bookings.')->group(function () {
        Route::get('/', [BookingController::class, 'index'])->name('index');
        Route::get('/create', [BookingController::class, 'create'])->name('create');
        Route::post('/', [BookingController::class, 'store'])->name('store');
        Route::get('/{booking}', [BookingController::class, 'show'])->name('show');
        Route::put('/{booking}', [BookingController::class, 'update'])->name('update');
        Route::delete('/{booking}', [BookingController::class, 'destroy'])->name('destroy');
        Route::post('/{booking}/update-status', [BookingController::class, 'updateStatus'])->name('update-status');
        Route::get('/{booking}/quotation', [BookingController::class, 'showQuotation'])->name('quotation');
        Route::get('/{booking}/quotation/download', [BookingController::class, 'downloadQuotation'])->name('quotation.download');
        Route::post('/{booking}/update-entry-fee', [BookingController::class, 'updateEntryFee'])->name('update-entry-fee');
        Route::post('/{booking}/update-company-info', [BookingController::class, 'updateCompanyInfo'])->name('update-company-info');
    });

    // Activities Management
    Route::resource('activities', ActivityController::class);
    Route::post('activities/{activity}/toggle-status', [ActivityController::class, 'toggleStatus'])
        ->name('activities.toggle-status');

    // Foods Management
    Route::resource('foods', FoodController::class);

    // Gallery Management
Route::prefix('gallery')->name('gallery.')->group(function () {
    Route::get('/', [GalleryController::class, 'index'])->name('index');
    Route::get('/upload', [GalleryController::class, 'upload'])->name('upload');
    Route::post('/', [GalleryController::class, 'store'])->name('store');
    Route::get('/{gallery}/edit', [GalleryController::class, 'edit'])->name('edit');
    Route::put('/{gallery}', [GalleryController::class, 'update'])->name('update');
    Route::delete('/{gallery}/images/{index}', [GalleryController::class, 'deleteImage'])->name('delete-image');
    Route::post('/update-order', [GalleryController::class, 'updateOrder'])->name('update-order');
    Route::delete('/{gallery}', [GalleryController::class, 'destroy'])->name('destroy');
});

    // About Management
    Route::get('about', [AboutController::class, 'index'])->name('about.index');
    Route::post('about', [AboutController::class, 'update'])->name('about.update');

    // News Management
    Route::resource('news', NewsController::class);
    Route::delete('news/{news}/image/{image}', [NewsController::class, 'deleteImage'])
        ->name('news.image.delete');

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('bookings', [ReportController::class, 'bookings'])->name('bookings');
        Route::get('bookings/export', [ReportController::class, 'exportBookings'])
            ->name('bookings.export');
        Route::get('daily', [ReportController::class, 'daily'])->name('daily');
        Route::get('monthly', [ReportController::class, 'monthly'])->name('monthly');
        Route::get('yearly', [ReportController::class, 'yearly'])->name('yearly');
        Route::post('export', [ReportController::class, 'export'])->name('export');
    });

    // Users Management
        Route::resource('users', UserController::class);
        Route::post('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
            ->name('users.toggle-status');
    });
});