@php
    $isEdit = isset($booking);

    $selectedPackage = old(
        'v3_tour_package_id',
        $booking->v3_tour_package_id ?? ''
    );

    $selectedSchedule = old(
        'v3_package_schedule_id',
        $booking->v3_package_schedule_id ?? ''
    );
@endphp

{{-- ALERT VALIDASI ERROR --}}
@if($errors->any())
    <div class="mb-6 p-4 rounded-2xl bg-rose-50/90 border border-rose-200 flex items-start gap-3.5 shadow-sm">
        <div class="w-9 h-9 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center flex-shrink-0 mt-0.5">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <p class="font-bold text-rose-800 text-sm">
                Terdapat beberapa kesalahan pada pengisian form:
            </p>
            <ul class="list-disc ml-4 mt-1.5 text-xs text-rose-700 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">

    {{-- KOLOM KIRI (8 KOLOM): FORM INPUT UTAMA --}}
    <div class="xl:col-span-8 space-y-6">

        {{-- 1. INFORMASI WISATAWAN --}}
        <section class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-blue-100/80 text-blue-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800 text-base leading-tight">Informasi Wisatawan</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Masukkan identitas dan kontak utama pelanggan yang dapat dihubungi.</p>
                </div>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- Nama Lengkap --}}
                <div class="md:col-span-2">
                    <label for="customer_name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                        Nama Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </span>
                        <input type="text" id="customer_name" name="customer_name"
                            value="{{ old('customer_name', $booking->customer_name ?? '') }}"
                            placeholder="Contoh: Budi Santoso"
                            required maxlength="150"
                            class="w-full pl-10 pr-4 py-2.5 text-sm text-slate-800 bg-slate-50/70 border border-slate-200 rounded-xl placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition">
                    </div>
                </div>

                {{-- Nomor Telepon --}}
                <div>
                    <label for="customer_phone" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                        Nomor Telepon / WhatsApp <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </span>
                        <input type="tel" id="customer_phone" name="customer_phone"
                            value="{{ old('customer_phone', $booking->customer_phone ?? '') }}"
                            placeholder="0812-3456-7890"
                            required maxlength="30"
                            class="w-full pl-10 pr-4 py-2.5 text-sm text-slate-800 bg-slate-50/70 border border-slate-200 rounded-xl placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition">
                    </div>
                </div>

                {{-- Email --}}
                <div>
                    <label for="customer_email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                        Alamat Email <span class="text-slate-400 font-normal normal-case">(Opsional)</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        <input type="email" id="customer_email" name="customer_email"
                            value="{{ old('customer_email', $booking->customer_email ?? '') }}"
                            placeholder="nama@email.com"
                            class="w-full pl-10 pr-4 py-2.5 text-sm text-slate-800 bg-slate-50/70 border border-slate-200 rounded-xl placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition">
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. INFORMASI PERJALANAN --}}
        <section class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-emerald-100/80 text-emerald-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800 text-base leading-tight">Informasi Perjalanan</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Pilih paket wisata yang tersedia atau atur sebagai Custom Trip.</p>
                </div>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- Paket Wisata --}}
                <div class="md:col-span-2">
                    <label for="package_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                        Paket Wisata
                    </label>
                    <div class="relative">
                        <select name="v3_tour_package_id" id="package_id"
                            class="w-full appearance-none pl-4 pr-10 py-2.5 text-sm font-medium text-slate-800 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition cursor-pointer">
                            <option value="">✨ Custom Trip (Perjalanan Kustom)</option>

                            @foreach($packages as $package)
                                <option value="{{ $package->id }}"
                                    data-price="{{ $package->price ?? 0 }}"
                                    @selected($selectedPackage == $package->id)>
                                    [{{ $package->code }}] {{ $package->title }}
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

                {{-- Jadwal Keberangkatan --}}
                <div class="md:col-span-2" id="schedule_wrapper">
                    <label for="schedule_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                        Jadwal Keberangkatan Paket
                    </label>
                    <div class="relative">
                        <select name="v3_package_schedule_id" id="schedule_id"
                            class="w-full appearance-none pl-4 pr-10 py-2.5 text-sm text-slate-800 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition cursor-pointer">
                            <option value="">-- Pilih Jadwal Tersedia --</option>

                            @foreach($schedules as $schedule)
                                <option value="{{ $schedule->id }}"
                                    data-package="{{ $schedule->v3_tour_package_id }}"
                                    @selected($selectedSchedule == $schedule->id)>
                                    {{ $schedule->tourPackage?->title ?? 'Paket' }} — {{ $schedule->departure_date ?? 'Jadwal tersedia' }}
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

                {{-- Tanggal Keberangkatan --}}
                <div>
                    <label for="departure_date" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                        Tanggal Keberangkatan <span class="text-rose-500">*</span>
                    </label>
                    <input type="date" id="departure_date" name="departure_date"
                        value="{{ old('departure_date', isset($booking) && $booking->departure_date ? $booking->departure_date->format('Y-m-d') : '') }}"
                        required
                        class="w-full px-4 py-2.5 text-sm text-slate-800 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition">
                </div>

                {{-- Jumlah Peserta --}}
                <div>
                    <label for="pax_count" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                        Jumlah Peserta (Pax) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative flex items-center">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </span>
                        <input type="number" name="pax_count" id="pax_count"
                            min="1" required
                            value="{{ old('pax_count', $booking->pax_count ?? 1) }}"
                            class="w-full pl-10 pr-16 py-2.5 text-sm font-semibold text-slate-800 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition">
                        <span class="absolute right-3.5 text-xs font-semibold text-slate-400 pointer-events-none">
                            Orang
                        </span>
                    </div>
                </div>
            </div>
        </section>

        {{-- 3. CATATAN KHUSUS --}}
        <section class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-amber-100/80 text-amber-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800 text-base leading-tight">Catatan Khusus</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Tambahkan detail penjemputan, alergi makanan, atau permintaan khusus.</p>
                </div>
            </div>

            <div class="p-6">
                <textarea name="special_notes" rows="3"
                    placeholder="Contoh: Penjemputan di Stasiun Malang Kota Baru pukul 07.00 WIB..."
                    class="w-full px-4 py-3 text-sm text-slate-800 bg-slate-50/70 border border-slate-200 rounded-xl placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition leading-relaxed">{{ old('special_notes', $booking->special_notes ?? '') }}</textarea>
            </div>
        </section>

    </div>

    {{-- KOLOM KANAN (4 KOLOM): RINGKASAN HARGA & STATUS (STICKY) --}}
    <div class="xl:col-span-4 space-y-6 xl:sticky xl:top-6">

        {{-- RINCIAN HARGA --}}
        <section class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-indigo-100/80 text-indigo-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800 text-base leading-tight">Rincian Biaya</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Kalkulasi otomatis tagihan peserta.</p>
                </div>
            </div>

            <div class="p-6 space-y-5">
                {{-- Input Harga Per Orang dengan Prefix Rp --}}
                <div>
                    <label for="unit_price" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                        Harga Per Orang <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative flex items-center">
                        <span class="absolute inset-y-0 left-0 pl-3.5 pr-2.5 flex items-center text-xs font-bold text-slate-500 bg-slate-100/80 border-r border-slate-200 rounded-l-xl pointer-events-none">
                            Rp
                        </span>
                        <input type="number" name="unit_price" id="unit_price"
                            min="0" step="100" required
                            value="{{ old('unit_price', $booking->unit_price ?? 0) }}"
                            class="w-full pl-14 pr-4 py-2.5 text-sm font-bold text-slate-800 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition">
                    </div>
                </div>

                {{-- Rincian Kalkulasi --}}
                <div class="pt-4 border-t border-dashed border-slate-200 space-y-2.5">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-slate-500">Jumlah Peserta</span>
                        <span id="summary_pax" class="font-bold text-slate-800">1 Orang</span>
                    </div>

                    <div class="flex justify-between items-center text-sm">
                        <span class="text-slate-500">Harga Satuan</span>
                        <span id="summary_price" class="font-bold text-slate-800">Rp 0</span>
                    </div>
                </div>

                {{-- Box Total Tagihan --}}
                <div class="bg-gradient-to-br from-blue-600 to-indigo-600 rounded-2xl p-4 text-white shadow-md shadow-blue-600/15">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wider text-blue-100">Total Tagihan</span>
                        <span class="px-2 py-0.5 text-[10px] font-bold bg-white/20 rounded-full">IDR</span>
                    </div>
                    <h2 id="summary_total" class="text-2xl font-extrabold tracking-tight mt-1">
                        Rp 0
                    </h2>
                </div>

                <p class="text-[11px] text-slate-400 leading-relaxed flex items-start gap-1.5">
                    <svg class="w-4 h-4 text-slate-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Total dihitung otomatis. Pencatatan pembayaran DP atau pelunasan dilakukan pada halaman detail booking.</span>
                </p>
            </div>
        </section>

        {{-- STATUS BOOKING --}}
        <section class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm">
            <label for="booking_status" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                Status Booking
            </label>
            <div class="relative">
                <select id="booking_status" name="booking_status" required
                    class="w-full appearance-none pl-4 pr-10 py-2.5 text-sm font-semibold text-slate-800 bg-slate-50/70 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition cursor-pointer">
                    @php
                        $statusLabels = [
                            'pending'   => '🟡 Pending (Menunggu Konfirmasi)',
                            'confirmed' => '🔵 Confirmed (Terkonfirmasi)',
                            'completed' => '🟢 Completed (Selesai)',
                            'cancelled' => '🔴 Cancelled (Dibatalkan)',
                        ];
                    @endphp
                    @foreach($statusLabels as $status => $label)
                        <option value="{{ $status }}"
                            @selected(old('booking_status', $booking->booking_status ?? 'pending') === $status)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </span>
            </div>
        </section>

        {{-- TOMBOL AKSI --}}
        <div class="flex items-center gap-3 pt-1">
            <a href="{{ route('admin.bookings.index') }}"
                class="w-1/3 text-center px-4 py-3 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-semibold text-sm transition">
                Batal
            </a>

            <button type="submit"
                class="w-2/3 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-blue-600 text-white hover:bg-blue-700 active:bg-blue-800 font-bold text-sm shadow-sm shadow-blue-600/20 transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/>
                </svg>
                <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Booking' }}</span>
            </button>
        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const packageSelect = document.getElementById('package_id');
    const scheduleSelect = document.getElementById('schedule_id');
    const scheduleWrapper = document.getElementById('schedule_wrapper');

    const paxInput = document.getElementById('pax_count');
    const priceInput = document.getElementById('unit_price');

    function formatRupiah(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(value);
    }

    function calculateTotal() {
        const pax = Math.max(1, Number(paxInput.value) || 1);
        const price = Math.max(0, Number(priceInput.value) || 0);
        const total = pax * price;

        document.getElementById('summary_pax').textContent = pax + ' Orang';
        document.getElementById('summary_price').textContent = formatRupiah(price);
        document.getElementById('summary_total').textContent = formatRupiah(total);
    }

    function filterSchedules(resetValue = true) {
        const packageId = packageSelect.value;

        if (resetValue) {
            scheduleSelect.value = '';
        }

        scheduleWrapper.classList.toggle('hidden', !packageId);

        [...scheduleSelect.options].forEach(option => {
            if (!option.value) return;
            option.hidden = option.dataset.package !== packageId;
        });
    }

    packageSelect.addEventListener('change', function () {
        const selected = packageSelect.selectedOptions[0];

        filterSchedules(true);

        if (packageSelect.value) {
            const price = selected.dataset.price;
            if (price && Number(price) > 0) {
                priceInput.value = price;
            }
        }

        calculateTotal();
    });

    paxInput.addEventListener('input', calculateTotal);
    priceInput.addEventListener('input', calculateTotal);

    // Inisialisasi awal tanpa mereset pilihan jadwal yang sudah ada (saat mode edit)
    filterSchedules(false);
    calculateTotal();
});
</script>