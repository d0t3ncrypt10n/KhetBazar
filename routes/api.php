<?php

use App\Http\Controllers\ListingController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DisputeController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\MarketRateController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['api.rate'])->group(function () {

    /*
    |----------------------------------------------------------------------
    | Public Endpoints
    |----------------------------------------------------------------------
    */
    Route::get('/listings', [ListingController::class, 'index'])->name('api.listings.index');
    Route::get('/search', [ListingController::class, 'search'])->name('api.search');
    Route::get('/listings/{product}', [ListingController::class, 'show'])->name('api.listings.show');
    Route::get('/market-rates', [MarketRateController::class, 'index'])->name('api.market-rates');

    /*
    |----------------------------------------------------------------------
    | Authenticated Endpoints
    |----------------------------------------------------------------------
    */
    Route::middleware(['auth'])->group(function () {

        // Notifications (any auth user)
        Route::get('/notifications', [NotificationController::class, 'index'])->name('api.notifications.index');
        Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('api.notifications.read');

        // Orders — view detail (owner)
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('api.orders.show');

        // Reviews (auth, delivered order only)
        Route::post('/reviews', [ReviewController::class, 'store'])->name('api.reviews.store');

        /*
        |------------------------------------------------------------------
        | Buyer Endpoints
        |------------------------------------------------------------------
        */
        Route::middleware(['role:buyer'])->group(function () {
            Route::post('/orders', [OrderController::class, 'store'])->name('api.orders.store');
            Route::patch('/orders/{order}/delivered', [OrderController::class, 'confirmDelivery'])->name('api.orders.delivered');
            Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('api.orders.cancel');
            Route::post('/payments/submit-reference', [PaymentController::class, 'submitReference'])->name('api.payments.submit-reference');
            Route::post('/disputes', [DisputeController::class, 'store'])->name('api.disputes.store');
        });

        /*
        |------------------------------------------------------------------
        | Farmer Endpoints (verified)
        |------------------------------------------------------------------
        */
        Route::middleware(['role:farmer', 'verified.farmer'])->group(function () {
            Route::post('/listings', [ListingController::class, 'store'])->name('api.listings.store');
            Route::put('/listings/{product}', [ListingController::class, 'update'])->name('api.listings.update');
            Route::delete('/listings/{product}', [ListingController::class, 'destroy'])->name('api.listings.destroy');
            Route::patch('/orders/{order}/accept', [OrderController::class, 'accept'])->name('api.orders.accept');
            Route::patch('/orders/{order}/packed', [OrderController::class, 'markPacked'])->name('api.orders.packed');
            Route::patch('/orders/{order}/in-transit', [OrderController::class, 'markInTransit'])->name('api.orders.in-transit');
            Route::patch('/payments/{payment}/confirm', [PaymentController::class, 'confirm'])->name('api.payments.confirm');
        });

        // Farmer can also cancel orders
        Route::middleware(['role:farmer'])->group(function () {
            Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('api.orders.cancel');
        });

        /*
        |------------------------------------------------------------------
        | Admin Endpoints
        |------------------------------------------------------------------
        */
        Route::middleware(['role:admin'])->group(function () {
            Route::get('/disputes/{dispute}', [DisputeController::class, 'show'])->name('api.disputes.show');
            Route::patch('/disputes/{dispute}', [DisputeController::class, 'update'])->name('api.disputes.update');
        });
    });
});
