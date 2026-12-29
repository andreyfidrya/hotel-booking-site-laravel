<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\HouseController;
use App\Http\Controllers\Admin\HousetypeController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\SearchController as AdminSearchController;
use App\Http\Controllers\Admin\SaunaBookingController;
use Illuminate\Support\Facades\Route; 

Route::get('/', [HomeController::class, 'index'])->name('home.index');

Route::get('/houses', [HomeController::class, 'houses']);

Route::get('/booking/{house}', [BookingController::class, 'index'])
    ->whereNumber('house')
    ->name('booking.index');

Route::post('/booking', [BookingController::class, 'store'])
    ->name('booking.store');

Route::get('/booking/success/{booking}', [BookingController::class, 'success'])
    ->name('booking.success');

Route::post('/booking/calculate', [BookingController::class, 'calculatePrice'])->name('booking.calculate');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');    
});

Route::prefix('admin-panel')->name('admin.')->middleware(['auth', 'admin'])->group(function() {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');    
    
    Route::resource('houses', HouseController::class);
    
    Route::resource('facilities', FacilityController::class);
    
    Route::resource('housetypes', HousetypeController::class);

    Route::get('/bookings/search/', [ AdminBookingController::class, 'search' ])->name('bookings.search');

    Route::get('/bookings/create/{house}', [AdminBookingController::class, 'create'])->name('bookings.create-house');
    
    Route::resource('bookings', AdminBookingController::class);

    Route::put('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.update-status');
    
    Route::post('/bookings/create/booking/calculate', [AdminBookingController::class, 'calculatePrice'])->name('booking.calculate'); 
    
    Route::get('/autocomplete', [AdminSearchController::class, 'autocomplete'])->name('autocomplete');

    Route::get('/sauna-bookings/search', [AdminSearchController::class, 'saunaBookings'])->name('sauna-bookings.search');

    Route::get('/sauna-bookings/availability',[SaunaBookingController::class, 'availability'])->name('sauna-bookings.availability');
    
    Route::resource('sauna-bookings', SaunaBookingController::class);   
    
    
});

require __DIR__.'/auth.php';
