@extends('layouts.backend.v3.users.app')
 {{-- Sesuaikan dengan layout frontend Anda --}}

@section('title', 'Pemesanan Paket Wisata')

@section('content')
@php
    $selectedPackage = old('v3_tour_package_id', request('package_id', ''));
    $selectedSchedule = old('v3_package_schedule_id', request('schedule_id', ''));
@endphp

<div class="min-h-screen bg-slate-50/80 py-10 sm:py-14">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- HEADER & STEP INDICATOR --}}
        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-500 hover:text-blue-600 transition mb-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>Kembali ke Detail Paket</span>
                </a>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Lengkapi Data Pemesanan
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Isi formulir di bawah ini untuk mengamankan kuota perjalanan wisata Anda.
                </p>
            </div>

            {{-- Indikator Langkah --}}
            <div class="flex items-center gap-2 bg-white px-4 py-2.5 rounded-2xl border border-slate-200/80 shadow-xs text-xs font-bold">
                <span class="flex items-center gap-1.5 text-blue-600">
                    <span class="w-6 h-6 rounded-full bg-blue-600 text-white flex items-center justify-center text-[11px]">1</span>
                    <span>Data Pemesan</span>
                </span>
                <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="flex items-center gap-1.5 text-slate-400">
                    <span class="w-6 h-6 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center text-[11px]">2</span>
                    <span>Pembayaran</span>
                </span>
                <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="flex items-center gap-1.5 text-slate-400">
                    <span class="w-6 h-6 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center text-[11px]">3</span>
                    <span>E-Ticket</span>
                </span>
            </div>
        </div>

        {{-- ALERT VALIDASI ERROR --}}
        @if($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 flex items-start gap-3.5 shadow-xs">
                <div class="w-9 h-9 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-rose-800 text-sm">Mohon periksa kembali data Anda:</p>
                    <ul class="list-disc ml-4 mt-1.5 text-xs text-rose-700 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('users.bookings.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                {{-- KOLOM KIRI (7 KOLOM): FORM DATA PEMESAN & PERJALANAN --}}
                <div class="lg:col-span-7 space-y-6">

                    {{-- 1. PILIHAN PAKET & JADWAL --}}
                    <section class="bg-white border border-slate-200/80 rounded-3xl shadow-xs overflow-hidden">
                        <div class="px-6 py-5 border-b border-slate-100 flex items-center gap-3.5">
                            <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0 border border-emerald-100">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="font-extrabold text-slate-900 text-base">Detail Paket & Jadwal</h2>
                                <p class="text-xs text-slate-500 mt-0.5">Pilih paket beserta jadwal keberangkatan, lalu tentukan jumlah peserta.</p>
                            </div>
                        </div>

                        <div class="p-6 space-y-5">
                            {{-- Pilih Paket Wisata --}}
                            <div>
                                <label for="package_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                                    Pilih Paket Wisata <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <select name="v3_tour_package_id" id="package_id"
                                        class="w-full appearance-none pl-4 pr-10 py-3 text-sm font-semibold text-slate-800 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition cursor-pointer">
                                        <option value="" data-price="0" data-title="Custom Trip (Request Rute Khusus)">
                                            ✨ Custom Trip (Request Rute & Jadwal Sendiri)
                                        </option>

                                        @foreach($packages as $package)
                                            <option value="{{ $package->id }}"
                                                data-price="{{ $package->price ?? 0 }}"
                                                data-title="{{ $package->title }}"
                                                @selected($selectedPackage == $package->id)>
                                                {{ $package->title }} — Rp {{ number_format($package->price ?? 0, 0, ',', '.') }}/org
                                            </option>
                                        @endforeach
                                    </select>
                                    <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </span>
                                </div>
                            </div>

                            {{-- Jadwal Keberangkatan Paket (Muncul jika bukan Custom Trip) --}}
                            <div id="schedule_wrapper">
                                <label for="schedule_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                                    Jadwal Keberangkatan
                                </label>
                                <div class="relative">
                                    <select name="v3_package_schedule_id" id="schedule_id"
                                        class="w-full appearance-none pl-4 pr-10 py-3 text-sm text-slate-800 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition cursor-pointer">
                                        <option value="">-- Pilih Jadwal Keberangkatan --</option>

                                        @foreach($schedules as $schedule)
                                            <option value="{{ $schedule->id }}"
                                                data-package="{{ $schedule->v3_tour_package_id }}"
                                                data-date="{{ $schedule->departure_date }}"
                                                @selected($selectedSchedule == $schedule->id)>
                                                {{ \Carbon\Carbon::parse($schedule->departure_date)->translatedFormat('d F Y') }}
                                                @if(isset($schedule->available_seats))
                                                    (Sisa {{ $schedule->available_seats }} kuota)
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </span>
                                </div>
                            </div>

                            {{-- Tanggal keberangkatan diambil dari jadwal yang dipilih pada Paket Wisata. --}}
                            {{-- Hidden input dipertahankan agar tetap kompatibel jika controller masih membaca departure_date. --}}
                            <input type="hidden" name="departure_date" id="departure_date" value="{{ old('departure_date') }}">

                            {{-- Stepper Jumlah Peserta --}}
                            <div>
                                <label for="pax_count" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                                    Jumlah Peserta <span class="text-rose-500">*</span>
                                </label>
                                <div class="flex items-center bg-slate-50/70 border border-slate-200 rounded-xl p-1 focus-within:bg-white focus-within:border-blue-500 focus-within:ring-4 focus-within:ring-blue-500/10 transition">
                                    <button type="button" id="btn-minus-pax"
                                        class="w-10 h-10 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 hover:text-slate-900 flex items-center justify-center font-bold transition cursor-pointer">
                                        &minus;
                                    </button>
                                    <input type="number" name="pax_count" id="pax_count"
                                        min="1" max="100" required
                                        value="{{ old('pax_count', 1) }}"
                                        class="w-full text-center text-sm font-extrabold text-slate-900 bg-transparent border-0 focus:outline-none">
                                    <button type="button" id="btn-plus-pax"
                                        class="w-10 h-10 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 hover:text-slate-900 flex items-center justify-center font-bold transition cursor-pointer">
                                        +
                                    </button>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- 2. DATA KONTAK PEMESAN --}}
                    <section class="bg-white border border-slate-200/80 rounded-3xl shadow-xs overflow-hidden">
                        <div class="px-6 py-5 border-b border-slate-100 flex items-center gap-3.5">
                            <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 border border-blue-100">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="font-extrabold text-slate-900 text-base">Data Kontak Pemesan</h2>
                                <p class="text-xs text-slate-500 mt-0.5">E-Ticket dan konfirmasi jadwal akan dikirim ke kontak ini.</p>
                            </div>
                        </div>

                        <div class="p-6 space-y-5">
                            <div>
                                <label for="customer_name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                                    Nama Lengkap (Sesuai KTP/Paspor) <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </span>
                                    <input type="text" id="customer_name" name="customer_name"
                                        value="{{ old('customer_name', auth()->user()->name ?? '') }}"
                                        placeholder="Masukkan nama lengkap Anda"
                                        required maxlength="150"
                                        class="w-full pl-10 pr-4 py-3 text-sm text-slate-800 bg-slate-50/70 border border-slate-200 rounded-xl placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="customer_phone" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                                        Nomor WhatsApp Aktif <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                            </svg>
                                        </span>
                                        <input type="tel" id="customer_phone" name="customer_phone"
                                            value="{{ old('customer_phone', auth()->user()->phone ?? '') }}"
                                            placeholder="0812-3456-7890"
                                            required maxlength="30"
                                            class="w-full pl-10 pr-4 py-3 text-sm text-slate-800 bg-slate-50/70 border border-slate-200 rounded-xl placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition">
                                    </div>
                                </div>

                                <div>
                                    <label for="customer_email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                                        Alamat Email <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                        </span>
                                        <input type="email" id="customer_email" name="customer_email"
                                            value="{{ old('customer_email', auth()->user()->email ?? '') }}"
                                            placeholder="nama@email.com"
                                            required
                                            class="w-full pl-10 pr-4 py-3 text-sm text-slate-800 bg-slate-50/70 border border-slate-200 rounded-xl placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition">
                                    </div>
                                </div>
                            </div>

                            {{-- Permintaan Khusus --}}
                            <div>
                                <label for="special_notes" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                                    Permintaan Khusus / Titik Jemput <span class="text-slate-400 font-normal normal-case">(Opsional)</span>
                                </label>
                                <textarea id="special_notes" name="special_notes" rows="3"
                                    placeholder="Tuliskan lokasi penjemputan (Hotel/Stasiun/Bandara), kebutuhan makanan vegetarian, atau catatan lainnya..."
                                    class="w-full px-4 py-3 text-sm text-slate-800 bg-slate-50/70 border border-slate-200 rounded-xl placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition leading-relaxed">{{ old('special_notes') }}</textarea>
                            </div>
                        </div>
                    </section>

                </div>

                {{-- KOLOM KANAN (5 KOLOM): RINGKASAN PESANAN & PEMBAYARAN (STICKY) --}}
                <div class="lg:col-span-5 space-y-6 lg:sticky lg:top-8">

                    <section class="bg-white border border-slate-200/80 rounded-3xl shadow-sm overflow-hidden">
                        <div class="p-6 bg-slate-900 text-white">
                            <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-500/20 text-blue-300 border border-blue-400/20 mb-2">
                                Ringkasan Reservasi
                            </span>
                            <h3 id="summary_package_title" class="text-lg font-extrabold leading-snug">
                                Custom Trip (Request Rute Khusus)
                            </h3>
                            <p id="summary_date_text" class="text-xs text-slate-400 mt-1.5 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>Tanggal belum dipilih</span>
                            </p>
                        </div>

                        <div class="p-6 space-y-5">
                            {{-- Rincian Harga --}}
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

                            {{-- Pesan Khusus Jika Custom Trip --}}
                            <div id="custom_trip_notice" class="hidden p-4 rounded-2xl bg-amber-50 border border-amber-200/80 text-xs text-amber-800 leading-relaxed">
                                <p class="font-bold mb-1">✨ Informasi Custom Trip</p>
                                Tim konsultan perjalanan kami akan menghitung estimasi biaya terbaik sesuai rute & jumlah peserta Anda dan menghubungi via WhatsApp maksimal 1x24 jam.
                            </div>

                            {{-- Total Pembayaran --}}
                            <div id="total_box" class="pt-4 border-t border-dashed border-slate-200 flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Pembayaran</p>
                                    <p class="text-[11px] text-slate-400">Sudah termasuk pajak</p>
                                </div>
                                <p id="summary_total_amount" class="text-2xl font-extrabold text-blue-600 tracking-tight">
                                    Rp 0
                                </p>
                            </div>

                            {{-- Persetujuan Syarat & Ketentuan --}}
                            <label class="flex items-start gap-3 pt-2 cursor-pointer select-none">
                                <input type="checkbox" name="agree_terms" value="1" required
                                    class="mt-0.5 w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                <span class="text-xs text-slate-500 leading-relaxed">
                                    Saya menyetujui <a href="#" class="text-blue-600 font-semibold hover:underline">Syarat & Ketentuan</a> serta kebijakan pembatalan perjalanan wisata yang berlaku.
                                </span>
                            </label>

                            {{-- Tombol Submit Pemesanan --}}
                            <button type="submit"
                                class="w-full py-3.5 px-6 rounded-2xl bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-extrabold text-sm shadow-lg shadow-blue-600/25 transition flex items-center justify-center gap-2 cursor-pointer">
                                <span>Lanjutkan Pemesanan</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </button>
                        </div>
                    </section>

                    {{-- TRUST BADGES --}}
                    <div class="grid grid-cols-2 gap-3 text-xs text-slate-600">
                        <div class="bg-white border border-slate-200/80 rounded-2xl p-3.5 flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            </div>
                            <span class="font-semibold leading-tight">Transaksi Aman & Terverifikasi</span>
                        </div>

                        <div class="bg-white border border-slate-200/80 rounded-2xl p-3.5 flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                            </div>
                            <span class="font-semibold leading-tight">Bantuan CS 24/7 via WhatsApp</span>
                        </div>
                    </div>

                </div>

            </div>
        </form>
    </div>
</div>

<script>
(function () {
    'use strict';

    function initBookingForm() {
        const packageSelect = document.getElementById('package_id');
        const scheduleSelect = document.getElementById('schedule_id');
        const scheduleWrapper = document.getElementById('schedule_wrapper');
        const departureDateInput = document.getElementById('departure_date');
        const paxInput = document.getElementById('pax_count');

        const btnMinus = document.getElementById('btn-minus-pax');
        const btnPlus = document.getElementById('btn-plus-pax');

        const summaryTitle = document.getElementById('summary_package_title');
        const summaryDateElement = document.getElementById('summary_date_text');
        const summaryDateText = summaryDateElement
            ? summaryDateElement.querySelector('span')
            : null;
        const summaryUnitPrice = document.getElementById('summary_unit_price');
        const summaryPaxCount = document.getElementById('summary_pax_count');
        const summaryTotal = document.getElementById('summary_total_amount');

        const priceBreakdownBox = document.getElementById('price_breakdown_box');
        const customTripNotice = document.getElementById('custom_trip_notice');
        const totalBox = document.getElementById('total_box');

        // Hentikan inisialisasi dengan pesan yang jelas jika struktur HTML belum lengkap.
        const requiredElements = {
            packageSelect,
            scheduleSelect,
            scheduleWrapper,
            departureDateInput,
            paxInput,
            btnMinus,
            btnPlus,
            summaryTitle,
            summaryDateText,
            summaryUnitPrice,
            summaryPaxCount,
            summaryTotal,
            priceBreakdownBox,
            customTripNotice,
            totalBox
        };

        const missingElements = Object.keys(requiredElements).filter(function (key) {
            return !requiredElements[key];
        });

        if (missingElements.length > 0) {
            console.error(
                'Booking form tidak dapat diinisialisasi. Elemen HTML tidak ditemukan:',
                missingElements.join(', ')
            );
            return;
        }

        const MIN_PAX = 1;
        const MAX_PAX = 100;

        function formatRupiah(value) {
            const amount = Number.isFinite(value) ? value : 0;
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }).format(amount);
        }

        function getSelectedPackageOption() {
            return packageSelect.options[packageSelect.selectedIndex] || null;
        }

        function getSelectedScheduleOption() {
            return scheduleSelect.options[scheduleSelect.selectedIndex] || null;
        }

        function getPaxCount() {
            let pax = parseInt(paxInput.value, 10);

            if (!Number.isFinite(pax)) {
                pax = MIN_PAX;
            }

            pax = Math.min(MAX_PAX, Math.max(MIN_PAX, pax));
            paxInput.value = pax;

            return pax;
        }

        function getDateOnly(dateValue) {
            if (!dateValue) return '';

            // Ambil hanya YYYY-MM-DD, meskipun data dari database berisi jam.
            // Mendukung format: YYYY-MM-DD, YYYY-MM-DD HH:mm:ss, dan ISO YYYY-MM-DDTHH:mm:ss.
            const value = String(dateValue).trim();
            const match = value.match(/^(\d{4}-\d{2}-\d{2})/);

            return match ? match[1] : '';
        }

        function formatDepartureDate(dateValue) {
            const dateOnly = getDateOnly(dateValue);
            if (!dateOnly) return '';

            // Parsing manual menghindari pergeseran tanggal akibat timezone UTC.
            const parts = dateOnly.split('-');
            const year = Number(parts[0]);
            const month = Number(parts[1]);
            const day = Number(parts[2]);

            if (!year || !month || !day) return '';

            const date = new Date(year, month - 1, day);
            if (Number.isNaN(date.getTime())) return '';

            // Gunakan toLocaleDateString, bukan toLocaleString/toLocaleTimeString,
            // agar ringkasan hanya menampilkan tanggal tanpa pukul/jam.
            return date.toLocaleDateString('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
        }

        function filterSchedules(resetSelection) {
            const packageId = packageSelect.value;
            const isCustomTrip = packageId === '';

            scheduleWrapper.classList.toggle('hidden', isCustomTrip);

            Array.from(scheduleSelect.options).forEach(function (option) {
                if (option.value === '') {
                    option.hidden = false;
                    option.disabled = false;
                    return;
                }

                const belongsToPackage = option.dataset.package === packageId;
                option.hidden = !belongsToPackage;
                option.disabled = !belongsToPackage;
            });

            if (resetSelection || isCustomTrip) {
                scheduleSelect.value = '';
            } else {
                const selectedSchedule = getSelectedScheduleOption();

                // Jangan gunakan jadwal yang bukan milik paket yang sedang dipilih.
                if (
                    selectedSchedule &&
                    selectedSchedule.value !== '' &&
                    selectedSchedule.dataset.package !== packageId
                ) {
                    scheduleSelect.value = '';
                }
            }
        }

        function updateSummary() {
            const packageOption = getSelectedPackageOption();
            const isCustomTrip = packageSelect.value === '';
            const unitPrice = packageOption
                ? Math.max(0, Number(packageOption.dataset.price) || 0)
                : 0;
            const packageTitle = packageOption && packageOption.dataset.title
                ? packageOption.dataset.title
                : 'Paket Wisata';
            const pax = getPaxCount();

            summaryTitle.textContent = packageTitle;
            summaryPaxCount.textContent = pax + ' Orang';

            if (isCustomTrip) {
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

            const scheduleOption = getSelectedScheduleOption();
            let departureDate = '';

            if (
                !isCustomTrip &&
                scheduleOption &&
                scheduleOption.value !== '' &&
                scheduleOption.dataset.package === packageSelect.value
            ) {
                departureDate = getDateOnly(scheduleOption.dataset.date || '');
            }

            // Nilai ini hanya dikirim ke controller; pengguna tidak perlu mengisi tanggal lagi.
            departureDateInput.value = departureDate;

            if (departureDate) {
                summaryDateText.textContent = formatDepartureDate(departureDate);
            } else if (isCustomTrip) {
                summaryDateText.textContent = 'Tanggal ditentukan setelah konsultasi';
            } else {
                summaryDateText.textContent = 'Silakan pilih jadwal keberangkatan';
            }
        }

        packageSelect.addEventListener('change', function () {
            filterSchedules(true);
            updateSummary();
        });

        scheduleSelect.addEventListener('change', updateSummary);
        paxInput.addEventListener('input', updateSummary);
        paxInput.addEventListener('change', updateSummary);

        btnMinus.addEventListener('click', function () {
            const currentPax = getPaxCount();
            paxInput.value = Math.max(MIN_PAX, currentPax - 1);
            updateSummary();
        });

        btnPlus.addEventListener('click', function () {
            const currentPax = getPaxCount();
            paxInput.value = Math.min(MAX_PAX, currentPax + 1);
            updateSummary();
        });

        // Atur opsi jadwal saat halaman pertama kali dibuka, termasuk ketika validasi gagal.
        filterSchedules(false);
        updateSummary();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initBookingForm, { once: true });
    } else {
        initBookingForm();
    }
})();
</script>
@endsection