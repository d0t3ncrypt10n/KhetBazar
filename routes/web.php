<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\FarmerController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DisputeController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\VerificationController as AdminVerificationController;
use App\Http\Controllers\Admin\MarketRateAdminController;
use App\Http\Controllers\Admin\DisputeController as AdminDisputeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [BuyerController::class, 'home'])->name('home');
Route::get('/listings/{product}', [BuyerController::class, 'listingDetail'])->name('listings.show');
Route::get('/search', [ListingController::class, 'search'])->name('search');

/*
|--------------------------------------------------------------------------
| Auth Dashboard Redirect
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    $user = auth()->user();
    return match ($user->role->value) {
        'admin' => redirect()->route('admin.dashboard'),
        'farmer' => redirect()->route('farmer.dashboard'),
        'buyer' => redirect()->route('buyer.dashboard'),
        default => redirect()->route('home'),
    };
})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile Routes (Breeze)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Buyer Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:buyer'])->prefix('buyer')->group(function () {
    Route::get('/dashboard', [BuyerController::class, 'dashboard'])->name('buyer.dashboard');
    Route::get('/orders', [BuyerController::class, 'orders'])->name('buyer.orders');
    Route::post('/orders', [OrderController::class, 'store'])->name('buyer.orders.store');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/orders/{order}', [BuyerController::class, 'orderDetail'])->name('orders.show');

    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    // Dispute (web)
    Route::post('/disputes', [DisputeController::class, 'store'])->name('disputes.store');

    // Review (web)
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
});

/*
|--------------------------------------------------------------------------
| Farmer Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:farmer'])->prefix('farmer')->group(function () {
    Route::get('/dashboard', [FarmerController::class, 'dashboard'])->name('farmer.dashboard');
    Route::get('/listings', [FarmerController::class, 'listings'])->name('farmer.listings.index');
    Route::get('/orders', [FarmerController::class, 'orders'])->name('farmer.orders');

    // Order actions
    Route::post('/orders/{order}/accept', [OrderController::class, 'accept'])->name('farmer.orders.accept');

    // KYC — does NOT require verified.farmer
    Route::get('/verification', [FarmerController::class, 'verificationForm'])->name('farmer.verification.form');
    Route::post('/verification', [FarmerController::class, 'submitVerification'])->name('farmer.verification.submit');
    Route::get('/verification/status', [FarmerController::class, 'verificationStatus'])->name('farmer.verification.status');
});

// Verified farmer only — listing creation and editing
Route::middleware(['auth', 'role:farmer', 'verified.farmer'])->prefix('farmer')->group(function () {
    Route::get('/listings/create', [FarmerController::class, 'createListing'])->name('farmer.listings.create');
    Route::post('/listings', [ListingController::class, 'store'])->name('farmer.listings.store');
    Route::get('/listings/{product}/edit', [FarmerController::class, 'editListing'])->name('farmer.listings.edit');
    Route::put('/listings/{product}', [ListingController::class, 'update'])->name('farmer.listings.update');
    Route::delete('/listings/{product}', [ListingController::class, 'destroy'])->name('farmer.listings.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Routes — /admin prefix with role:admin middleware
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/verifications', [AdminVerificationController::class, 'index'])->name('admin.verifications.index');
    Route::get('/verifications/{verification}', [AdminVerificationController::class, 'show'])->name('admin.verifications.show');
    Route::patch('/verifications/{verification}', [AdminVerificationController::class, 'update'])->name('admin.verifications.update');

    Route::get('/market-rates', [MarketRateAdminController::class, 'index'])->name('admin.market-rates.index');
    Route::post('/market-rates', [MarketRateAdminController::class, 'store'])->name('admin.market-rates.store');

    Route::get('/disputes', [AdminDisputeController::class, 'index'])->name('admin.disputes.index');
});

require __DIR__.'/auth.php';
