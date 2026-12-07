@extends('layouts.backend.v3.admin.app')
@section('title')
    Dashboard Admin
@endsection
@section('content')
    <main class="flex-1 min-w-0 overflow-y-auto bg-slate-50 p-4 sm:p-6 lg:p-8 space-y-6">

        {{-- HEADER --}}
        <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <div>
                <h1 class="text-2xl font-bold text-slate-800">
                    Manajemen Paket Wisata
                </h1>

                <p class="text-sm text-slate-500 mt-1">
                    Kelola informasi, harga, destinasi dan ketersediaan paket wisata.
                </p>
            </div>

        </header>


        {{-- STATISTIK --}}
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            {{-- TOTAL PAKET --}}
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex justify-between items-center">

                    <div>
                        <p class="text-sm text-slate-500 font-medium">
                            Total Paket Wisata
                        </p>

                        <h3 class="text-2xl font-bold text-slate-800 mt-2">
                            {{ number_format($stats['total_packages']) }}
                        </h3>
                    </div>

                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i data-lucide="map" class="w-6 h-6"></i>
                    </div>

                </div>
                <p class="text-xs text-slate-400 mt-4">
                    Seluruh paket terdaftar
                </p>
            </div>


            {{-- PAKET AKTIF --}}
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex justify-between items-center">

                    <div>
                        <p class="text-sm text-slate-500 font-medium">
                            Paket Aktif
                        </p>

                        <h3 class="text-2xl font-bold text-emerald-600 mt-2">
                            {{ number_format($stats['active_packages']) }}
                        </h3>
                    </div>

                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <i data-lucide="check-circle" class="w-6 h-6"></i>
                    </div>

                </div>

                <p class="text-xs text-slate-400 mt-4">
                    Paket tersedia untuk ditawarkan
                </p>
            </div>


            {{-- PAKET POPULER --}}
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex justify-between items-center">

                    <div>
                        <p class="text-sm text-slate-500 font-medium">
                            Paket Populer
                        </p>

                        <h3 class="text-2xl font-bold text-amber-600 mt-2">
                            {{ number_format($stats['popular_packages']) }}
                        </h3>
                    </div>

                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <i data-lucide="trending-up" class="w-6 h-6"></i>
                    </div>

                </div>

                <p class="text-xs text-slate-400 mt-4">
                    Paket dengan penanda populer
                </p>
            </div>


            {{-- RATING --}}
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex justify-between items-center">

                    <div>
                        <p class="text-sm text-slate-500 font-medium">
                            Rating Rata-rata
                        </p>

                        <h3 class="text-2xl font-bold text-purple-600 mt-2">
                            {{ number_format($stats['avg_rating'], 1) }}
                            <span class="text-sm text-slate-400">/ 5</span>
                        </h3>
                    </div>

                    <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center">
                        <i data-lucide="star" class="w-6 h-6"></i>
                    </div>

                </div>

                <p class="text-xs text-slate-400 mt-4">
                    {{ number_format($stats['total_reviews']) }} total ulasan
                </p>
            </div>

        </section>


        {{-- FILTER PAKET --}}
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">

            <form action="{{ route('admin.tour-packages.index') }}" method="GET"
                class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-3">

                {{-- PENCARIAN --}}
                <div class="xl:col-span-2 relative">

                    <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400">
                    </i>

                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama atau kode paket..."
                        class="w-full border border-slate-200 rounded-xl pl-10 pr-4 py-2.5 text-sm focus:ring-2 focus:ring-teal-100 focus:border-teal-500 outline-none">

                </div>


                {{-- DESTINASI --}}
                <select name="destination_id"
                    class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:border-teal-500">

                    <option value="">Semua Destinasi</option>

                    @foreach ($destinations as $destination)
                        <option value="{{ $destination->id }}" @selected(request('destination_id') == $destination->id)>

                            {{ $destination->name }}

                        </option>
                    @endforeach

                </select>


                {{-- TIPE TRIP --}}
                <select name="trip_type"
                    class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:border-teal-500">

                    <option value="">Semua Tipe Trip</option>

                    <option value="open" @selected(request('trip_type') == 'open')>
                        Open Trip
                    </option>

                    <option value="private" @selected(request('trip_type') == 'private')>
                        Private Trip
                    </option>

                    <option value="honeymoon" @selected(request('trip_type') == 'honeymoon')>
                        Honeymoon
                    </option>

                    <option value="corporate" @selected(request('trip_type') == 'corporate')>
                        Corporate
                    </option>

                </select>


                {{-- STATUS --}}
                <div class="flex gap-2">

                    <select name="status"
                        class="flex-1 min-w-0 border border-slate-200 rounded-xl px-3 py-2.5 text-sm outline-none focus:border-teal-500">

                        <option value="">Semua Status</option>

                        <option value="active" @selected(request('status') == 'active')>
                            Active
                        </option>

                        <option value="draft" @selected(request('status') == 'draft')>
                            Draft
                        </option>

                        <option value="inactive" @selected(request('status') == 'inactive')>
                            Inactive
                        </option>

                    </select>

                    <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-4 rounded-xl transition">
                        <i data-lucide="filter" class="w-4 h-4"></i>
                    </button>

                </div>

            </form>

        </section>


        {{-- DAFTAR PAKET --}}
        <section id="packagesSection" class="space-y-5">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">

                <div>
                    <h2 class="text-lg font-bold text-slate-800">
                        Daftar Paket Wisata
                    </h2>

                    <p class="text-xs text-slate-500 mt-1">
                        Informasi harga, durasi, kuota dan ketersediaan paket.
                    </p>
                </div>

                <span class="text-xs text-slate-500">
                    Menampilkan {{ $packages->firstItem() ?? 0 }}
                    - {{ $packages->lastItem() ?? 0 }}
                    dari {{ $packages->total() }} paket
                </span>

            </div>


            {{-- GRID CARD --}}
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

                @forelse($packages as $package)
                    <article
                        class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden hover:shadow-lg transition">

                        {{-- COVER IMAGE --}}
                        <div class="relative h-52 bg-slate-100 overflow-hidden">

                            @if ($package->cover_image_url)
                                <img src="{{ $package->cover_image_url }}" alt="{{ $package->title }}"
                                    class="w-full h-full object-cover">
                            @else
                                <div
                                    class="w-full h-full flex items-center justify-center bg-gradient-to-br from-teal-100 to-slate-200">
                                    <i data-lucide="image" class="w-12 h-12 text-slate-400"></i>
                                </div>
                            @endif


                            {{-- BADGE --}}
                            <div class="absolute top-3 left-3 flex flex-wrap gap-2">

                                @if ($package->badge_label)
                                    <span
                                        class="px-3 py-1 rounded-full bg-amber-400 text-amber-950 text-xs font-bold shadow-sm">
                                        {{ $package->badge_label }}
                                    </span>
                                @endif

                                @if ($package->is_popular)
                                    <span class="px-3 py-1 rounded-full bg-slate-900/90 text-white text-xs font-semibold">
                                        <i data-lucide="flame" class="w-3 h-3 inline"></i>
                                        Populer
                                    </span>
                                @endif

                            </div>


                            {{-- STATUS --}}
                            <div class="absolute top-3 right-3">

                                @php
                                    $statusClasses = [
                                        'active' => 'bg-emerald-100 text-emerald-700',
                                        'draft' => 'bg-amber-100 text-amber-700',
                                        'inactive' => 'bg-rose-100 text-rose-700',
                                    ];

                                    $statusLabels = [
                                        'active' => 'Aktif',
                                        'draft' => 'Draft',
                                        'inactive' => 'Nonaktif',
                                    ];
                                @endphp

                                <span
                                    class="px-3 py-1 rounded-full text-xs font-bold shadow-sm {{ $statusClasses[$package->status] ?? 'bg-slate-100 text-slate-600' }}">

                                    {{ $statusLabels[$package->status] ?? ucfirst($package->status) }}

                                </span>

                            </div>

                        </div>


                        {{-- CARD BODY --}}
                        <div class="p-5 space-y-4">

                            {{-- NAMA DAN DESTINASI --}}
                            <div>

                                <div class="flex items-center justify-between gap-2 mb-2">

                                    <span class="text-xs font-semibold text-teal-600">
                                        {{ $package->code }}
                                    </span>

                                    <span class="text-xs text-slate-400">
                                        {{ optional($package->destination)->name ?? 'Destinasi belum ditentukan' }}
                                    </span>

                                </div>

                                <h3 class="text-lg font-bold text-slate-800 leading-snug">
                                    {{ $package->title }}
                                </h3>

                                @if ($package->subtitle)
                                    <p class="text-sm text-slate-500 mt-1">
                                        {{ $package->subtitle }}
                                    </p>
                                @endif

                            </div>


                            {{-- TIPE DAN DURASI --}}
                            <div class="flex items-center gap-2 flex-wrap">

                                @php
                                    $tripLabels = [
                                        'open' => 'Open Trip',
                                        'private' => 'Private Trip',
                                        'honeymoon' => 'Honeymoon',
                                        'corporate' => 'Corporate',
                                    ];
                                @endphp

                                <span class="px-3 py-1 rounded-lg text-xs font-semibold bg-blue-50 text-blue-700">
                                    {{ $tripLabels[$package->trip_type] ?? ucfirst($package->trip_type) }}
                                </span>

                                <span class="px-3 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600">
                                    <i data-lucide="clock" class="w-3 h-3 inline mr-1"></i>
                                    {{ $package->duration_text }}
                                </span>

                            </div>


                            {{-- INFORMASI PERJALANAN --}}
                            <div class="space-y-2 border-t border-slate-100 pt-3">

                                <div class="flex items-start gap-2 text-sm text-slate-600">

                                    <i data-lucide="calendar-days" class="w-4 h-4 text-teal-600 mt-0.5 shrink-0">
                                    </i>

                                    <span>
                                        {{ $package->duration_days }} hari perjalanan
                                    </span>

                                </div>


                                <div class="flex items-start gap-2 text-sm text-slate-600">

                                    <i data-lucide="map-pin" class="w-4 h-4 text-teal-600 mt-0.5 shrink-0">
                                    </i>

                                    <span>
                                        {{ $package->meeting_point }}
                                    </span>

                                </div>


                                @if ($package->transport_info)
                                    <div class="flex items-start gap-2 text-sm text-slate-600">

                                        <i data-lucide="bus" class="w-4 h-4 text-teal-600 mt-0.5 shrink-0">
                                        </i>

                                        <span>
                                            {{ $package->transport_info }}
                                        </span>

                                    </div>
                                @endif


                                @if ($package->schedule_note)
                                    <div class="flex items-start gap-2 text-sm text-slate-600">

                                        <i data-lucide="calendar-check" class="w-4 h-4 text-teal-600 mt-0.5 shrink-0">
                                        </i>

                                        <span>
                                            {{ $package->schedule_note }}
                                        </span>

                                    </div>
                                @endif

                            </div>


                            {{-- KUOTA --}}
                            <div class="flex items-center justify-between bg-slate-50 rounded-xl p-3">

                                <div>
                                    <p class="text-xs text-slate-400">
                                        Minimal Peserta
                                    </p>

                                    <p class="text-sm font-bold text-slate-700 mt-1">
                                        {{ $package->min_pax }} Pax
                                    </p>
                                </div>

                                <div class="h-8 border-l border-slate-200"></div>

                                <div class="text-right">
                                    <p class="text-xs text-slate-400">
                                        Kuota Maksimal
                                    </p>

                                    <p class="text-sm font-bold text-slate-700 mt-1">
                                        {{ $package->max_quota }} Pax
                                    </p>
                                </div>

                            </div>


                            {{-- RATING --}}
                            <div class="flex items-center gap-2">

                                <div class="flex items-center gap-1 text-amber-500">

                                    <i data-lucide="star" class="w-4 h-4 fill-current">
                                    </i>

                                    <span class="text-sm font-bold text-slate-800">
                                        {{ number_format($package->rating_avg, 1) }}
                                    </span>

                                </div>

                                <span class="text-xs text-slate-400">
                                    ({{ number_format($package->review_count) }} ulasan)
                                </span>

                                <span class="ml-auto text-xs text-slate-400">
                                    {{ $package->duration_days }} hari
                                </span>

                            </div>


                            {{-- HARGA --}}
                            <div class="border-t border-slate-100 pt-4">

                                @if ($package->original_price > $package->price)
                                    <p class="text-xs text-slate-400 line-through">
                                        Rp {{ number_format($package->original_price, 0, ',', '.') }}
                                    </p>
                                @endif

                                <div class="flex items-end justify-between gap-2">

                                    <div>

                                        <h4 class="text-xl font-extrabold text-teal-600">

                                            Rp {{ number_format($package->price, 0, ',', '.') }}

                                        </h4>

                                        <p class="text-xs text-slate-400 mt-1">
                                            {{ $package->price_unit }}
                                        </p>

                                    </div>

                                    <span class="text-xs text-slate-400">
                                        Kode: {{ $package->code }}
                                    </span>

                                </div>

                            </div>

                        </div>

                    </article>

                @empty

                    <div class="col-span-full bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">

                        <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-4">

                            <i data-lucide="package-search" class="w-8 h-8 text-slate-400">
                            </i>

                        </div>

                        <h3 class="text-lg font-bold text-slate-700">
                            Paket Wisata Belum Tersedia
                        </h3>

                        <p class="text-sm text-slate-400 mt-2">
                            Belum ada paket yang sesuai dengan pencarian Anda.
                        </p>

                    </div>
                @endforelse

            </div>


            {{-- PAGINATION --}}
            <div class="pt-4">
                {{ $packages->links() }}
            </div>

        </section>

    </main>
@endsection
@section('js')
<script>
    lucide.createIcons();
  </script>
@endsection
