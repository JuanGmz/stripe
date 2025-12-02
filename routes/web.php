<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StripeController;
use Illuminate\Support\Facades\Route;
use Stripe\PaymentIntent;
use Stripe\Stripe;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rutas Stripe

Route::get('/checkout', [StripeController::class, 'checkout']);
Route::post('/checkout/session', [StripeController::class, 'createSession']);
Route::get('/success', function () {
    return 'Pago exitoso';
});
Route::get('/cancel', function () {
    return 'Pago cancelado';
});

Route::get('/payment', function () {
    Stripe::setApiKey(env('STRIPE_SECRET'));

    $intent = PaymentIntent::create([
        'amount' => 20000,
        'currency' => 'mxn',
        'automatic_payment_methods' => [
            'enabled' => true,
        ],
    ]);

    return view('payment', [
        'clientSecret' => $intent->client_secret
    ]);
});

require __DIR__ . '/auth.php';