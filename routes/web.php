<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PrivacyController;
use App\Http\Controllers\PaymentController;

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

//dashboard route
//Route::get('dashboard', [LoginController::class, 'index'])->name('dashboard');

//home route
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('welcome');


//filter routes
Route::get('/descending-order-houses-price', [App\Http\Controllers\HomeController::class, 'highToLow'])->name('highToLow');
Route::get('/ascending-order-houses-price', [App\Http\Controllers\HomeController::class, 'lowToHigh'])->name('lowToHigh');

Route::get('/search-result', [App\Http\Controllers\HomeController::class, 'search'])->name('search');
Route::get('/search-result-by-range', [App\Http\Controllers\HomeController::class, 'searchByRange'])->name('searchByRange');

Route::get('/houses/details/{id}', [App\Http\Controllers\HomeController::class, 'details'])->name('house.details');
Route::get('/all-available/houses', [App\Http\Controllers\HomeController::class, 'allHouses'])->name('house.all');
Route::get('/available-houses/area/{id}', [App\Http\Controllers\HomeController::class, 'areaWiseShow'])->name('available.area.house');

Route::post('/house-booking/id/{id}', [App\Http\Controllers\HomeController::class, 'booking'])->name('booking');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('auth/google', [App\Http\Controllers\Auth\GoogleController::class, 'redirectToGoogle']);

Route::get('auth/google/callback', [App\Http\Controllers\Auth\GoogleController::class, 'handleGoogleCallback']);

//admin

Route::group(['as' => 'admin.', 'prefix' => 'admin', 'middleware' => ['auth', 'admin']],
    function () {
        Route::get('dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::resource('area', App\Http\Controllers\Admin\AreaController::class);
        Route::resource('house', App\Http\Controllers\Admin\HouseController::class);
        Route::get('manage-landlord', [App\Http\Controllers\Admin\HouseController::class, 'manageLandlord'])->name('manage.landlord');
        Route::delete('manage-landlord/destroy/{id}', [App\Http\Controllers\Admin\HouseController::class, 'removeLandlord'])->name('remove.landlord');

        Route::get('manage-renter', [App\Http\Controllers\Admin\HouseController::class, 'manageRenter'])->name('manage.renter');
        Route::delete('manage-renter/destroy/{id}', [App\Http\Controllers\Admin\HouseController::class, 'removeRenter'])->name('remove.renter');

        Route::get('profile-info', [App\Http\Controllers\Admin\SettingsController::class, 'showProfile'])->name('profile.show');
        Route::get('profile-info/edit/{id}', [App\Http\Controllers\Admin\SettingsController::class, 'editProfile'])->name('profile.edit');
        Route::post('profile-info/update/', [App\Http\Controllers\Admin\SettingsController::class, 'updateProfile'])->name('profile.update');

        Route::get('booked-houses-list', [App\Http\Controllers\Admin\BookingController::class, 'bookedList'])->name('booked.list');
        Route::get('pending-booking-requests', [App\Http\Controllers\Admin\BookingController::class, 'pendingList'])->name('pending.bookings');
        Route::get('booked-houses-history', [App\Http\Controllers\Admin\BookingController::class, 'historyList'])->name('history.list');
        Route::delete('remove-booking/{id}', [App\Http\Controllers\Admin\BookingController::class, 'removeBooking'])->name('remove.book');

        Route::get('help-requests', [App\Http\Controllers\Admin\HelpController::class, 'index'])->name('help.index');
        Route::get('help-requests/{id}', [App\Http\Controllers\Admin\HelpController::class, 'show'])->name('help.show');
        Route::post('help-requests/{id}/reply', [App\Http\Controllers\Admin\HelpController::class, 'reply'])->name('help.reply');
        Route::post('help-requests/{id}/update-status', [App\Http\Controllers\Admin\HelpController::class, 'updateStatus'])->name('help.updateStatus');
        Route::delete('help-requests/{id}', [App\Http\Controllers\Admin\HelpController::class, 'destroy'])->name('help.destroy');

    });

//landlord

Route::group(['as' => 'landlord.', 'prefix' => 'landlord', 'middleware' => ['auth', 'landlord']],
    function () {
        Route::get('dashboard', [App\Http\Controllers\Landlord\DashboardController::class, 'index'])->name('dashboard');
        Route::resource('area', App\Http\Controllers\Landlord\AreaController::class);
        Route::resource('house', App\Http\Controllers\Landlord\HouseController::class);
        Route::get('house/switch-status/{id}', [App\Http\Controllers\Landlord\HouseController::class, 'switch'])->name('house.status');

        Route::get('booking-request-list', [App\Http\Controllers\Landlord\BookingController::class, 'bookingRequestListForLandlord'])->name('bookingRequestList');
        Route::post('booking-request/accept/{id}', [App\Http\Controllers\Landlord\BookingController::class, 'bookingRequestAccept'])->name('request.accept');
        Route::post('booking-request/reject/{id}', [App\Http\Controllers\Landlord\BookingController::class, 'bookingRequestReject'])->name('request.reject');
        Route::get('booking/history', [App\Http\Controllers\Landlord\BookingController::class, 'bookingHistory'])->name('history');
        Route::get('booked/currently/renter', [App\Http\Controllers\Landlord\BookingController::class, 'currentlyStaying'])->name('currently.staying');
        Route::post('renter/leave/{id}', [App\Http\Controllers\Landlord\BookingController::class, 'leaveRenter'])->name('leave.renter');

        Route::get('profile-info', [App\Http\Controllers\Landlord\SettingsController::class, 'showProfile'])->name('profile.show');
        Route::get('profile-info/edit/{id}', [App\Http\Controllers\Landlord\SettingsController::class, 'editProfile'])->name('profile.edit');
        Route::post('profile-info/update/', [App\Http\Controllers\Landlord\SettingsController::class, 'updateProfile'])->name('profile.update');

    
        /**
         *    Landlord Payment Routes
         *    naa diri ang route for payment sang Landlord
         *    
         */
        Route::resource('payment', App\Http\Controllers\Landlord\PaymentController::class);
        Route::get('payment-info', [App\Http\Controllers\Landlord\SettingsController::class, 'showPayment'])->name('payment.show');

        Route::get('help-requests', [App\Http\Controllers\Landlord\HelpController::class, 'index'])->name('help.index');
        Route::get('help-requests/{id}', [App\Http\Controllers\Landlord\HelpController::class, 'show'])->name('help.show');
        Route::post('help-requests/{id}/reply', [App\Http\Controllers\Landlord\HelpController::class, 'reply'])->name('help.reply');
        Route::post('help-requests/{id}/update-status', [App\Http\Controllers\Landlord\HelpController::class, 'updateStatus'])->name('help.updateStatus');
        Route::delete('help-requests/{id}', [App\Http\Controllers\Landlord\HelpController::class, 'destroy'])->name('help.destroy');
    });

//renter

Route::group(['as' => 'renter.', 'prefix' => 'renter', 'middleware' => ['auth', 'renter']],
    function () {
        Route::get('dashboard', [App\Http\Controllers\Renter\DashboardController::class, 'index'])->name('dashboard');

        Route::get('areas', [App\Http\Controllers\Renter\DashboardController::class, 'areas'])->name('areas');

        Route::get('houses', [App\Http\Controllers\Renter\DashboardController::class, 'allHouses'])->name('allHouses');
        Route::get('house/details/{id}', [App\Http\Controllers\Renter\DashboardController::class, 'housesDetails'])->name('houses.details');

        Route::get('profile-info', [App\Http\Controllers\Renter\SettingsController::class, 'showProfile'])->name('profile.show');
        Route::get('profile-info/edit/{id}', [App\Http\Controllers\Renter\SettingsController::class, 'editProfile'])->name('profile.edit');
        Route::post('profile-info/update/', [App\Http\Controllers\Renter\SettingsController::class, 'updateProfile'])->name('profile.update');

        Route::get('booking/history', [App\Http\Controllers\Renter\DashboardController::class, 'bookingHistory'])->name('booking.history');
        Route::get('pending/booking', [App\Http\Controllers\Renter\DashboardController::class, 'bookingPending'])->name('booking.pending');
        Route::post('pending/booking/cancel/{id}', [App\Http\Controllers\Renter\DashboardController::class, 'cancelBookingRequest'])->name('cancel.booking.request');

        Route::get('payment', [App\Http\Controllers\Renter\DashboardController::class, 'paymentIndex'])->name('payment.index');
        Route::get('payment/{payment}', [App\Http\Controllers\Renter\DashboardController::class, 'paymentShow'])->name('payment.show');
        Route::post('payment/{payment}/upload-receipt', [App\Http\Controllers\PaymentController::class, 'uploadReceipt'])->name('payment.uploadReceipt');


        Route::post('review', [App\Http\Controllers\Renter\DashboardController::class, 'review'])->name('review');
        Route::get('review-edit/{id}', [App\Http\Controllers\Renter\DashboardController::class, 'reviewEdit'])->name('review.edit');
        Route::post('review-update/{id}', [App\Http\Controllers\Renter\DashboardController::class, 'reviewUpdate'])->name('review.update');

        Route::get('help', [App\Http\Controllers\Renter\DashboardController::class, 'help'])->name('help');
        Route::post('help/submit', [App\Http\Controllers\Renter\DashboardController::class, 'submitHelpRequest'])->name('help.submit');
        
        Route::post('/privacy/accept', [PrivacyController::class, 'accept'])->name('privacy.accept')->middleware('auth');
    });

    
