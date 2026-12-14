<?php
use Illuminate\Support\Facades\Route;

Auth::routes([
    'verify' => true,
    'register' => true
]);

Route::domain(parse_url(env('APP_URL'), PHP_URL_HOST))->group(function () {
    // Route::get('login',function(){
    //     return view('auth.v3.auth');
    // })->name('login');
    Route::controller(App\Http\Controllers\V3\FrontendController::class)->group(function () {
        Route::get('/', 'index')->name('frontend.index');
        Route::get('tentang-kami', 'tentangKami')->name('frontend.tentangKami');
        Route::get('kontak-kami', 'kontak')->name('frontend.kontak');
        Route::prefix('trip')->group(function(){
            Route::get('/', 'paketWisata')->name('frontend.paketWisata');
            Route::get('{id}', 'detail')->name('frontend.detail');
        });
    });
    
    // Route::group(['prefix' => 'admin', 'name' => 'admin.', 'middleware' => 'auth'], function () {
    Route::prefix('admin')
        ->name('admin.')
        ->middleware(['auth'])
        ->group(function () {
            
        Route::controller(App\Http\Controllers\V3\Admin\DashboardController::class)->group(function () {
            Route::prefix('dashboard')->group(function () {
                Route::get('/', 'index')->name('dashboard');
            })->middleware('verified');
        });

        Route::resource('destinations', App\Http\Controllers\V3\Admin\DestinationController::class)->scoped([
            'destination' => 'slug',
        ])->middleware('verified');

        Route::patch('destinations/{destination}/toggle-status', [App\Http\Controllers\V3\Admin\DestinationController::class, 'toggleStatus'])
        ->name('destinations.toggle-status')->middleware('verified');

        Route::resource('tour-packages', App\Http\Controllers\V3\Admin\TourPackageController::class)
            ->except(['create', 'edit', 'show'])
            ->parameters([
                'tour-packages' => 'tourPackage',
            ])->middleware('verified');

        Route::resource('bookings', App\Http\Controllers\V3\Admin\BookingController::class)->middleware('verified');

        Route::post(
            'bookings/{booking}/payments',
            [App\Http\Controllers\V3\Admin\BookingController::class, 'storePayment']
        )->name('bookings.payments.store')->middleware('verified');

        Route::post(
            'bookings/{booking}/payments/{payment}/verify',
            [App\Http\Controllers\V3\Admin\BookingController::class, 'verifyPayment']
        )->name('bookings.payments.verify')->middleware('verified');

        // Toggle Popular
        Route::patch(
            'tour-packages/{tourPackage}/toggle-popular',
            [App\Http\Controllers\V3\Admin\TourPackageController::class, 'togglePopular']
        )->name('tour-packages.toggle-popular')->middleware('verified');

        // Update Status
        Route::patch(
            'tour-packages/{tourPackage}/status',
            [App\Http\Controllers\V3\Admin\TourPackageController::class, 'updateStatus']
        )->name('tour-packages.update-status')->middleware('verified');
    });

    Route::prefix('b')
        ->name('users.')
        ->middleware(['auth', 'throttle:10,1'])
        ->group(function () {
        Route::controller(App\Http\Controllers\V3\Users\DashboardController::class)->group(function () {
            Route::prefix('dashboard')->group(function () {
                Route::get('/', 'index')->name('b.home');
            });
        })->middleware('verified');
        Route::resource('bookings', App\Http\Controllers\V3\Users\BookingController::class)->middleware('verified');
        Route::post(
            'bookings/{booking}/payments',
            [App\Http\Controllers\V3\Users\BookingController::class, 'storePayment']
        )->name('bookings.payments.store')->middleware('verified');

        Route::post(
            'bookings/{booking}/payments/{payment}/verify',
            [App\Http\Controllers\V3\Users\BookingController::class, 'verifyPayment']
        )->name('bookings.payments.verify')->middleware('verified');

        // Toggle Popular
        Route::patch(
            'tour-packages/{tourPackage}/toggle-popular',
            [App\Http\Controllers\V3\Users\TourPackageController::class, 'togglePopular']
        )->name('tour-packages.toggle-popular')->middleware('verified');

        // Update Status
        Route::patch(
            'tour-packages/{tourPackage}/status',
            [App\Http\Controllers\V3\Users\TourPackageController::class, 'updateStatus']
        )->name('tour-packages.update-status')->middleware('verified');
    });

    Route::get('/queue', function(){
    });

    // Route::group(['middleware' => 'auth'], function () {
    //     Route::prefix('b')->group(function () {
    //         Route::controller(App\Http\Controllers\V3\Users\DashboardController::class)->group(function () {
    //             Route::prefix('dashboard')->group(function () {
    //                 Route::get('/', 'index')->name('b.home');
    //             });
    //         });
    //         Route::controller(App\Http\Controllers\V3\Users\PaketWisataController::class)->group(function () {
    //             Route::prefix('trips')->group(function () {
    //                 Route::get('/', 'index')->name('b.trip');
    //             });
    //         });
    //     });
    // });

    // // Halaman Publik (Landing Pricelist & Reservasi Wisatawan)
    // Route::get('/', [PricelistController::class, 'index'])->name('pricelist.index');
    // Route::get('/paket/{tourPackage:slug}/detail', [PricelistController::class, 'showDetail'])->name('pricelist.detail');
    // Route::post('/booking', [PricelistController::class, 'storeBooking'])->name('pricelist.booking.store');

    // // Halaman Admin Dashboard (Gunakan middleware 'auth' sesuai sistem login Anda)
    // Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    //     Route::get('/dashboard', [TourPackageController::class, 'index'])->name('dashboard');
    //     Route::resource('packages', TourPackageController::class)->except(['create', 'edit', 'show']);

    //     Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    //     Route::post('/bookings/{booking}/verify-payment', [BookingController::class, 'verifyPayment'])->name('bookings.verify-payment');
    // });

});