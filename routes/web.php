<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PickupController;
use App\Http\Controllers\CourierController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PacketDetailController;
use App\Http\Controllers\PaymentDetailController;
use App\Http\Controllers\Admin\ShippingController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CourierProfileController;

/*
|--------------------------------------------------------------------------
| PUBLIC LANDING PAGE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('landingpage'); // ✅ Halaman landing sebagai root
})->name('landing');

Route::get('/admin-login', [RegisteredUserController::class, 'createAdmin'])->name('register.adminCourier');
Route::get('/register-user', [RegisteredUserController::class, 'createUser'])->name('register.user');



/*
|--------------------------------------------------------------------------
| ADMIN Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', fn() => view('admin.main'))->name('admin.dashboard');
    Route::get('/admin/register-courier', [CourierController::class, 'registeredCouriers'])->name('admin.register-courier');
    Route::post('/admin/register-courier', [CourierProfileController::class, 'store'])->name('admin.store-courier');
    Route::get('/admin/shipping', [ShippingController::class, 'index'])->name('admin.shipping');

    Route::get('/admin/profile', [AdminProfileController::class, 'edit'])->name('admin.profile.edit');
    Route::post('/admin/profile', [AdminProfileController::class, 'update'])->name('admin.profile.update');
    Route::put('/admin/update-courier/{id}', [ShippingController::class, 'updateCourier'])->name('admin.updateCourier');
    // Edit & Delete Courier
    Route::get('/admin/courier/{id}/edit', [CourierController::class, 'editCourier'])->name('admin.courier.edit');
    Route::delete('/admin/courier/{id}', [CourierController::class, 'deleteCourier'])->name('admin.courier.delete');
    Route::put('/admin/courier/update/{id}', [CourierController::class, 'updateCourier'])->name('admin.updateCourier');
    Route::put('/admin/courier/update/{id}', [CourierProfileController::class, 'updateCourierWithErrorHandling'])->name('admin.courier.update');

});

/*
|--------------------------------------------------------------------------
| COURIER Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:courier'])->group(function () {
    Route::get('/courier', fn() => view('courier.main'))->name('courier.dashboard');
    Route::get('/courier/shipping', [CourierController::class, 'index'])->name('courier.dashboard');
    Route::post('/pickup/{id}/status', [PickupController::class, 'updateStatus'])->name('pickup.updateStatus');

    Route::get('/courier/profile', [CourierProfileController::class, 'edit'])->name('courier.profile.edit');
    Route::post('/courier/profile', [CourierProfileController::class, 'update'])->name('courier.profile.update');
});

/*
|--------------------------------------------------------------------------
| USER Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:user'])->group(function () {

    Route::get('/home', fn() => view('home'));

    Route::get('/pickup', [PickupController::class, 'index'])->name('pickup.index');
    Route::post('/pickup', [PickupController::class, 'store'])->name('pickup.store');
    Route::post('/pickup/reset', function () {
        session()->forget('pickup_id');
        return redirect('/pickup');
    })->name('pickup.reset');
    Route::get('/pickup/status/get/{id}', [PickupController::class, 'getStatus']);

    Route::get('/packetdetail', fn() => view('layouts.packetdetail'))->name('packetdetail.index');
    Route::post('/packetdetail', [PacketDetailController::class, 'store'])->name('packetdetail.store');
    Route::post('/packetdetail/reset', [PacketDetailController::class, 'reset'])->name('packetdetail.reset');

    Route::get('/payment', [PaymentController::class, 'index'])->name('payment.index');
    Route::post('/payment', [PaymentController::class, 'store'])->name('payment.store');
    Route::patch('/payment/{id}/confirm', [PaymentController::class, 'confirm'])->name('payment.confirm');
    Route::get('/paymentdetail', [PaymentDetailController::class, 'index'])->name('paymentdetail.index');

    Route::get('/order-detail', [PickupController::class, 'orderDetail'])->name('orderdetail');

    Route::get('/account', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/account', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/account', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
