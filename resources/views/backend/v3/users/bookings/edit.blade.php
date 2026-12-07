@extends('layouts.backend.v3.users.app')

@section('title', 'Edit Pemesanan Paket Wisata')

@section('content')
@php
    /*
    |----------------------------------------------------------------------
    | Data edit booking
    |----------------------------------------------------------------------
    | Controller harus mengirim: $booking, $packages, dan $schedules.
    */
    $selectedPackage = old('v3_tour_package_id', $booking->v3_tour_package_id ?? '');
    $selectedSchedule = old('v3_package_schedule_id', $booking->v3_package_schedule_id ?? '');

    $departureValue = old(
        'departure_date',
        isset($booking->departure_date)
            ? \Carbon\Carbon::parse($booking->departure_date)->format('Y-m-d')
            : ''
    );

    $bookingStatus = $booking->status ?? null;
@endphp

<div class="min-h-screen bg-slate-50/80 py-8 sm:py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- HEADER --}}
        <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <a href="{{ url()->previous() }}"
                   class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-500 hover:text-blue-600 transition mb-3">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali
                </a>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Edit Data Pemesanan
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Perbarui informasi reservasi dan data perjalanan pelanggan.
                </p>
            </div>

            <div class="inline-flex items-center gap-3 bg-white border border-slate-200 rounded-2xl px-4 py-3 shadow-sm">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M8 7V3m8 4V3M5 11h14M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Kode Booking</p>
                    <p class="text-sm font-extrabold text-slate-800">
                        {{ $booking->booking_code ?? 'Booking #' . $booking->id }}
                    </p>
                </div>
            </div>
        </div>

        {{-- VALIDATION ERRORS --}}
        @if($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200">
                <p class="font-bold text-rose-800 text-sm">Periksa kembali data berikut:</p>
                <ul class="list-disc ml-5 mt-2 text-xs text-rose-700 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('users.bookings.update', $booking->id) }}" method="POST" id="booking-edit-form">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                {{-- KOLOM FORM --}}
                <div class="lg:col-span-7 space-y-6">

                    {{-- PAKET DAN JADWAL --}}
                    <section class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">
                        <div class="px-6 py-5 border-b border-slate-100 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="font-extrabold text-slate-900">Detail Paket & Jadwal</h2>
                                <p class="text-xs text-slate-500 mt-1">Atur paket, tanggal keberangkatan, dan jumlah peserta.</p>
                            </div>
                        </div>

                        <div class="p-6 space-y-5">
                            <div>
                                <label for="package_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                                    Paket Wisata
                                </label>
                                <select name="v3_tour_package_id" id="package_id"
                                        class="w-full px-4 py-3 text-sm font-semibold text-slate-800 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                                    <option value="" data-price="0" data-title="Custom Trip (Request Rute Khusus)"
                                        @selected((string) $selectedPackage === '')>
                                        Custom Trip (Request Rute & Jadwal Sendiri)
                                    </option>

                                    @foreach($packages as $package)
                                        <option value="{{ $package->id }}"
                                                data-price="{{ (float) ($package->price ?? 0) }}"
                                                data-title="{{ $package->title }}"
                                                @selected((string) $selectedPackage === (string) $package->id)>
                                            {{ $package->title }} — Rp {{ number_format($package->price ?? 0, 0, ',', '.') }}/org
                                        </option>
                                    @endforeach
                                </select>
                                @error('v3_tour_package_id')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div id="schedule_wrapper">
                                <label for="schedule_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                                    Jadwal Keberangkatan
                                </label>
                                <select name="v3_package_schedule_id" id="schedule_id"
                                        class="w-full px-4 py-3 text-sm text-slate-800 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                                    <option value="">-- Pilih Jadwal (Opsional) --</option>
                                    @foreach($schedules as $schedule)
                                        <option value="{{ $schedule->id }}"
                                                data-package="{{ $schedule->v3_tour_package_id }}"
                                                data-date="{{ \Carbon\Carbon::parse($schedule->departure_date)->format('Y-m-d') }}"
                                                @selected((string) $selectedSchedule === (string) $schedule->id)>
                                            {{ \Carbon\Carbon::parse($schedule->departure_date)->translatedFormat('d F Y') }}
                                            @if(isset($schedule->available_seats))
                                                (Sisa {{ $schedule->available_seats }} kuota)
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('v3_package_schedule_id')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                                <p class="text-[11px] text-slate-400 mt-1">
                                    Jadwal hanya ditampilkan sesuai paket yang dipilih.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="departure_date" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                                        Tanggal Berangkat <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="date" id="departure_date" name="departure_date"
                                           min="{{ now()->format('Y-m-d') }}"
                                           value="{{ $departureValue }}" required
                                           class="w-full px-4 py-3 text-sm font-medium text-slate-800 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                                    @error('departure_date')
                                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="pax_count" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                                        Jumlah Peserta <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="flex items-center bg-slate-50 border border-slate-200 rounded-xl p-1">
                                        <button type="button" id="btn-minus-pax"
                                                class="w-10 h-10 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 font-bold">−</button>
                                        <input type="number" name="pax_count" id="pax_count"
                                               min="1" max="100" required
                                               value="{{ old('pax_count', $booking->pax_count ?? 1) }}"
                                               class="w-full text-center text-sm font-extrabold text-slate-900 bg-transparent border-0 focus:outline-none">
                                        <button type="button" id="btn-plus-pax"
                                                class="w-10 h-10 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 font-bold">+</button>
                                    </div>
                                    @error('pax_count')
                                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- DATA PEMESAN --}}
                    <section class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">
                        <div class="px-6 py-5 border-b border-slate-100 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="font-extrabold text-slate-900">Data Kontak Pemesan</h2>
                                <p class="text-xs text-slate-500 mt-1">Perbarui identitas dan kontak pelanggan.</p>
                            </div>
                        </div>

                        <div class="p-6 space-y-5">
                            <div>
                                <label for="customer_name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                                    Nama Lengkap <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" id="customer_name" name="customer_name"
                                       value="{{ old('customer_name', $booking->customer_name ?? '') }}"
                                       maxlength="150" required placeholder="Nama sesuai KTP/Paspor"
                                       class="w-full px-4 py-3 text-sm text-slate-800 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                                @error('customer_name')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="customer_phone" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                                        Nomor WhatsApp <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="tel" id="customer_phone" name="customer_phone"
                                           value="{{ old('customer_phone', $booking->customer_phone ?? '') }}"
                                           maxlength="30" required placeholder="08xxxxxxxxxx"
                                           class="w-full px-4 py-3 text-sm text-slate-800 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                                    @error('customer_phone')
                                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="customer_email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                                        Email <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="email" id="customer_email" name="customer_email"
                                           value="{{ old('customer_email', $booking->customer_email ?? '') }}"
                                           required placeholder="nama@email.com"
                                           class="w-full px-4 py-3 text-sm text-slate-800 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                                    @error('customer_email')
                                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label for="special_notes" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                                    Permintaan Khusus / Titik Jemput
                                </label>
                                <textarea id="special_notes" name="special_notes" rows="4"
                                          placeholder="Lokasi penjemputan, kebutuhan makanan, atau catatan lainnya..."
                                          class="w-full px-4 py-3 text-sm text-slate-800 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">{{ old('special_notes', $booking->special_notes ?? '') }}</textarea>
                                @error('special_notes')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </section>
                </div>

                {{-- RINGKASAN --}}
                <aside class="lg:col-span-5 space-y-6 lg:sticky lg:top-8">
                    <section class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">
                        <div class="p-6 bg-slate-900 text-white">
                            <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-500/20 text-blue-300 border border-blue-400/20 mb-2">
                                Ringkasan Reservasi
                            </span>
                            <h3 id="summary_package_title" class="text-lg font-extrabold leading-snug">
                                {{ $booking->package->title ?? 'Custom Trip (Request Rute Khusus)' }}
                            </h3>
                            <p class="text-xs text-slate-400 mt-2 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M8 7V3m8 4v4m-9 1h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span id="summary_date_text">Tanggal belum dipilih</span>
                            </p>
                        </div>

                        <div class="p-6 space-y-5">
                            <div id="price_breakdown_box" class="space-y-3 text-sm">
                                <div class="flex justify-between items-center">
                                    <span class="text-slate-500">Harga per Orang</span>
                                    <span id="summary_unit_price" class="font-bold text-slate-800">Rp 0</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-slate-500">Jumlah Peserta</span>
                                    <span id="summary_pax_count" class="font-bold text-slate-800">1 Orang</span>
                                </div>
                                <div class="flex justify-between items-center text-emerald-600">
                                    <span>Biaya Layanan</span>
                                    <span class="font-bold">Gratis</span>
                                </div>
                            </div>

                            <div id="custom_trip_notice"
                                 class="hidden p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-800 leading-relaxed">
                                <p class="font-bold mb-1">Informasi Custom Trip</p>
                                Estimasi biaya Custom Trip perlu dikonfirmasi oleh tim perjalanan. Total harga di bawah tidak dihitung otomatis.
                            </div>

                            <div id="total_box" class="pt-4 border-t border-dashed border-slate-200 flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Pembayaran</p>
                                    <p class="text-[11px] text-slate-400">Estimasi berdasarkan harga paket</p>
                                </div>
                                <p id="summary_total_amount" class="text-xl sm:text-2xl font-extrabold text-blue-600 tracking-tight">Rp 0</p>
                            </div>

                            {{-- Persetujuan hanya ditampilkan sebagai konfirmasi perubahan --}}
                            <label class="flex items-start gap-3 pt-2 cursor-pointer">
                                <input type="checkbox" name="agree_terms" value="1"
                                       @checked(old('agree_terms'))
                                       class="mt-0.5 w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                <span class="text-xs text-slate-500 leading-relaxed">
                                    Saya telah memeriksa dan menyetujui perubahan data pemesanan ini.
                                </span>
                            </label>
                            @error('agree_terms')
                                <p class="text-xs text-rose-600">{{ $message }}</p>
                            @enderror

                            <div class="space-y-3">
                                <button type="submit"
                                        class="w-full py-3.5 px-6 rounded-2xl bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-extrabold text-sm shadow-lg shadow-blue-600/20 transition flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                              d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Simpan Perubahan
                                </button>

                                <a href="{{ url()->previous() }}"
                                   class="w-full py-3 px-6 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-sm transition flex items-center justify-center">
                                    Batal
                                </a>
                            </div>
                        </div>
                    </section>

                    <div class="grid grid-cols-2 gap-3 text-xs text-slate-600">
                        <div class="bg-white border border-slate-200 rounded-2xl p-3.5 flex items-center gap-2">
                            <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">✓</span>
                            <span class="font-semibold leading-tight">Data tersimpan aman</span>
                        </div>
                        <div class="bg-white border border-slate-200 rounded-2xl p-3.5 flex items-center gap-2">
                            <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">?</span>
                            <span class="font-semibold leading-tight">Bantuan customer service</span>
                        </div>
                    </div>
                </aside>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('booking-edit-form');
    const packageSelect = document.getElementById('package_id');
    const scheduleSelect = document.getElementById('schedule_id');
    const scheduleWrapper = document.getElementById('schedule_wrapper');
    const dateInput = document.getElementById('departure_date');
    const paxInput = document.getElementById('pax_count');

    const btnMinus = document.getElementById('btn-minus-pax');
    const btnPlus = document.getElementById('btn-plus-pax');

    const summaryTitle = document.getElementById('summary_package_title');
    const summaryDate = document.getElementById('summary_date_text');
    const summaryUnitPrice = document.getElementById('summary_unit_price');
    const summaryPaxCount = document.getElementById('summary_pax_count');
    const summaryTotal = document.getElementById('summary_total_amount');

    const priceBreakdownBox = document.getElementById('price_breakdown_box');
    const customTripNotice = document.getElementById('custom_trip_notice');
    const totalBox = document.getElementById('total_box');

    const MIN_PAX = Number(paxInput.min) || 1;
    const MAX_PAX = Number(paxInput.max) || 100;

    function formatRupiah(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(Number(value) || 0);
    }

    function normalizePax() {
        let pax = Number.parseInt(paxInput.value, 10);
        if (!Number.isFinite(pax)) pax = MIN_PAX;

        pax = Math.min(MAX_PAX, Math.max(MIN_PAX, pax));
        paxInput.value = pax;
        return pax;
    }

    function updateSummary() {
        const selectedOption = packageSelect.selectedOptions[0];
        const isCustom = packageSelect.value === '';
        const unitPrice = Number(selectedOption?.dataset.price || 0);
        const title = selectedOption?.dataset.title || 'Paket Wisata';
        const pax = normalizePax();

        summaryTitle.textContent = title;
        summaryPaxCount.textContent = pax + ' Orang';

        if (isCustom) {
            priceBreakdownBox.classList.add('hidden');
            totalBox.classList.add('hidden');
            customTripNotice.classList.remove('hidden');
        } else {
            priceBreakdownBox.classList.remove('hidden');
            totalBox.classList.remove('hidden');
            customTripNotice.classList.add('hidden');

            summaryUnitPrice.textContent = formatRupiah(unitPrice);
            summaryTotal.textContent = formatRupiah(unitPrice * pax);
        }

        if (dateInput.value) {
            // Gunakan parsing lokal agar tanggal tidak bergeser karena timezone UTC.
            const [year, month, day] = dateInput.value.split('-').map(Number);
            const dateObj = new Date(year, month - 1, day);

            summaryDate.textContent = dateObj.toLocaleDateString('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
        } else {
            summaryDate.textContent = 'Tanggal belum dipilih';
        }
    }

    function filterSchedules(resetValue = false) {
        const packageId = packageSelect.value;
        const options = Array.from(scheduleSelect.options);
        let selectedStillValid = false;

        scheduleWrapper.classList.toggle('hidden', !packageId);

        options.forEach(option => {
            if (!option.value) return;

            const belongsToPackage = option.dataset.package === packageId;
            option.hidden = !belongsToPackage;
            option.disabled = !belongsToPackage;

            if (option.selected && belongsToPackage) {
                selectedStillValid = true;
            }
        });

        if (resetValue || !selectedStillValid) {
            scheduleSelect.value = '';
        }

        // Custom Trip tidak menggunakan jadwal paket.
        scheduleSelect.disabled = !packageId;
    }

    scheduleSelect.addEventListener('change', function () {
        const selected = scheduleSelect.selectedOptions[0];

        if (selected && selected.value && selected.dataset.date) {
            dateInput.value = selected.dataset.date;
        }

        updateSummary();
    });

    packageSelect.addEventListener('change', function () {
        filterSchedules(true);
        updateSummary();
    });

    btnMinus.addEventListener('click', function () {
        paxInput.value = Math.max(MIN_PAX, normalizePax() - 1);
        updateSummary();
    });

    btnPlus.addEventListener('click', function () {
        paxInput.value = Math.min(MAX_PAX, normalizePax() + 1);
        updateSummary();
    });

    paxInput.addEventListener('input', updateSummary);
    paxInput.addEventListener('change', updateSummary);
    dateInput.addEventListener('change', updateSummary);

    form.addEventListener('submit', function (event) {
        normalizePax();

        if (!form.checkValidity()) {
            event.preventDefault();
            form.reportValidity();
            return;
        }

        const selectedSchedule = scheduleSelect.selectedOptions[0];
        if (selectedSchedule && selectedSchedule.value &&
            selectedSchedule.dataset.package !== packageSelect.value) {
            event.preventDefault();
            alert('Jadwal keberangkatan tidak sesuai dengan paket wisata yang dipilih.');
        }
    });

    // Inisialisasi tanpa menghapus jadwal yang sudah tersimpan.
    filterSchedules(false);
    updateSummary();
});
</script>
@endsection
