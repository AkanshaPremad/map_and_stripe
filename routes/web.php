<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PlaceController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\StripePaymentController;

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
     Route::get('/map', [MapController::class, 'index'])->name('map');  // openstreetmap + leaflet.js

//      Route::get('/map', [MapController::class, 'index'])->name('map');
//     Route::get('/map/search', [MapController::class, 'search'])->name('map.search');


 Route::controller(StripePaymentController::class)->group(function(){
    Route::get('/stripe', 'index')->name('stripe');
    Route::get('/stripe/checkout', 'stripeCheckout')->name('stripe.chechout');
    Route::get('/stripe/checkout/success', 'stripeCheckoutSuccess')->name('stripe.checkout.success');
 });
});
Route::middleware('auth:sanctum')->post('/place/save', [PlaceController::class, 'store']);
require __DIR__.'/auth.php';
