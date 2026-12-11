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
            });
        });

        Route::resource('destinations', App\Http\Controllers\V3\Admin\DestinationController::class)->scoped([
            'destination' => 'slug',
        ]);

        Route::patch('destinations/{destination}/toggle-status', [App\Http\Controllers\V3\Admin\DestinationController::class, 'toggleStatus'])
        ->name('destinations.toggle-status');

        Route::resource('tour-packages', App\Http\Controllers\V3\Admin\TourPackageController::class)
            ->except(['create', 'edit', 'show'])
            ->parameters([
                'tour-packages' => 'tourPackage',
            ]);

        Route::resource('bookings', App\Http\Controllers\V3\Admin\BookingController::class);

        Route::post(
            'bookings/{booking}/payments',
            [App\Http\Controllers\V3\Admin\BookingController::class, 'storePayment']
        )->name('bookings.payments.store');

        Route::post(
            'bookings/{booking}/payments/{payment}/verify',
            [App\Http\Controllers\V3\Admin\BookingController::class, 'verifyPayment']
        )->name('bookings.payments.verify');

        // Toggle Popular
        Route::patch(
            'tour-packages/{tourPackage}/toggle-popular',
            [App\Http\Controllers\V3\Admin\TourPackageController::class, 'togglePopular']
        )->name('tour-packages.toggle-popular');

        // Update Status
        Route::patch(
            'tour-packages/{tourPackage}/status',
            [App\Http\Controllers\V3\Admin\TourPackageController::class, 'updateStatus']
        )->name('tour-packages.update-status');
    });

    Route::prefix('b')
        ->name('users.')
        ->middleware(['auth', 'throttle:10,1'])
        ->group(function () {
        Route::controller(App\Http\Controllers\V3\Users\DashboardController::class)->group(function () {
            Route::prefix('dashboard')->group(function () {
                Route::get('/', 'index')->name('b.home');
            });
        });
        Route::resource('bookings', App\Http\Controllers\V3\Users\BookingController::class);
        Route::post(
            'bookings/{booking}/payments',
            [App\Http\Controllers\V3\Users\BookingController::class, 'storePayment']
        )->name('bookings.payments.store');

        Route::post(
            'bookings/{booking}/payments/{payment}/verify',
            [App\Http\Controllers\V3\Users\BookingController::class, 'verifyPayment']
        )->name('bookings.payments.verify');

        // Toggle Popular
        Route::patch(
            'tour-packages/{tourPackage}/toggle-popular',
            [App\Http\Controllers\V3\Users\TourPackageController::class, 'togglePopular']
        )->name('tour-packages.toggle-popular');

        // Update Status
        Route::patch(
            'tour-packages/{tourPackage}/status',
            [App\Http\Controllers\V3\Users\TourPackageController::class, 'updateStatus']
        )->name('tour-packages.update-status');
    });

    Route::get('payment/{reference}',[App\Http\Controllers\Payment\TripayController::class, 'detailTransaction']);
    Route::get('/queue', function(){
        // menjalankan Job di dalam queue
        // $data = [
        //     'toNumber'          => '082233684670',
        //     'kodeBooking'       => 'INV-20261209114',
        //     'namaPaket'         => 'Open Trip Bromo New Year',
        //     'tanggalTrip'       => '31 Desember 2026',
        //     'jumlahPeserta'     => 15,
        //     'totalTagihan'      => 3500000,
        //     'jumlahDibayar'     => 3500000,
        //     'statusPembayaran'  => 'PAID',
        // ];

        // \Bus::dispatch(
        //     (new \App\Jobs\SendWhatsappTripNotification($data))->onQueue('default')
        // );

        $datas['transaction'] = \App\Models\Payment::with(['v3Booking'])
                                            ->where('payment_references','DEV-T30765429045WIGC7')
                                            // ->where('status','Unpaid')
                                            ->first();

        // $notifWa = [
        //     'toNumber'          => $datas['transaction']['v3Booking']['customer_phone'],
        //     'kodeBooking'       => $datas['transaction']['v3Booking']['booking_code'],
        //     'namaPaket'         => $datas['transaction']['v3Booking']['tourPackage']['title'],
        //     'tanggalTrip'       => $datas['transaction']['v3Booking']['departure_date']->isoFormat('dddd, D MMMM Y'),
        //     'jumlahPeserta'     => $datas['transaction']['v3Booking']['pax_count'],
        //     'totalTagihan'      => 'Rp. '.number_format($datas['transaction']['v3Booking']['total_amount'],0,',','.'),
        //     'jumlahDibayar'     => 'Rp. '.number_format($datas['transaction']['v3Booking']['paid_amount'],0,',','.'),
        //     'statusPembayaran'  => 'Pembayaran Berhasil',
        // ];

        $notifWa = [
            'toNumber'          => $datas['transaction']['v3Booking']['customer_phone'],
            'kodeBooking'       => $datas['transaction']['v3Booking']['booking_code'],
            'namaPaket'         => $datas['transaction']['v3Booking']['tourPackage']['title'],
            'tanggalTrip'       => $datas['transaction']['v3Booking']['departure_date']->isoFormat('dddd, D MMMM Y'),
            'jumlahPeserta'     => $datas['transaction']['v3Booking']['pax_count'],
            'totalTagihan'      => $datas['transaction']['v3Booking']['total_amount'],
            'jumlahDibayar'     => $datas['transaction']['v3Booking']['paid_amount'],
            'statusPembayaran'  => 'PAID',
        ];

        // dd($notifWa);

        \Bus::dispatch(
            (new \App\Jobs\SendWhatsappTripNotification($notifWa))->onQueue('default')
        );

        // $result = \App\Jobs\SendWhatsappTripNotification::dispatch($data)
        //                                         ->onQueue('default');

        // return $result;
        // \App\Jobs\SendWhatsappTripNotification::dispatch()
        //     ->onQueue('default');

        // $response = Http::withHeaders([
        //     'Authorization' => 'Bearer '.env('WHATSAPP_API_KEY'),
        //     'Accept' => 'application/json',
        //     'Content-Type' => 'application/json',
        // ])->post(env('WHATSAPP_API_URL').'/messages', [
        //     'to' => '082233684670',
        //     'text' => 'Halo',
        // ]);
        
        // return $response;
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