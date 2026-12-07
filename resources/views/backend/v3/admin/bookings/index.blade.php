@extends('layouts.backend.v3.admin.app')

@section('title', 'Dashboard Admin - Bookings')

@section('content')
<main class="flex-1 min-w-0 overflow-y-auto bg-slate-50/90">

    {{-- HEADER --}}
    <header class="bg-white border-b border-slate-200/80 px-6 py-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-blue-600 text-white flex items-center justify-center shadow-md shadow-blue-600/20 flex-shrink-0">
                    <i class="fas fa-suitcase-rolling text-lg"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                        Bookings & Reservasi
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                        Kelola daftar pemesanan, status pembayaran, dan jadwal keberangkatan wisatawan.
                    </p>
                </div>
            </div>

            <a href="{{ route('admin.bookings.create') }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 text-white hover:bg-blue-700 active:bg-blue-800 font-bold text-sm shadow-sm shadow-blue-600/20 transition">
                <i class="fas fa-plus text-xs"></i>
                <span>Tambah Booking</span>
            </a>
        </div>
    </header>

    <div class="p-6 space-y-6">

        {{-- ALERTS --}}
        @if(session('success'))
            <div id="alert-success" class="flex items-center justify-between p-4 rounded-2xl bg-emerald-50 border border-emerald-200/80 text-emerald-800 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-check text-sm"></i>
                    </div>
                    <p class="text-sm font-semibold">{{ session('success') }}</p>
                </div>
                <button type="button" onclick="document.getElementById('alert-success').remove()" class="text-emerald-600 hover:text-emerald-900 p-1.5 rounded-lg hover:bg-emerald-100/70 transition">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </div>
        @endif

        @if(session('info'))
            <div id="alert-info" class="flex items-center justify-between p-4 rounded-2xl bg-blue-50 border border-blue-200/80 text-blue-800 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-info text-sm"></i>
                    </div>
                    <p class="text-sm font-semibold">{{ session('info') }}</p>
                </div>
                <button type="button" onclick="document.getElementById('alert-info').remove()" class="text-blue-600 hover:text-blue-900 p-1.5 rounded-lg hover:bg-blue-100/70 transition">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </div>
        @endif

        {{-- STATISTICS CARDS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                            Total Booking
                        </p>
                        <h2 class="text-3xl font-extrabold text-slate-900 mt-2">
                            {{ number_format($totalBookings) }}
                        </h2>
                        <p class="text-xs text-slate-400 mt-1">Seluruh transaksi tercatat</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center border border-blue-100">
                        <i class="fas fa-calendar-check text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-amber-600">
                            Menunggu Konfirmasi
                        </p>
                        <h2 class="text-3xl font-extrabold text-slate-900 mt-2">
                            {{ number_format($pendingBookings) }}
                        </h2>
                        <p class="text-xs text-slate-400 mt-1">Status pending</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-100">
                        <i class="fas fa-clock text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-emerald-600">
                            Booking Terkonfirmasi
                        </p>
                        <h2 class="text-3xl font-extrabold text-slate-900 mt-2">
                            {{ number_format($confirmedBookings) }}
                        </h2>
                        <p class="text-xs text-slate-400 mt-1">Siap diberangkatkan</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100">
                        <i class="fas fa-check-circle text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-indigo-600">
                            Pembayaran Diterima
                        </p>
                        <h2 class="text-2xl font-extrabold text-slate-900 mt-2">
                            Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                        </h2>
                        <p class="text-xs text-slate-400 mt-1">Akumulasi dana masuk</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center border border-indigo-100">
                        <i class="fas fa-wallet text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- FILTER BAR (TERTATA RAPI) --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-5 py-3.5 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-600">
                    <i class="fas fa-sliders-h text-blue-600"></i>
                    <span>Filter & Pencarian Data</span>
                </div>
                @if(request()->hasAny(['search', 'booking_status', 'payment_status', 'date_from', 'date_to']))
                    <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-2.5 py-0.5 rounded-full">
                        Filter Aktif
                    </span>
                @endif
            </div>

            <form method="GET" action="{{ route('admin.bookings.index') }}" class="p-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">

                    {{-- Pencarian --}}
                    <div class="sm:col-span-2 lg:col-span-4">
                        <label for="search" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                            Cari Booking / Wisatawan
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fas fa-search text-xs"></i>
                            </span>
                            <input type="text" id="search" name="search"
                                value="{{ request('search') }}"
                                placeholder="Kode booking, nama, atau no. HP..."
                                class="w-full pl-9 pr-4 py-2.5 text-sm text-slate-800 bg-slate-50/70 border border-slate-200 rounded-xl placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition">
                        </div>
                    </div>

                    {{-- Status Booking --}}
                    <div class="lg:col-span-2">
                        <label for="booking_status" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                            Status Booking
                        </label>
                        <div class="relative">
                            <select id="booking_status" name="booking_status"
                                class="w-full appearance-none pl-3.5 pr-9 py-2.5 text-sm text-slate-800 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition cursor-pointer">
                                <option value="">Semua Status</option>
                                @foreach(['pending','confirmed','completed','cancelled'] as $status)
                                    <option value="{{ $status }}"
                                        @selected(request('booking_status') === $status)>
                                        {{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                                <i class="fas fa-chevron-down text-xs"></i>
                            </span>
                        </div>
                    </div>

                    {{-- Status Pembayaran --}}
                    <div class="lg:col-span-2">
                        <label for="payment_status" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                            Pembayaran
                        </label>
                        <div class="relative">
                            <select id="payment_status" name="payment_status"
                                class="w-full appearance-none pl-3.5 pr-9 py-2.5 text-sm text-slate-800 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition cursor-pointer">
                                <option value="">Semua</option>
                                @foreach(['unpaid','dp_50','paid','refunded','cancelled'] as $status)
                                    <option value="{{ $status }}"
                                        @selected(request('payment_status') === $status)>
                                        {{ str_replace('_', ' ', strtoupper($status)) }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                                <i class="fas fa-chevron-down text-xs"></i>
                            </span>
                        </div>
                    </div>

                    {{-- Keberangkatan Dari --}}
                    <div class="lg:col-span-2">
                        <label for="date_from" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                            Dari Tanggal
                        </label>
                        <input type="date" id="date_from" name="date_from"
                            value="{{ request('date_from') }}"
                            class="w-full px-3.5 py-2.5 text-sm text-slate-800 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition">
                    </div>

                    {{-- Keberangkatan Sampai --}}
                    <div class="lg:col-span-2">
                        <label for="date_to" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                            Sampai Tanggal
                        </label>
                        <input type="date" id="date_to" name="date_to"
                            value="{{ request('date_to') }}"
                            class="w-full px-3.5 py-2.5 text-sm text-slate-800 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition">
                    </div>
                </div>

                {{-- Tombol Filter & Reset --}}
                <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    @if(request()->hasAny(['search', 'booking_status', 'payment_status', 'date_from', 'date_to']))
                        <a href="{{ route('admin.bookings.index') }}"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-600 text-xs font-bold hover:bg-slate-50 hover:text-rose-600 transition">
                            <i class="fas fa-undo-alt"></i>
                            <span>Reset Filter</span>
                        </a>
                    @endif

                    <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 shadow-sm transition cursor-pointer">
                        <i class="fas fa-filter"></i>
                        <span>Terapkan Filter</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- DATA TABLE --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">

            <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="font-bold text-slate-800 text-base">
                        Data Pemesanan Wisatawan
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Menampilkan {{ $bookings->count() }} dari {{ $bookings->total() }} total transaksi reservasi.
                    </p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm whitespace-nowrap text-left border-collapse">

                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-4">Kode Booking</th>
                            <th class="px-5 py-4">Wisatawan</th>
                            <th class="px-5 py-4">Paket Wisata</th>
                            <th class="px-5 py-4 text-center">Peserta</th>
                            <th class="px-5 py-4">Keberangkatan</th>
                            <th class="px-5 py-4 text-right">Total Tagihan</th>
                            <th class="px-5 py-4 text-right">Dibayar</th>
                            <th class="px-5 py-4 text-center">Pembayaran</th>
                            <th class="px-5 py-4 text-center">Status</th>
                            <th class="px-5 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($bookings as $booking)

                            <tr class="hover:bg-slate-50/90 transition group">

                                {{-- Kode Booking --}}
                                <td class="px-5 py-4">
                                    <a href="{{ route('admin.bookings.show', $booking) }}"
                                        class="inline-flex items-center gap-1.5 font-mono font-bold text-blue-600 bg-blue-50/70 hover:bg-blue-100 px-2.5 py-1 rounded-lg transition">
                                        <span>{{ $booking->booking_code }}</span>
                                    </a>
                                    <p class="text-[11px] text-slate-400 mt-1.5">
                                        Dibuat: {{ $booking->created_at->format('d M Y') }}
                                    </p>
                                </td>

                                {{-- Wisatawan --}}
                                <td class="px-5 py-4">
                                    <p class="font-bold text-slate-800">
                                        {{ $booking->customer_name }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-0.5 flex items-center gap-1.5">
                                        <i class="fas fa-phone-alt text-[10px] text-slate-400"></i>
                                        <span>{{ $booking->customer_phone }}</span>
                                    </p>
                                </td>

                                {{-- Paket Wisata --}}
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-800 max-w-[220px] truncate" title="{{ $booking->tourPackage?->title ?? 'Custom Trip' }}">
                                        {{ $booking->tourPackage?->title ?? 'Custom Trip' }}
                                    </p>
                                    <span class="inline-block text-[10px] font-mono font-bold uppercase tracking-wider text-slate-500 bg-slate-100 px-2 py-0.5 rounded mt-1">
                                        {{ $booking->tourPackage?->code ?? 'CUSTOM' }}
                                    </span>
                                </td>

                                {{-- Pax --}}
                                <td class="px-5 py-4 text-center">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold">
                                        <i class="fas fa-user text-[10px] text-slate-400"></i>
                                        {{ $booking->pax_count }}
                                    </span>
                                </td>

                                {{-- Keberangkatan --}}
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2 text-slate-700 font-medium">
                                        <i class="far fa-calendar text-slate-400 text-xs"></i>
                                        <span>{{ $booking->departure_date->format('d M Y') }}</span>
                                    </div>
                                </td>

                                {{-- Total --}}
                                <td class="px-5 py-4 text-right font-bold text-slate-800">
                                    Rp {{ number_format($booking->total_amount, 0, ',', '.') }}
                                </td>

                                {{-- Dibayar --}}
                                <td class="px-5 py-4 text-right font-bold text-emerald-600">
                                    Rp {{ number_format($booking->paid_amount, 0, ',', '.') }}
                                </td>

                                {{-- Status Pembayaran --}}
                                <td class="px-5 py-4 text-center">
                                    @php
                                        $paymentStyles = [
                                            'unpaid'    => ['bg' => 'bg-rose-50 text-rose-700 border-rose-200/80', 'dot' => 'bg-rose-500'],
                                            'dp_50'     => ['bg' => 'bg-amber-50 text-amber-700 border-amber-200/80', 'dot' => 'bg-amber-500'],
                                            'paid'      => ['bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80', 'dot' => 'bg-emerald-500'],
                                            'refunded'  => ['bg' => 'bg-purple-50 text-purple-700 border-purple-200/80', 'dot' => 'bg-purple-500'],
                                            'cancelled' => ['bg' => 'bg-slate-100 text-slate-600 border-slate-200', 'dot' => 'bg-slate-400'],
                                        ];
                                        $pStyle = $paymentStyles[$booking->payment_status] ?? ['bg' => 'bg-slate-100 text-slate-600 border-slate-200', 'dot' => 'bg-slate-400'];
                                    @endphp

                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold border {{ $pStyle['bg'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $pStyle['dot'] }}"></span>
                                        {{ str_replace('_', ' ', strtoupper($booking->payment_status)) }}
                                    </span>
                                </td>

                                {{-- Status Booking --}}
                                <td class="px-5 py-4 text-center">
                                    @php
                                        $bookingStyles = [
                                            'pending'   => ['bg' => 'bg-amber-50 text-amber-700 border-amber-200/80', 'dot' => 'bg-amber-500'],
                                            'confirmed' => ['bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80', 'dot' => 'bg-emerald-500'],
                                            'completed' => ['bg' => 'bg-blue-50 text-blue-700 border-blue-200/80', 'dot' => 'bg-blue-500'],
                                            'cancelled' => ['bg' => 'bg-rose-50 text-rose-700 border-rose-200/80', 'dot' => 'bg-rose-500'],
                                        ];
                                        $bStyle = $bookingStyles[$booking->booking_status] ?? ['bg' => 'bg-slate-100 text-slate-600 border-slate-200', 'dot' => 'bg-slate-400'];
                                    @endphp

                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold border {{ $bStyle['bg'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $bStyle['dot'] }}"></span>
                                        {{ ucfirst($booking->booking_status) }}
                                    </span>
                                </td>

                                {{-- Aksi --}}
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{ route('admin.bookings.show', $booking) }}"
                                            title="Lihat Detail"
                                            class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-500 hover:text-blue-600 hover:bg-blue-50 transition">
                                            <i class="fas fa-eye text-xs"></i>
                                        </a>

                                        <a href="{{ route('admin.bookings.edit', $booking) }}"
                                            title="Edit Booking"
                                            class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-500 hover:text-amber-600 hover:bg-amber-50 transition">
                                            <i class="fas fa-edit text-xs"></i>
                                        </a>

                                        <button type="button"
                                            onclick="openDeleteBookingModal('{{ route('admin.bookings.destroy', $booking) }}', '{{ addslashes($booking->booking_code . ' - ' . $booking->customer_name) }}')"
                                            title="Hapus Booking"
                                            class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                                            <i class="fas fa-trash-alt text-xs"></i>
                                        </button>
                                    </div>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="10" class="px-5 py-16 text-center">
                                    <div class="max-w-xs mx-auto">
                                        <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                            <i class="fas fa-calendar-times text-2xl"></i>
                                        </div>
                                        <p class="font-bold text-slate-800 text-sm">
                                            Belum ada data booking
                                        </p>
                                        <p class="text-xs text-slate-500 mt-1">
                                            Data transaksi tidak ditemukan atau belum ada pemesanan yang dicatat.
                                        </p>
                                        <a href="{{ route('admin.bookings.create') }}"
                                            class="mt-4 inline-flex items-center gap-1.5 text-xs font-bold text-blue-600 hover:text-blue-700">
                                            <i class="fas fa-plus"></i>
                                            <span>Buat Booking Baru</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if($bookings->hasPages())
                <div class="px-6 py-4 bg-slate-50/70 border-t border-slate-200/80">
                    {{ $bookings->links() }}
                </div>
            @endif

        </div>

    </div>
</main>

{{-- MODAL KONFIRMASI HAPUS KUSTOM --}}
<div id="delete-booking-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200">
        <div class="flex items-center gap-3.5 text-rose-600 mb-3">
            <div class="w-10 h-10 rounded-xl bg-rose-100 flex items-center justify-center flex-shrink-0">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h3 class="text-lg font-extrabold text-slate-900">Hapus Data Booking?</h3>
        </div>
        <p class="text-sm text-slate-600 leading-relaxed">
            Apakah Anda yakin ingin menghapus booking <strong id="delete-booking-label" class="text-slate-900"></strong> beserta seluruh riwayat pembayarannya? Tindakan ini tidak dapat dibatalkan.
        </p>
        <form id="delete-booking-form" method="POST" class="mt-6 flex justify-end gap-2.5">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeDeleteBookingModal()"
                class="px-4 py-2.5 text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition cursor-pointer">
                Batal
            </button>
            <button type="submit"
                class="px-4 py-2.5 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-xl shadow-sm transition cursor-pointer">
                Ya, Hapus Permanen
            </button>
        </form>
    </div>
</div>

<script>
    function openDeleteBookingModal(actionUrl, label) {
        document.getElementById('delete-booking-form').action = actionUrl;
        document.getElementById('delete-booking-label').textContent = label;
        const modal = document.getElementById('delete-booking-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDeleteBookingModal() {
        const modal = document.getElementById('delete-booking-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection