@extends('layouts.frontend.v3.app')
@section('title')
    
@endsection
@section('content')
    <!-- Breadcrumb & Trip Header -->
    <section id="detail-paket" class="pt-6 pb-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex flex-wrap items-center gap-2 text-xs text-slate-500 mb-5">
            <a href="#" class="hover:text-brand-600 transition">Beranda</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <a href="#" class="hover:text-brand-600 transition">Harga Paket Liburan</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <span class="font-semibold text-brand-600">{{ $trip->trip_code }}</span>
        </nav>

        <!-- Title & Meta Info -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-6">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-brand-600 text-white">{{ $trip->trip_category == 'O' ? 'Open Trip' : 'Private Trip' }}</span>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Kode: {{ $trip->trip_code }}</span>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-200/70 text-slate-700 flex items-center gap-1">
                        <i data-lucide="star" class="w-3.5 h-3.5 text-accent-500 fill-current"></i> 4.9 (120+ Ulasan)
                    </span>
                </div>
                <h1 class="font-heading font-extrabold text-2xl sm:text-4xl text-slate-900 leading-tight">
                    {{ $trip->trip_name }}
                </h1>
                <div class="flex flex-wrap items-center gap-4 text-xs sm:text-sm text-slate-500 mt-3">
                    
                    <span class="flex items-center gap-1.5">
                        <i data-lucide="clock" class="w-4 h-4 text-brand-600"></i>
                        Durasi: {{ $trip->trip_duration }}
                    </span>
                    <span class="flex items-center gap-1.5">
                        <i data-lucide="users" class="w-4 h-4 text-brand-600"></i>
                        Kuota: Max {{ $trip->trip_maxGuest }} Orang
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <button onclick="shareTrip()" class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:border-brand-500 text-xs font-bold text-slate-700 flex items-center gap-2 transition">
                    <i data-lucide="share-2" class="w-4 h-4 text-brand-600"></i>
                    <span>Salin Link</span>
                </button>
                <a href="https://wa.me/6285867224494?text=Halo%20Pesona%20Plesiran%20Indonesia,%20saya%20mau%20tanya%20paket%20TRIP54065%20(Open%20Trip%20Bromo%20MP%20Malang)" target="_blank" class="px-4 py-2.5 rounded-xl bg-brand-50 hover:bg-brand-100 text-brand-700 text-xs font-bold flex items-center gap-2 transition">
                    <i data-lucide="message-circle" class="w-4 h-4"></i>
                    <span>Tanya Admin</span>
                </a>
            </div>
        </div>

        <!-- Bento Photo Gallery -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 sm:gap-4 rounded-3xl overflow-hidden">
            <!-- Main Large Image -->
            <div class="md:col-span-7 relative h-72 sm:h-96 lg:h-[430px] overflow-hidden group cursor-pointer" onclick="openLightbox(0)">
                <img id="gallery-main" src="https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?auto=format&fit=crop&w=1200&q=80"
                     onerror="this.src='https://placehold.co/1200x800/065f46/ffffff?text=Sunrise+Gunung+Bromo'"
                     alt="Bromo Sunrise Viewpoint"
                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>
                <div class="absolute bottom-4 left-4 text-white">
                    <span class="text-xs font-semibold bg-black/50 backdrop-blur-md px-3 py-1 rounded-full">Golden Sunrise Penanjakan / Kingkong Hill</span>
                </div>
            </div>

            <!-- Secondary 2x2 Grid -->
            <div class="md:col-span-5 grid grid-cols-2 gap-3 sm:gap-4 h-72 sm:h-96 lg:h-[430px]">
                <div class="relative overflow-hidden group cursor-pointer" onclick="openLightbox(1)">
                    <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=700&q=80"
                         onerror="this.src='https://placehold.co/700x500/047857/ffffff?text=Kawah+Bromo'"
                         alt="Kawah Bromo"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute bottom-2.5 left-2.5 text-[11px] font-semibold text-white bg-black/50 backdrop-blur-sm px-2.5 py-0.5 rounded-lg">Kawah Bromo</span>
                </div>
                <div class="relative overflow-hidden group cursor-pointer" onclick="openLightbox(2)">
                    <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=700&q=80"
                         onerror="this.src='https://placehold.co/700x500/0f766e/ffffff?text=Pasir+Berbisik'"
                         alt="Pasir Berbisik"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute bottom-2.5 left-2.5 text-[11px] font-semibold text-white bg-black/50 backdrop-blur-sm px-2.5 py-0.5 rounded-lg">Pasir Berbisik</span>
                </div>
                <div class="relative overflow-hidden group cursor-pointer" onclick="openLightbox(3)">
                    <img src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=700&q=80"
                         onerror="this.src='https://placehold.co/700x500/115e59/ffffff?text=Bukit+Teletubbies'"
                         alt="Savana Bukit Teletubbies"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute bottom-2.5 left-2.5 text-[11px] font-semibold text-white bg-black/50 backdrop-blur-sm px-2.5 py-0.5 rounded-lg">Bukit Teletubbies</span>
                </div>
                <div class="relative overflow-hidden group cursor-pointer" onclick="openLightbox(0)">
                    <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=700&q=80"
                         onerror="this.src='https://placehold.co/700x500/064e3b/ffffff?text=Jeep+4x4+Adventure'"
                         alt="Jeep 4x4 Bromo"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-slate-950/55 flex flex-col items-center justify-center text-white p-2 text-center">
                        <i data-lucide="images" class="w-6 h-6 mb-1 text-accent-400"></i>
                        <span class="text-xs font-bold">Lihat Semua Foto</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content & Sticky Booking Sidebar -->
    <section class="pb-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- Left Column: Trip Details (8 cols) -->
            <div class="lg:col-span-8 space-y-8">

                <!-- Quick Highlights Strip -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 bg-white p-4 sm:p-5 rounded-3xl border border-slate-100 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                            <i data-lucide="car" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-[11px] text-slate-400">Transportasi</p>
                            <p class="text-xs font-bold text-slate-800">Jeep 4x4 Bromo</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                            <i data-lucide="map-pin" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-[11px] text-slate-400">Meeting Point</p>
                            <p class="text-xs font-bold text-slate-800">{{ $trip->trip_meeting_poin }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                            <i data-lucide="camera" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-[11px] text-slate-400">Dokumentasi</p>
                            <p class="text-xs font-bold text-slate-800">Driver / Guide</p>
                        </div>
                    </div>
                </div>

                <!-- Interactive Navigation Tabs -->
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div class="flex overflow-x-auto border-b border-slate-100 px-4 sm:px-6 gap-6">
                        <button onclick="switchTab('overview')" id="tab-btn-overview" class="tab-btn py-4 text-sm font-bold text-brand-600 border-b-2 border-brand-600 whitespace-nowrap">
                            Deskripsi & Destinasi
                        </button>
                        <button onclick="switchTab('itinerary')" id="tab-btn-itinerary" class="tab-btn py-4 text-sm font-medium text-slate-500 hover:text-brand-600 border-b-2 border-transparent whitespace-nowrap">
                            Itinerary Perjalanan
                        </button>
                        <button onclick="switchTab('facilities')" id="tab-btn-facilities" class="tab-btn py-4 text-sm font-medium text-slate-500 hover:text-brand-600 border-b-2 border-transparent whitespace-nowrap">
                            Include & Exclude
                        </button>
                        <button onclick="switchTab('terms')" id="tab-btn-terms" class="tab-btn py-4 text-sm font-medium text-slate-500 hover:text-brand-600 border-b-2 border-transparent whitespace-nowrap">
                            Syarat & Ketentuan
                        </button>
                    </div>

                    <div class="p-6 sm:p-8">
                        <!-- TAB 1: Overview & Destinasi -->
                        <div id="tab-overview" class="tab-panel space-y-6">
                            <div>
                                <h2 class="font-heading font-bold text-xl text-slate-900 mb-3">Tentang Paket Ini</h2>
                                {{-- <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                                    Nikmati pengalaman wisata matahari terbit terbaik di Jawa Timur melalui paket <strong>Open Trip Bromo - Meeting Point Malang (TRIP54065)</strong>. Perjalanan dimulai tengah malam dari area Kota Malang dengan armada Jeep 4x4 tangguh menuju kawasan Taman Nasional Bromo Tengger Semeru.
                                </p>
                                <p class="text-slate-600 text-sm sm:text-base leading-relaxed mt-3">
                                    Cocok untuk solo traveler, pasangan, maupun rombongan kecil yang ingin menikmati keindahan Bromo dengan harga hemat, jadwal terorganisir, serta didampingi driver/pemandu yang ramah dan berpengalaman.
                                </p> --}}
                                {!! $trip->trip_description !!}
                            </div>

                            <!-- Destinasi yang Dikunjungi -->
                            <div class="pt-2">
                                <h3 class="font-heading font-bold text-base text-slate-900 mb-4 flex items-center gap-2">
                                    <i data-lucide="compass" class="w-5 h-5 text-brand-600"></i>
                                    <span>Destinasi Wisata yang Dikunjungi (6 Spot)</span>
                                </h3>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-start gap-3">
                                        <span class="w-7 h-7 rounded-xl bg-brand-600 text-white font-bold text-xs flex items-center justify-center shrink-0">1</span>
                                        <div>
                                            <p class="font-bold text-sm text-slate-900">Sunrise Point (Penanjakan / Kingkong Hill)</p>
                                            <p class="text-xs text-slate-500 mt-0.5">Menyaksikan momen Golden Sunrise dengan latar Gunung Bromo, Batok, dan Semeru.</p>
                                        </div>
                                    </div>
                                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-start gap-3">
                                        <span class="w-7 h-7 rounded-xl bg-brand-600 text-white font-bold text-xs flex items-center justify-center shrink-0">2</span>
                                        <div>
                                            <p class="font-bold text-sm text-slate-900">Widodaren Hill</p>
                                            <p class="text-xs text-slate-500 mt-0.5">Spot foto ikonik di atas kap Jeep dengan latar tebing kaldera Widodaren yang megah.</p>
                                        </div>
                                    </div>
                                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-start gap-3">
                                        <span class="w-7 h-7 rounded-xl bg-brand-600 text-white font-bold text-xs flex items-center justify-center shrink-0">3</span>
                                        <div>
                                            <p class="font-bold text-sm text-slate-900">Kawah Bromo & Pura Luhur Poten</p>
                                            <p class="text-xs text-slate-500 mt-0.5">Mendaki anak tangga menuju bibir kawah aktif Bromo dan melihat pura suku Tengger.</p>
                                        </div>
                                    </div>
                                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-start gap-3">
                                        <span class="w-7 h-7 rounded-xl bg-brand-600 text-white font-bold text-xs flex items-center justify-center shrink-0">4</span>
                                        <div>
                                            <p class="font-bold text-sm text-slate-900">Pasir Berbisik</p>
                                            <p class="text-xs text-slate-500 mt-0.5">Hamparan lautan pasir vulkanik luas yang eksotis untuk berfoto.</p>
                                        </div>
                                    </div>
                                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-start gap-3 sm:col-span-2">
                                        <span class="w-7 h-7 rounded-xl bg-brand-600 text-white font-bold text-xs flex items-center justify-center shrink-0">5</span>
                                        <div>
                                            <p class="font-bold text-sm text-slate-900">Padang Savana & Bukit Teletubbies</p>
                                            <p class="text-xs text-slate-500 mt-0.5">Perbukitan hijau yang asri dan menyegarkan mata di sisi selatan kaldera Bromo.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TAB 2: Itinerary -->
                        <div id="tab-itinerary" class="tab-panel hidden space-y-6">
                            <div class="flex items-center justify-between">
                                <h2 class="font-heading font-bold text-xl text-slate-900">Rundown / Itinerary Perjalanan</h2>
                                <span class="text-xs font-semibold text-brand-700 bg-brand-50 px-3 py-1 rounded-full">WIB (Waktu Indonesia Barat)</span>
                            </div>

                            <div class="relative pl-6 border-l-2 border-brand-200 space-y-6">
                                @foreach (json_decode($trip->trip_tour_plan) as $tour_plan)
                                @php
                                    $explodeTour = explode(':',$tour_plan->tour_plan);
                                    // dd($tour_plan->tour_plan);
                                @endphp
                                <div class="relative">
                                    <span class="absolute -left-[31px] top-1 w-4 h-4 rounded-full bg-brand-600 ring-4 ring-brand-50"></span>
                                    <span class="text-xs font-bold text-brand-600">{{ $explodeTour[0] }} WIB</span>
                                    <h4 class="font-bold text-sm text-slate-900 mt-0.5">{{ $explodeTour[1] }}</h4>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- TAB 3: Include & Exclude -->
                        <div id="tab-facilities" class="tab-panel hidden space-y-6">
                            <h2 class="font-heading font-bold text-xl text-slate-900">Fasilitas Paket Wisata</h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Include -->
                                <div class="p-5 rounded-2xl bg-brand-50/70 border border-brand-100">
                                    <h3 class="font-bold text-sm text-brand-900 mb-3 flex items-center gap-2">
                                        <i data-lucide="check-circle-2" class="w-5 h-5 text-brand-600"></i>
                                        <span>Sudah Termasuk (Include)</span>
                                    </h3>
                                    <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700">
                                        @foreach (json_decode($trip->trip_include) as $trip_include)
                                        <li class="flex items-start gap-2"><i data-lucide="check" class="w-4 h-4 text-brand-600 shrink-0 mt-0.5"></i> {{ $trip_include->title }}</li>
                                        @endforeach
                                    </ul>
                                </div>

                                <!-- Exclude -->
                                <div class="p-5 rounded-2xl bg-rose-50/60 border border-rose-100">
                                    <h3 class="font-bold text-sm text-rose-900 mb-3 flex items-center gap-2">
                                        <i data-lucide="x-circle" class="w-5 h-5 text-rose-600"></i>
                                        <span>Belum Termasuk (Exclude)</span>
                                    </h3>
                                    <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700">
                                        @foreach (json_decode($trip->trip_exclude) as $trip_exclude)
                                        <li class="flex items-start gap-2"><i data-lucide="x" class="w-4 h-4 text-rose-500 shrink-0 mt-0.5"></i> {{ $trip_exclude->title }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- TAB 4: Terms -->
                        <div id="tab-terms" class="tab-panel hidden space-y-4">
                            <h2 class="font-heading font-bold text-xl text-slate-900">Syarat & Ketentuan</h2>
                            <ul class="space-y-2.5 text-xs sm:text-sm text-slate-600 list-disc pl-5 leading-relaxed">
                                <li>Harga <strong>{{ 'IDR '.number_format($trip->trip_price,2,',','.') }} / orang</strong> berlaku untuk wisatawan domestik (WNI) dengan keberangkatan Open Trip gabungan.</li>
                                <li>Pemesanan dianggap terkonfirmasi setelah melakukan pembayaran DP (Down Payment) minimal 50% dari total biaya.</li>
                                <li>Pelunasan dilakukan maksimal H-1 sebelum keberangkatan atau saat penjemputan.</li>
                                <li>Jadwal itinerary bersifat fleksibel dan dapat berubah menyesuaikan kondisi cuaca dan lalu lintas di lapangan.</li>
                                <li>Peserta disarankan membawa jaket tebal, sarung tangan, masker, dan sepatu yang nyaman karena suhu Bromo berkisar 5°C – 12°C.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Sticky Booking Card (4 cols) -->
            <div id="booking-card" class="lg:col-span-4 lg:sticky lg:top-24 space-y-5">
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xl shadow-slate-900/5 p-6">
                    <!-- Price Header -->
                    <div class="flex items-baseline justify-between pb-4 border-b border-slate-100">
                        <div>
                            <span class="text-xs text-slate-400 block">Harga Paket Open Trip</span>
                            <div class="flex items-baseline gap-1 mt-0.5">
                                <span class="font-heading font-extrabold text-2xl sm:text-3xl text-brand-600">{{ 'IDR '.number_format($trip->trip_price,2,',','.') }}</span>
                                <span class="text-xs text-slate-500 font-medium">/ pax</span>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-brand-50 text-brand-700 text-[11px] font-bold">
                            Tersedia
                        </span>
                    </div>

                    <!-- Interactive Booking Form -->
                    <form onsubmit="handleDirectBooking(event)" class="mt-5 space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Keberangkatan</label>
                            <input type="date" id="trip-date" value="2026-11-15" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Jumlah Peserta (Pax)</label>
                            <div class="flex items-center justify-between px-4 py-2 rounded-xl bg-slate-50 border border-slate-200">
                                <span class="text-xs text-slate-500">Dewasa / Umum</span>
                                <div class="flex items-center gap-3">
                                    <button type="button" onclick="changePax(-1)" class="w-8 h-8 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 font-bold text-slate-700">−</button>
                                    <span id="pax-display" class="w-6 text-center font-bold text-sm text-slate-900">1</span>
                                    <button type="button" onclick="changePax(1)" class="w-8 h-8 rounded-lg bg-brand-600 hover:bg-brand-700 font-bold text-white">+</button>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Pemesan</label>
                            <input type="text" id="customer-name" required placeholder="Nama lengkap Anda" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Lokasi Penjemputan (Malang)</label>
                            <input type="text" id="pickup-point" required placeholder="Contoh: Stasiun Malang / Hotel Ibis" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                        </div>

                        <!-- Live Price Summary -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-2 text-xs">
                            <div class="flex justify-between text-slate-500">
                                <span id="calc-label">{{ 'IDR '.number_format($trip->trip_price,2,',','.') }} × 1 peserta</span>
                                <span id="calc-subtotal" class="font-semibold text-slate-700">{{ 'IDR '.number_format($trip->trip_price,2,',','.') }}</span>
                            </div>
                            <div class="flex justify-between text-slate-500">
                                <span>Biaya Admin</span>
                                <span class="text-brand-600 font-semibold">Gratis</span>
                            </div>
                            <div class="pt-2 border-t border-slate-200 flex justify-between items-center">
                                <span class="font-bold text-slate-800 text-sm">Total Estimasi</span>
                                <span id="calc-total" class="font-heading font-extrabold text-lg text-brand-600">{{ 'IDR '.number_format($trip->trip_price,2,',','.') }}</span>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-3.5 px-6 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-lg shadow-brand-600/25 transition flex items-center justify-center gap-2">
                            <i data-lucide="send" class="w-4 h-4"></i>
                            <span>Pesan Sekarang via WhatsApp</span>
                        </button>
                    </form>

                    <p class="text-[11px] text-center text-slate-400 mt-4 flex items-center justify-center gap-1.5">
                        <i data-lucide="shield-check" class="w-4 h-4 text-brand-600"></i>
                        Konfirmasi instan langsung dengan admin resmi
                    </p>
                </div>

                <!-- Help Box -->
                <div class="bg-brand-900 text-white rounded-3xl p-5 flex items-center justify-between gap-4">
                    <div>
                        <p class="text-xs text-brand-200 font-medium">Ingin Private Trip?</p>
                        <p class="font-heading font-bold text-sm mt-0.5">Konsultasi Rombongan Anda</p>
                    </div>
                    <a href="https://wa.me/628551333072" target="_blank" class="px-4 py-2.5 rounded-xl bg-accent-500 hover:bg-accent-600 text-slate-950 font-bold text-xs shrink-0 transition">
                        Chat WA
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Packages Section -->
    <section class="py-14 bg-white border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between mb-8">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-brand-600">Pilihan Lainnya</span>
                    <h2 class="font-heading font-extrabold text-xl sm:text-2xl text-slate-900 mt-1">Paket Wisata Populer Lainnya</h2>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Related 1 -->
                <div class="bg-slate-50 rounded-3xl border border-slate-100 overflow-hidden hover:shadow-lg transition flex flex-col justify-between">
                    <div>
                        <img src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=700&q=80"
                             onerror="this.src='https://placehold.co/700x450/047857/ffffff?text=Kawah+Ijen'"
                             alt="Kawah Ijen" class="w-full h-44 object-cover">
                        <div class="p-5">
                            <span class="text-[11px] font-bold text-brand-600 bg-brand-100 px-2.5 py-0.5 rounded-full">15 People • 1 Hari</span>
                            <h3 class="font-heading font-bold text-base text-slate-900 mt-2">Kawah Ijen - MP Malang</h3>
                        </div>
                    </div>
                    <div class="px-5 pb-5 flex items-center justify-between">
                        <span class="font-heading font-extrabold text-brand-600 text-base">Rp. 350.000,00</span>
                        <a href="https://wa.me/6285867224494?text=Halo,%20saya%20tertarik%20paket%20Kawah%20Ijen%20MP%20Malang" target="_blank" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-brand-600 hover:text-white text-xs font-bold transition">Booking</a>
                    </div>
                </div>

                <!-- Related 2 -->
                <div class="bg-slate-50 rounded-3xl border border-slate-100 overflow-hidden hover:shadow-lg transition flex flex-col justify-between">
                    <div>
                        <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=700&q=80"
                             onerror="this.src='https://placehold.co/700x450/0f766e/ffffff?text=Tourist+Open+Trip'"
                             alt="Tourist Open Trip Bromo" class="w-full h-44 object-cover">
                        <div class="p-5">
                            <span class="text-[11px] font-bold text-brand-600 bg-brand-100 px-2.5 py-0.5 rounded-full">20 People • 1 Hari</span>
                            <h3 class="font-heading font-bold text-base text-slate-900 mt-2">Tourist Open Trip Bromo Meeting Point Malang</h3>
                        </div>
                    </div>
                    <div class="px-5 pb-5 flex items-center justify-between">
                        <span class="font-heading font-extrabold text-brand-600 text-base">Rp. 525.000,00</span>
                        <a href="https://wa.me/6285867224494?text=Halo,%20saya%20tertarik%20paket%20Tourist%20Open%20Trip%20Bromo" target="_blank" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-brand-600 hover:text-white text-xs font-bold transition">Booking</a>
                    </div>
                </div>

                <!-- Related 3 -->
                <div class="bg-slate-50 rounded-3xl border border-slate-100 overflow-hidden hover:shadow-lg transition flex flex-col justify-between">
                    <div>
                        <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=700&q=80"
                             onerror="this.src='https://placehold.co/700x450/115e59/ffffff?text=Private+Trip+Bromo'"
                             alt="Private Trip Bromo" class="w-full h-44 object-cover">
                        <div class="p-5">
                            <span class="text-[11px] font-bold text-amber-700 bg-amber-100 px-2.5 py-0.5 rounded-full">5 People • Private</span>
                            <h3 class="font-heading font-bold text-base text-slate-900 mt-2">Private Trip Bromo - Meeting Point Malang</h3>
                        </div>
                    </div>
                    <div class="px-5 pb-5 flex items-center justify-between">
                        <span class="font-heading font-extrabold text-brand-600 text-base">Rp. 1.600.000,00</span>
                        <a href="https://wa.me/6285867224494?text=Halo,%20saya%20tertarik%20paket%20Private%20Trip%20Bromo" target="_blank" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-brand-600 hover:text-white text-xs font-bold transition">Booking</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Lightbox Modal -->
    <div id="lightbox-modal" class="hidden fixed inset-0 z-50 bg-slate-950/90 backdrop-blur-md flex items-center justify-center p-4">
        <button onclick="closeLightbox()" class="absolute top-6 right-6 p-3 rounded-2xl bg-white/10 hover:bg-white/20 text-white">
            <i data-lucide="x" class="w-6 h-6"></i>
        </button>
        <div class="max-w-4xl w-full text-center">
            <img id="lightbox-img" src="" alt="Preview Foto" class="w-full max-h-[75vh] object-contain rounded-2xl mx-auto">
            <p id="lightbox-caption" class="text-white text-sm font-semibold mt-4"></p>
        </div>
    </div>

    <!-- Custom Toast Notification -->
    <div id="toast" class="hidden fixed bottom-6 right-6 z-50 bg-slate-900 text-white px-5 py-3.5 rounded-2xl shadow-xl text-sm font-medium flex items-center gap-3">
        <i data-lucide="check-circle" class="w-4 h-4 text-accent-400"></i>
        <span id="toast-msg">Notifikasi</span>
    </div>
@endsection
@section('js')
    <script>
        const unitPrice = {{ $trip->trip_price }};
        let currentPax = 1;

        // const galleryPhotos = [
        //     {
        //         src: "https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?auto=format&fit=crop&w=1400&q=85",
        //         caption: "Golden Sunrise Penanjakan / Kingkong Hill — Taman Nasional Bromo Tengger Semeru"
        //     },
        //     {
        //         src: "https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1400&q=85",
        //         caption: "Kawah Gunung Bromo & Pura Luhur Poten"
        //     },
        //     {
        //         src: "https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1400&q=85",
        //         caption: "Eksplorasi Lautan Pasir & Pasir Berbisik"
        //     },
        //     {
        //         src: "https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=1400&q=85",
        //         caption: "Padang Savana & Bukit Teletubbies Bromo"
        //     }
        // ];
        const galleryPhotos = @json($tripGalleries);

        // Format Rupiah
        function formatRupiah(num) {
            return 'IDR ' + num.toLocaleString('id-ID');
        }

        // Update Pax & Price Calculation
        function changePax(delta) {
            currentPax = Math.max(1, Math.min(20, currentPax + delta));
            const total = unitPrice * currentPax;

            document.getElementById('pax-display').textContent = currentPax;
            document.getElementById('calc-label').textContent = `${formatRupiah(unitPrice)} × ${currentPax} peserta`;
            document.getElementById('calc-subtotal').textContent = formatRupiah(total);
            document.getElementById('calc-total').textContent = formatRupiah(total);
        }

        // Direct WhatsApp Booking
        function handleDirectBooking(e) {
            e.preventDefault();
            const date = document.getElementById('trip-date').value;
            const name = document.getElementById('customer-name').value;
            const pickup = document.getElementById('pickup-point').value;
            const total = formatRupiah(unitPrice * currentPax);

            const text = `Halo Pesona Plesiran Indonesia,%0A%0ASaya ingin booking paket wisata:%0A• *Kode Paket:* TRIP54065%0A• *Nama Paket:* Open Trip Bromo - Meeting Point Malang%0A• *Tanggal Trip:* ${date}%0A• *Jumlah Peserta:* ${currentPax} Orang%0A• *Total Estimasi:* ${total}%0A• *Nama Pemesan:* ${name}%0A• *Titik Jemput:* ${pickup}%0A%0AMohon konfirmasi slotnya. Terima kasih!`;

            window.open(`https://wa.me/6285867224494?text=${text}`, '_blank');
        }

        // Tab Switcher
        function switchTab(tabName) {
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.add('hidden'));
            document.querySelectorAll('.tab-btn').forEach(b => {
                b.classList.remove('text-brand-600', 'border-brand-600', 'font-bold');
                b.classList.add('text-slate-500', 'border-transparent', 'font-medium');
            });

            document.getElementById(`tab-${tabName}`).classList.remove('hidden');
            const activeBtn = document.getElementById(`tab-btn-${tabName}`);
            activeBtn.classList.remove('text-slate-500', 'border-transparent', 'font-medium');
            activeBtn.classList.add('text-brand-600', 'border-brand-600', 'font-bold');
        }

        // Lightbox Gallery
        function openLightbox(index) {
            const item = galleryPhotos[index] || galleryPhotos[0];
            document.getElementById('lightbox-img').src = item.src;
            document.getElementById('lightbox-caption').textContent = item.caption;
            document.getElementById('lightbox-modal').classList.remove('hidden');
        }

        function closeLightbox() {
            document.getElementById('lightbox-modal').classList.add('hidden');
        }

        // Share / Copy URL
        function shareTrip() {
            const dummy = document.createElement('input');
            dummy.value = window.location.href;
            document.body.appendChild(dummy);
            dummy.select();
            document.execCommand('copy');
            document.body.removeChild(dummy);
            showToast('Link paket wisata ({{ $trip->trip_code }}) berhasil disalin!');
        }

        function showToast(msg) {
            const toast = document.getElementById('toast');
            document.getElementById('toast-msg').textContent = msg;
            toast.classList.remove('hidden');
            setTimeout(() => toast.classList.add('hidden'), 3200);
        }

        // Mobile menu toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', () => {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        window.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
    </script>
@endsection