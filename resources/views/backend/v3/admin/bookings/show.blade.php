
@extends('layouts.backend.v3.admin.app')

@section('title', 'Detail Booking')

@section('content')
<main class="flex-1 min-w-0 overflow-y-auto bg-slate-50 p-6">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center
                md:justify-between gap-4 mb-6">

        <div>
            <a href="{{ route('admin.bookings.index') }}"
                class="text-sm text-slate-500 hover:text-blue-600">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>

            <h1 class="text-2xl font-bold text-slate-800 mt-3">
                Detail Booking
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                {{ $booking->booking_code }}
            </p>
        </div>

        <a href="{{ route('admin.bookings.edit', $booking) }}"
            class="px-5 py-3 rounded-xl bg-blue-600 text-white
            font-semibold text-sm hover:bg-blue-700">
            <i class="fas fa-edit mr-2"></i>
            Edit Booking
        </a>

    </div>

    @if(session('success'))
        <div class="mb-5 p-4 rounded-xl bg-emerald-50
                    border border-emerald-200 text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('info'))
        <div class="mb-5 p-4 rounded-xl bg-blue-50
                    border border-blue-200 text-blue-700">
            {{ session('info') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-rose-50
                    border border-rose-200 text-rose-700">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- CUSTOMER & PACKAGE --}}
        <div class="xl:col-span-2 space-y-6">

            <section class="bg-white border border-slate-200
                            rounded-2xl p-6">

                <h3 class="font-bold text-slate-800 text-lg mb-5">
                    Informasi Wisatawan
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    <div>
                        <p class="text-xs text-slate-400">
                            Nama Lengkap
                        </p>
                        <p class="font-semibold text-slate-800 mt-1">
                            {{ $booking->customer_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">
                            Nomor Telepon
                        </p>
                        <p class="font-semibold text-slate-800 mt-1">
                            {{ $booking->customer_phone }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">
                            Email
                        </p>
                        <p class="font-semibold text-slate-800 mt-1">
                            {{ $booking->customer_email ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">
                            Jumlah Peserta
                        </p>
                        <p class="font-semibold text-slate-800 mt-1">
                            {{ $booking->pax_count }} Orang
                        </p>
                    </div>

                </div>

            </section>

            <section class="bg-white border border-slate-200
                            rounded-2xl p-6">

                <h3 class="font-bold text-slate-800 text-lg mb-5">
                    Informasi Perjalanan
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    <div>
                        <p class="text-xs text-slate-400">
                            Paket Wisata
                        </p>
                        <p class="font-semibold text-slate-800 mt-1">
                            {{ $booking->tourPackage?->title ?? 'Custom Trip' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">
                            Kode Paket
                        </p>
                        <p class="font-semibold text-slate-800 mt-1">
                            {{ $booking->tourPackage?->code ?? 'CUSTOM' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">
                            Tanggal Keberangkatan
                        </p>
                        <p class="font-semibold text-slate-800 mt-1">
                            {{ $booking->departure_date->format('d F Y') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">
                            Tanggal Pemesanan
                        </p>
                        <p class="font-semibold text-slate-800 mt-1">
                            {{ $booking->created_at->format('d F Y H:i') }}
                        </p>
                    </div>

                </div>

                @if($booking->special_notes)
                    <div class="mt-6 p-4 bg-slate-50 rounded-xl">
                        <p class="text-xs text-slate-400 mb-2">
                            Catatan Khusus
                        </p>
                        <p class="text-sm text-slate-700">
                            {{ $booking->special_notes }}
                        </p>
                    </div>
                @endif

            </section>

            {{-- PAYMENT HISTORY --}}
            <section class="bg-white border border-slate-200
                            rounded-2xl overflow-hidden">

                <div class="p-6 border-b border-slate-100">
                    <h3 class="font-bold text-slate-800 text-lg">
                        Riwayat Pembayaran
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Catatan transaksi DP dan pelunasan.
                    </p>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-sm whitespace-nowrap">

                        <thead class="bg-slate-50 text-slate-500">
                            <tr>
                                <th class="px-5 py-4 text-left">Tanggal</th>
                                <th class="px-5 py-4 text-left">Metode</th>
                                <th class="px-5 py-4 text-left">Jenis</th>
                                <th class="px-5 py-4 text-right">Nominal</th>
                                <th class="px-5 py-4 text-center">Bukti</th>
                                <th class="px-5 py-4 text-center">Status</th>
                                <th class="px-5 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse($booking->payments as $payment)

                                <tr>
                                    <td class="px-5 py-4">
                                        {{ $payment->created_at->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $payment->payment_method }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ strtoupper($payment->payment_type) }}
                                    </td>

                                    <td class="px-5 py-4 text-right font-semibold">
                                        Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        @if($payment->proof_image_url)
                                            <a href="{{ asset('storage/'.$payment->proof_image_url) }}"
                                                target="_blank"
                                                class="text-blue-600 hover:underline">
                                                Lihat Bukti
                                            </a>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        @if($payment->verified_at)
                                            <span class="px-3 py-1 rounded-full
                                                bg-emerald-50 text-emerald-700 text-xs font-bold">
                                                Terverifikasi
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full
                                                bg-amber-50 text-amber-700 text-xs font-bold">
                                                Menunggu
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        @if(!$payment->verified_at && $booking->booking_status !== 'cancelled')
                                            <form action="{{ route(
                                                'admin.bookings.payments.verify',
                                                [$booking, $payment]
                                            ) }}" method="POST"
                                                onsubmit="return confirm('Verifikasi pembayaran ini?')">

                                                @csrf

                                                <button type="submit"
                                                    class="px-3 py-2 bg-emerald-600
                                                    text-white rounded-lg text-xs
                                                    hover:bg-emerald-700">
                                                    Verifikasi
                                                </button>

                                            </form>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7"
                                        class="px-5 py-10 text-center text-slate-400">
                                        Belum ada riwayat pembayaran.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>

                </div>

            </section>

        </div>

        {{-- PAYMENT SUMMARY & FORM --}}
        <div class="space-y-6">

            <section class="bg-white border border-slate-200
                            rounded-2xl p-6">

                <h3 class="font-bold text-slate-800 text-lg mb-5">
                    Ringkasan Pembayaran
                </h3>

                <div class="space-y-4">

                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">Harga / Orang</span>
                        <span class="font-semibold">
                            Rp {{ number_format($booking->unit_price, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">Jumlah Peserta</span>
                        <span class="font-semibold">
                            {{ $booking->pax_count }} Orang
                        </span>
                    </div>

                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">Total Tagihan</span>
                        <span class="font-semibold">
                            Rp {{ number_format($booking->total_amount, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">Sudah Dibayar</span>
                        <span class="font-semibold text-emerald-600">
                            Rp {{ number_format($booking->paid_amount, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="border-t border-slate-100 pt-4">
                        <p class="text-sm text-slate-500">
                            Sisa Pembayaran
                        </p>

                        <h2 class="text-2xl font-bold text-rose-600 mt-1">
                            Rp {{ number_format($booking->remaining_amount, 0, ',', '.') }}
                        </h2>
                    </div>

                    @php
                        $percent = $booking->total_amount > 0
                            ? min(100, ($booking->paid_amount / $booking->total_amount) * 100)
                            : 0;
                    @endphp

                    <div>
                        <div class="flex justify-between text-xs mb-2">
                            <span class="text-slate-500">Progress Pembayaran</span>
                            <span class="font-bold text-blue-600">
                                {{ number_format($percent, 1) }}%
                            </span>
                        </div>

                        <div class="h-2.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-blue-600 rounded-full"
                                style="width: {{ $percent }}%">
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2 pt-2">
                        <span class="px-3 py-1 rounded-full bg-slate-100
                            text-slate-700 text-xs font-bold">
                            {{ strtoupper($booking->payment_status) }}
                        </span>

                        <span class="px-3 py-1 rounded-full bg-blue-50
                            text-blue-700 text-xs font-bold">
                            {{ ucfirst($booking->booking_status) }}
                        </span>
                    </div>

                </div>

            </section>

            {{-- ADD PAYMENT --}}
            @if($booking->remaining_amount > 0 && $booking->booking_status !== 'cancelled')

                <section class="bg-white border border-slate-200
                                rounded-2xl p-6">

                    <h3 class="font-bold text-slate-800 text-lg">
                        Tambah Pembayaran
                    </h3>

                    <p class="text-sm text-slate-500 mt-1 mb-5">
                        Catat pembayaran baru dari wisatawan.
                    </p>

                    <form action="{{ route(
                        'admin.bookings.payments.store',
                        $booking
                    ) }}" method="POST" enctype="multipart/form-data"
                        class="space-y-4">

                        @csrf

                        <div>
                            <label class="block text-sm font-semibold mb-2">
                                Nomor Referensi
                            </label>
                            <input type="text" name="payment_reference"
                                value="{{ old('payment_reference') }}"
                                placeholder="Nomor transaksi"
                                class="w-full rounded-xl border-slate-200">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">
                                Metode Pembayaran *
                            </label>
                            <select name="payment_method" required
                                class="w-full rounded-xl border-slate-200">
                                <option value="">Pilih Metode</option>
                                <option value="Transfer BCA">Transfer BCA</option>
                                <option value="Transfer Mandiri">Transfer Mandiri</option>
                                <option value="Transfer BRI">Transfer BRI</option>
                                <option value="QRIS">QRIS</option>
                                <option value="Virtual Account">Virtual Account</option>
                                <option value="Cash">Cash</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">
                                Jenis Pembayaran *
                            </label>
                            <select name="payment_type" required
                                class="w-full rounded-xl border-slate-200">
                                <option value="dp">DP</option>
                                <option value="installment">Cicilan</option>
                                <option value="full_payment">Pelunasan</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">
                                Nominal Pembayaran *
                            </label>
                            <input type="number" name="amount" min="1"
                                max="{{ $booking->remaining_amount }}"
                                step="0.01" required
                                class="w-full rounded-xl border-slate-200"
                                placeholder="Masukkan nominal">
                            <p class="text-xs text-slate-400 mt-1">
                                Maksimal Rp {{ number_format($booking->remaining_amount, 0, ',', '.') }}
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">
                                Bukti Pembayaran
                            </label>
                            <input type="file" name="proof_image"
                                accept=".jpg,.jpeg,.png,.webp"
                                class="w-full text-sm file:mr-3 file:py-2
                                file:px-4 file:rounded-lg file:border-0
                                file:bg-blue-50 file:text-blue-700">
                            <p class="text-xs text-slate-400 mt-1">
                                JPG, PNG, WEBP. Maksimal 2 MB.
                            </p>
                        </div>

                        <button type="submit"
                            class="w-full py-3 rounded-xl bg-blue-600
                            text-white font-semibold hover:bg-blue-700">
                            <i class="fas fa-plus-circle mr-2"></i>
                            Simpan Pembayaran
                        </button>

                    </form>

                </section>

            @endif

        </div>

    </div>

</main>
@endsection
