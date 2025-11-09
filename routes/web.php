<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\FoodController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\AuthController;

// LINE Webhook Routes (public endpoints - must be outside middleware groups)
Route::post('/line/webhook', [\App\Http\Controllers\Frontend\LineWebhookController::class, 'webhook'])
    ->name('line.webhook');
Route::post('/line/webhook-test', [\App\Http\Controllers\Frontend\LineWebhookTestController::class, 'webhook'])
    ->name('line.webhook.test');

// Test route for debugging
Route::get('/test-db', function () {
    return view('test-db');
})->name('test.db');

// Frontend Routes
Route::middleware(['web'])->group(function () {
    // News Routes (publicly accessible)
    Route::get('/news', [\App\Http\Controllers\Frontend\NewsController::class, 'index'])->name('news.index');
    Route::get('/news/{news}', [\App\Http\Controllers\Frontend\NewsController::class, 'show'])->name('news.show');

    // Root route ไปหน้า home
    Route::get('/', [HomeController::class, 'index'])->name('home.root');
    
    // Public routes (no auth required)
    Route::middleware(['guest'])->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.login');
        Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');
    });

    // Routes ที่เข้าได้ทั้ง guest และ auth (ดูข้อมูลได้โดยไม่ต้อง login)
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    
    // About Routes - เข้าดูได้โดยไม่ต้อง login
    Route::get('/about', [\App\Http\Controllers\Frontend\AboutController::class, 'index'])->name('about.index');
    Route::get('/contact', [\App\Http\Controllers\Frontend\AboutController::class, 'contact'])->name('about.contact');
    
    // Activity Routes - เข้าดูได้โดยไม่ต้อง login
    Route::prefix('activities')->name('activities.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Frontend\ActivityController::class, 'index'])->name('index');
        Route::get('/featured', [\App\Http\Controllers\Frontend\ActivityController::class, 'featured'])->name('featured');
        Route::get('/{activity}', [\App\Http\Controllers\Frontend\ActivityController::class, 'show'])->name('show');
    });
    
    // Food Routes - เข้าดูได้โดยไม่ต้อง login
    Route::resource('foods', \App\Http\Controllers\Frontend\FoodController::class)->only(['index', 'show']);
    
    // Protected routes (auth required) - ต้อง login ก่อน
    Route::middleware(['auth'])->group(function () {
        Route::get('/gallery', [HomeController::class, 'gallery'])->name('gallery');
        Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

        // Contact form submission - ต้อง login ก่อนส่งฟอร์ม
        Route::post('/contact', [\App\Http\Controllers\Frontend\AboutController::class, 'sendContact'])->name('contact.send');
        Route::post('/contact', [\App\Http\Controllers\Frontend\AboutController::class, 'sendContact'])->name('contact.send');
        
        // Profile Routes
        Route::get('/profile', [\App\Http\Controllers\Frontend\ProfileController::class, 'show'])->name('profile.show');
        Route::get('/profile/edit', [\App\Http\Controllers\Frontend\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [\App\Http\Controllers\Frontend\ProfileController::class, 'update'])->name('profile.update');

        // LINE Login Routes
        Route::get('/line/connect', [\App\Http\Controllers\Frontend\LineController::class, 'connect'])->name('line.connect');
        Route::get('/line/callback', [\App\Http\Controllers\Frontend\LineController::class, 'callback'])->name('line.callback');
        Route::post('/line/disconnect', [\App\Http\Controllers\Frontend\LineController::class, 'disconnect'])->name('line.disconnect');

        Route::get('/profile/booking-history', [\App\Http\Controllers\Frontend\ProfileController::class, 'bookingHistory'])
            ->name('profile.booking-history');
            
        // Booking Routes - ต้อง login ก่อน
        Route::post('/bookings/add-activity', [\App\Http\Controllers\Frontend\BookingController::class, 'addActivity'])
            ->name('bookings.addActivity');
        Route::post('/bookings/remove-activity/{activityId}', [\App\Http\Controllers\Frontend\BookingController::class, 'removeActivity'])
            ->name('bookings.removeActivity');
            
        // Booking Routes - ต้อง login ก่อน
        Route::prefix('bookings')->name('bookings.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Frontend\BookingController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Frontend\BookingController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Frontend\BookingController::class, 'store'])->name('store');
            Route::get('/{booking}', [\App\Http\Controllers\Frontend\BookingController::class, 'show'])->name('show');
            Route::put('/{booking}', [\App\Http\Controllers\Frontend\BookingController::class, 'update'])->name('update');
            Route::delete('/{booking}', [\App\Http\Controllers\Frontend\BookingController::class, 'destroy'])->name('destroy');
            Route::post('/add-activity', [\App\Http\Controllers\Frontend\BookingController::class, 'addActivity'])->name('add-activity');
            Route::delete('/remove-activity/{activity}', [\App\Http\Controllers\Frontend\BookingController::class, 'removeActivity'])->name('remove-activity');
            
            // API Routes for dropdowns
            Route::get('/api/districts', [\App\Http\Controllers\Frontend\BookingController::class, 'getDistricts'])->name('api.districts');
            Route::get('/api/subdistricts', [\App\Http\Controllers\Frontend\BookingController::class, 'getSubDistricts'])->name('api.subdistricts');
            Route::get('/api/grade-levels', [\App\Http\Controllers\Frontend\BookingController::class, 'getGradeLevels'])->name('api.grade-levels');
            Route::post('/{booking}/cancel', [\App\Http\Controllers\Frontend\BookingController::class, 'cancel'])->name('cancel');

            // New API Routes for foods and activities management
            Route::post('/add-food', [\App\Http\Controllers\Frontend\BookingController::class, 'addFood'])->name('add-food');
            Route::post('/remove-food/{id}', [\App\Http\Controllers\Frontend\BookingController::class, 'removeFood'])->name('remove-food');
            Route::post('/update-food-quantity', [\App\Http\Controllers\Frontend\BookingController::class, 'updateFoodQuantity'])->name('update-food-quantity');
            Route::post('/update-activity-participants', [\App\Http\Controllers\Frontend\BookingController::class, 'updateActivityParticipants'])->name('update-activity-participants');
            Route::put('/{booking}', [\App\Http\Controllers\Frontend\BookingController::class, 'update'])->name('update');
        });
    });
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function() {
    // Guest routes (login, etc.)
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
        Route::get('/forgot-password', [AdminAuthController::class, 'showForgotPasswordForm'])->name('password.request');
        Route::post('/forgot-password', [AdminAuthController::class, 'forgotPassword'])->name('password.email');
    });

    // Protected routes
    Route::middleware(['auth:admin'])->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::match(['get', 'post'], '/logout', [AdminAuthController::class, 'logout'])->name('logout');

        // Bookings Management
        Route::resource('bookings', BookingController::class);
        Route::get('bookings/stats', [BookingController::class, 'stats'])->name('bookings.stats');
        Route::post('bookings/{booking}/update-status', [BookingController::class, 'updateStatus'])
            ->name('bookings.update-status');
        Route::get('bookings/{booking}/quotation', [BookingController::class, 'showQuotation'])
            ->name('bookings.quotation');
        Route::get('bookings/{booking}/quotation/download', [BookingController::class, 'downloadQuotation'])
            ->name('bookings.quotation.download');
        Route::post('bookings/{booking}/update-entry-fee', [BookingController::class, 'updateEntryFee'])
            ->name('bookings.update-entry-fee');
        Route::post('bookings/{booking}/update-company-info', [BookingController::class, 'updateCompanyInfo'])
            ->name('bookings.update-company-info');

        // Activities Management
        Route::resource('activities', ActivityController::class);
        Route::post('activities/{activity}/toggle-status', [ActivityController::class, 'toggleStatus'])
            ->name('activities.toggle-status');
        Route::delete('activities/{activity}/images/{image}', [ActivityController::class, 'deleteImage'])
            ->name('activities.delete-image');
        Route::post('activities/{activity}/toggle-featured', [ActivityController::class, 'toggleFeatured'])
            ->name('activities.toggle-featured');

        // Foods Management
        Route::resource('foods', FoodController::class);
        Route::post('foods/{food}/toggle-status', [FoodController::class, 'toggleStatus'])->name('foods.toggle-status');
        Route::post('foods/{food}/toggle-recommended', [FoodController::class, 'toggleRecommended'])->name('foods.toggle-recommended');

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
        Route::get('about', [\App\Http\Controllers\Admin\AboutController::class, 'index'])->name('about.index');
        Route::post('about', [\App\Http\Controllers\Admin\AboutController::class, 'update'])->name('about.update');

        // News Management
        Route::resource('news', NewsController::class);
        Route::delete('news/{news}/images/{image_id}', [NewsController::class, 'deleteImage'])->name('news.image.delete');

        // Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::get('/bookings', [ReportController::class, 'bookings'])->name('bookings');
            Route::get('/bookings/export', [ReportController::class, 'exportBookings'])
                ->name('bookings.export');
            Route::get('/daily', [ReportController::class, 'daily'])->name('daily');
            Route::get('/monthly', [ReportController::class, 'monthly'])->name('monthly');
            Route::get('/yearly', [ReportController::class, 'yearly'])->name('yearly');
            Route::post('/export', [ReportController::class, 'export'])->name('export');
        });

        // Users Management
        Route::resource('users', UserController::class);
        Route::post('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
            ->name('users.toggle-status');
    });
});
