@extends('layouts.frontend.v3.app')
@section('title')
    Paket Wisata
@endsection
@section('description')
    Pesona Plesiran Indonesia adalah Platform Digital Marketing milenial yang menyediakan kemudahan dalam mendapat informasi
    dan pemesanan Akomodasi, Destinasi, Restoran, Transportasi, Travel dan MICE se-Indonesia.
@endsection
@section('keywords')
    tour, trip, travel, agency, life, vacation, climbing, wisata, pesona, plesiran, indonesia, pesona plesiran indonesia,
    pesona indonesia
@endsection
@section('canonical')
    {{ route('frontend.paketWisata') }}
@endsection
@section('url')
    {{ route('frontend.paketWisata') }}
@endsection
@section('content')
    <section id="katalog-trip" class="py-12 sm:py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- Sidebar Filter (3 cols on Desktop) -->
            <aside class="lg:col-span-3 bg-white rounded-3xl border border-slate-200/80 p-6 shadow-sm space-y-6 lg:sticky lg:top-24">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h2 class="font-heading font-bold text-base text-slate-900 flex items-center gap-2">
                        <i data-lucide="sliders-horizontal" class="w-4 h-4 text-brand-600"></i>
                        <span>Filter Paket</span>
                    </h2>
                    <button onclick="resetAllFilters()" class="text-xs font-semibold text-brand-600 hover:underline">Reset</button>
                </div>

                <!-- Search Keyword -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Cari Destinasi</label>
                    <div class="relative">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                        <input type="text" id="search-input" oninput="applyFilters()" placeholder="Contoh: Bromo, Ijen..." class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                    </div>
                </div>

                <!-- Destinasi Filter -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2.5">Destinasi</label>
                    <div class="space-y-2 text-sm">
                        <label class="flex items-center gap-2.5 cursor-pointer">
                            <input type="radio" name="dest-filter" value="all" checked onchange="applyFilters()" class="text-brand-600 focus:ring-brand-500">
                            <span class="text-slate-700 font-medium">Semua Destinasi</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer">
                            <input type="radio" name="dest-filter" value="Bromo" onchange="applyFilters()" class="text-brand-600 focus:ring-brand-500">
                            <span class="text-slate-700">Gunung Bromo</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer">
                            <input type="radio" name="dest-filter" value="Ijen" onchange="applyFilters()" class="text-brand-600 focus:ring-brand-500">
                            <span class="text-slate-700">Kawah Ijen</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer">
                            <input type="radio" name="dest-filter" value="Tumpak Sewu" onchange="applyFilters()" class="text-brand-600 focus:ring-brand-500">
                            <span class="text-slate-700">Tumpak Sewu</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer">
                            <input type="radio" name="dest-filter" value="Malang" onchange="applyFilters()" class="text-brand-600 focus:ring-brand-500">
                            <span class="text-slate-700">Explore Malang & Batu</span>
                        </label>
                    </div>
                </div>

                <!-- Tipe Perjalanan -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2.5">Tipe Perjalanan</label>
                    <div class="space-y-2 text-sm">
                        <label class="flex items-center gap-2.5 cursor-pointer">
                            <input type="radio" name="type-filter" value="all" checked onchange="applyFilters()" class="text-brand-600 focus:ring-brand-500">
                            <span class="text-slate-700 font-medium">Semua Tipe</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer">
                            <input type="radio" name="type-filter" value="Open Trip" onchange="applyFilters()" class="text-brand-600 focus:ring-brand-500">
                            <span class="text-slate-700">Open Trip (Gabungan)</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer">
                            <input type="radio" name="type-filter" value="Private Trip" onchange="applyFilters()" class="text-brand-600 focus:ring-brand-500">
                            <span class="text-slate-700">Private Trip (Eksklusif)</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer">
                            <input type="radio" name="type-filter" value="Tourist" onchange="applyFilters()" class="text-brand-600 focus:ring-brand-500">
                            <span class="text-slate-700">International Tourist</span>
                        </label>
                    </div>
                </div>

                <!-- Max Budget -->
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Maksimal Harga</label>
                        <span id="price-range-label" class="text-xs font-bold text-brand-600">Rp 2.500.000</span>
                    </div>
                    <input type="range" id="price-range" min="250000" max="2500000" step="50000" value="2500000" oninput="updatePriceLabel(this.value); applyFilters();" class="w-full accent-brand-600 cursor-pointer">
                </div>
            </aside>

            <!-- Trip List Results (9 cols on Desktop) -->
            <div class="lg:col-span-9 space-y-6">
                <!-- Top Toolbar: Result Count, View Toggle & Sort -->
                <div class="bg-white p-4 sm:px-6 rounded-2xl border border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <p class="text-sm text-slate-600">
                        Menampilkan <span id="result-count" class="font-bold text-slate-900">0</span> paket wisata tersedia
                    </p>

                    <div class="flex items-center gap-3">
                        <!-- Sort Dropdown -->
                        <select id="sort-select" onchange="applyFilters()" class="px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-500">
                            <option value="featured">Urutkan: Terpopuler</option>
                            <option value="price-asc">Harga: Terendah ke Tertinggi</option>
                            <option value="price-desc">Harga: Tertinggi ke Terendah</option>
                        </select>

                        <!-- Layout View Switcher (Grid / List) -->
                        <div class="hidden sm:flex items-center bg-slate-100 p-1 rounded-xl">
                            <button onclick="setViewMode('grid')" id="btn-grid-view" class="p-1.5 rounded-lg bg-white text-brand-600 shadow-sm" title="Tampilan Grid">
                                <i data-lucide="layout-grid" class="w-4 h-4"></i>
                            </button>
                            <button onclick="setViewMode('list')" id="btn-list-view" class="p-1.5 rounded-lg text-slate-500 hover:text-slate-800" title="Tampilan List">
                                <i data-lucide="list" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Dynamic Trip Container -->
                <div id="trip-container" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    <!-- Rendered by JS -->
                </div>
            </div>
        </div>
    </section>
@endsection
@section('js')
    <script>
        // Katalog Paket Wisata Lengkap
        const allTrips = @json($trips);

        let viewMode = 'grid';
        let selectedTrip = null;

        function updatePriceLabel(val) {
            document.getElementById('price-range-label').textContent = 'Rp ' + Number(val).toLocaleString('id-ID');
        }

        function setViewMode(mode) {
            viewMode = mode;
            const btnGrid = document.getElementById('btn-grid-view');
            const btnList = document.getElementById('btn-list-view');
            const container = document.getElementById('trip-container');

            if (mode === 'grid') {
                btnGrid.className = "p-1.5 rounded-lg bg-white text-brand-600 shadow-sm";
                btnList.className = "p-1.5 rounded-lg text-slate-500 hover:text-slate-800";
                container.className = "grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6";
            } else {
                btnList.className = "p-1.5 rounded-lg bg-white text-brand-600 shadow-sm";
                btnGrid.className = "p-1.5 rounded-lg text-slate-500 hover:text-slate-800";
                container.className = "grid grid-cols-1 gap-5";
            }
            applyFilters();
        }

        function applyFilters() {
            const keyword = document.getElementById('search-input').value.toLowerCase();
            const dest = document.querySelector('input[name="dest-filter"]:checked').value;
            const type = document.querySelector('input[name="type-filter"]:checked').value;
            const maxPrice = Number(document.getElementById('price-range').value);
            const sort = document.getElementById('sort-select').value;

            let filtered = allTrips.filter(trip => {
                const matchKeyword = trip.title.toLowerCase().includes(keyword) || trip.highlights.toLowerCase().includes(keyword);
                const matchDest = dest === 'all' || trip.destination === dest;
                const matchType = type === 'all' || trip.type === type;
                const matchPrice = trip.priceNum <= maxPrice;
                return matchKeyword && matchDest && matchType && matchPrice;
            });

            if (sort === 'price-asc') {
                filtered.sort((a, b) => a.priceNum - b.priceNum);
            } else if (sort === 'price-desc') {
                filtered.sort((a, b) => b.priceNum - a.priceNum);
            }

            document.getElementById('result-count').textContent = filtered.length;
            renderTrips(filtered);
        }

        function resetAllFilters() {
            document.getElementById('search-input').value = '';
            document.querySelector('input[name="dest-filter"][value="all"]').checked = true;
            document.querySelector('input[name="type-filter"][value="all"]').checked = true;
            document.getElementById('price-range').value = 2500000;
            updatePriceLabel(2500000);
            document.getElementById('sort-select').value = 'featured';
            applyFilters();
            showToast('Filter telah diatur ulang');
        }

        function renderTrips(trips) {
            const container = document.getElementById('trip-container');

            if (trips.length === 0) {
                container.innerHTML = `
                    <div class="col-span-full bg-white rounded-3xl border border-slate-200/80 p-12 text-center">
                        <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                            <i data-lucide="search-x" class="w-7 h-7"></i>
                        </div>
                        <h3 class="font-heading font-bold text-lg text-slate-900">Paket Wisata Tidak Ditemukan</h3>
                        <p class="text-sm text-slate-500 mt-1">Coba ubah kata kunci atau sesuaikan filter harga dan destinasi Anda.</p>
                        <button onclick="resetAllFilters()" class="mt-5 px-5 py-2.5 rounded-xl bg-brand-600 text-white text-xs font-bold hover:bg-brand-700 transition">
                            Reset Semua Filter
                        </button>
                    </div>
                `;
                lucide.createIcons();
                return;
            }

            if (viewMode === 'list') {
                container.innerHTML = trips.map(trip => `
                    <article class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-xl transition flex flex-col sm:flex-row group">
                        <div class="sm:w-72 h-52 sm:h-auto relative overflow-hidden shrink-0 bg-slate-200">
                            <img src="${trip.image}" onerror="this.src='${trip.fallback}'" alt="${trip.title}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-[11px] font-bold bg-slate-900/75 backdrop-blur-md text-white">
                                ${trip.badge}
                            </span>
                        </div>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500 mb-2">
                                    <span class="px-2.5 py-0.5 rounded-lg bg-brand-50 text-brand-700 font-bold">${trip.type}</span>
                                    <span class="flex items-center gap-1"><i data-lucide="users" class="w-3.5 h-3.5 text-brand-600"></i> ${trip.capacity}</span>
                                    <span class="flex items-center gap-1"><i data-lucide="clock" class="w-3.5 h-3.5 text-brand-600"></i> ${trip.duration}</span>
                                    <span class="flex items-center gap-1"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-brand-600"></i> MP ${trip.meetingPoint}</span>
                                </div>
                                <a href="/trip/${trip.id}">
                                    <h3 class="font-heading font-bold text-lg text-slate-900 group-hover:text-brand-600 transition">
                                        ${trip.title}
                                    </h3>
                                </a>
                                <p class="text-xs text-slate-500 mt-2 leading-relaxed">${trip.highlights}</p>
                            </div>
                            <div class="pt-4 mt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4">
                                <div>
                                    <span class="text-[11px] text-slate-400 block">Harga Paket</span>
                                    <span class="font-heading font-extrabold text-brand-600 text-lg">${trip.priceText}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button onclick="openBookingModal(${trip.id})" class="px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-md shadow-brand-600/20 transition flex items-center gap-1.5">
                                        <span>Booking Sekarang</span>
                                        <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </article>
                `).join('');
            } else {
                container.innerHTML = trips.map(trip => `
                    <article class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                        <div>
                            <div class="relative h-48 overflow-hidden bg-slate-200">
                                <img src="${trip.image}" onerror="this.src='${trip.fallback}'" alt="${trip.title}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                <div class="absolute top-3 left-3 flex gap-2">
                                    <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-slate-900/75 backdrop-blur-md text-white">
                                        ${trip.badge}
                                    </span>
                                </div>
                                <div class="absolute bottom-3 left-3">
                                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-white/95 text-slate-800 flex items-center gap-1">
                                        <i data-lucide="map-pin" class="w-3 h-3 text-brand-600"></i> ${trip.meetingPoint}
                                    </span>
                                </div>
                            </div>

                            <div class="p-5">
                                <div class="flex items-center gap-2 text-[11px] text-slate-500 mb-2.5">
                                    <span class="bg-brand-50 text-brand-700 px-2.5 py-0.5 rounded-md font-bold">${trip.type}</span>
                                    <span class="flex items-center gap-1 bg-slate-100 px-2 py-0.5 rounded-md font-medium">
                                        <i data-lucide="users" class="w-3 h-3 text-brand-600"></i> ${trip.capacity}
                                    </span>
                                    <span class="flex items-center gap-1 bg-slate-100 px-2 py-0.5 rounded-md font-medium">
                                        <i data-lucide="clock" class="w-3 h-3 text-brand-600"></i> ${trip.duration}
                                    </span>
                                </div>

                                <a href="/trip/${trip.id}">
                                    <h3 class="font-heading font-bold text-slate-900 text-base leading-snug group-hover:text-brand-600 transition">
                                        ${trip.title}
                                    </h3>
                                </a>
                                <p class="text-xs text-slate-500 mt-2 line-clamp-2">${trip.highlights}</p>
                            </div>
                        </div>

                        <div class="px-5 pb-5 pt-3 border-t border-slate-100 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-slate-400 block">Mulai dari</span>
                                <span class="font-heading font-extrabold text-brand-600 text-base">${trip.priceText}</span>
                            </div>
                            <button onclick="openBookingModal(${trip.id})" class="px-4 py-2.5 rounded-xl bg-brand-50 hover:bg-brand-600 text-brand-700 hover:text-white font-bold text-xs transition flex items-center gap-1.5">
                                <span>Booking</span>
                                <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    </article>
                `).join('');
            }

            lucide.createIcons();
        }

        // Booking Modal Controls
        function openBookingModal(tripId) {
            selectedTrip = allTrips.find(t => t.id === tripId);
            if (!selectedTrip) return;
            document.getElementById('modal-pkg-code').textContent = `Kode Paket: ${selectedTrip.code}`;
            document.getElementById('modal-pkg-title').textContent = selectedTrip.title;
            document.getElementById('modal-pkg-price').textContent = selectedTrip.priceText;
            document.getElementById('booking-modal').classList.remove('hidden');
        }

        function closeBookingModal() {
            document.getElementById('booking-modal').classList.add('hidden');
        }

        function submitBookingToWhatsApp(e) {
            e.preventDefault();
            const name = document.getElementById('book-name').value;
            const date = document.getElementById('book-date').value;
            const pax = document.getElementById('book-pax').value;
            const notes = document.getElementById('book-notes').value || '-';

            const message = `Halo Pesona Plesiran Indonesia,%0A%0ASaya ingin booking paket wisata:%0A• *Kode:* ${selectedTrip.code}%0A• *Paket:* ${selectedTrip.title}%0A• *Harga:* ${selectedTrip.priceText}%0A• *Nama:* ${name}%0A• *Tanggal:* ${date}%0A• *Peserta:* ${pax} Orang%0A• *Titik Jemput:* ${notes}%0A%0AMohon informasi ketersediaannya. Terima kasih!`;

            window.open(`https://wa.me/6285867224494?text=${message}`, '_blank');
            closeBookingModal();
        }

        function openAuthModal() {
            document.getElementById('auth-modal').classList.remove('hidden');
        }

        function closeAuthModal() {
            document.getElementById('auth-modal').classList.add('hidden');
        }

        function handleAuthSubmit(e) {
            e.preventDefault();
            closeAuthModal();
            showToast('Login berhasil! Selamat datang di Pesona Plesiran Indonesia.');
        }

        function showToast(msg) {
            const toast = document.getElementById('toast');
            document.getElementById('toast-msg').textContent = msg;
            toast.classList.remove('hidden');
            setTimeout(() => toast.classList.add('hidden'), 3200);
        }

        document.getElementById('mobile-menu-btn').addEventListener('click', () => {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        window.addEventListener('DOMContentLoaded', () => {
            applyFilters();
            lucide.createIcons();
        });
    </script>
@endsection