@extends('layouts.backend.v3.users.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $statusMap = [
            'active'   => ['label' => 'Aktif', 'class' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20'],
            'draft'    => ['label' => 'Draft', 'class' => 'bg-amber-50 text-amber-700 ring-amber-600/20'],
            'inactive' => ['label' => 'Nonaktif', 'class' => 'bg-rose-50 text-rose-700 ring-rose-600/20'],
        ];

        $tripMap = [
            'open'      => 'Open Trip',
            'private'   => 'Private Trip',
            'honeymoon' => 'Honeymoon',
            'corporate' => 'Corporate',
        ];
    @endphp

    <main class="flex-1 min-w-0 overflow-y-auto bg-slate-50 p-4 sm:p-6 lg:p-8 space-y-6">
        {{-- HEADER --}}
        <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Paket Wisata</h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Kelola informasi, harga, destinasi, dan ketersediaan paket wisata.
                </p>
            </div>
        </header>

        {{-- DAFTAR PAKET --}}
        <section id="packagesSection" class="space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-3 border-b border-slate-200">
                <div>
                    <h2 class="text-base font-bold text-slate-800">Daftar Paket Wisata</h2>
                    <p class="text-xs text-slate-500">Informasi harga, durasi, kuota, dan ketersediaan paket.</p>
                </div>

                <span class="inline-flex items-center px-3 py-1 rounded-full bg-white border border-slate-200 text-xs font-medium text-slate-600 self-start sm:self-auto">
                    {{ $packages->firstItem() ?? 0 }}–{{ $packages->lastItem() ?? 0 }} dari {{ $packages->total() }} paket
                </span>
            </div>

            {{-- GRID CARD --}}
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">
                @forelse ($packages as $package)
                    @php
                        $status = $statusMap[$package->status] ?? [
                            'label' => ucfirst($package->status),
                            'class' => 'bg-slate-100 text-slate-600 ring-slate-500/20',
                        ];
                        $tripLabel = $tripMap[$package->trip_type] ?? ucfirst($package->trip_type);

                        $hasDiscount = !is_null($package->original_price) && $package->original_price > $package->price;
                        $discountPct = ($hasDiscount && $package->original_price > 0)
                            ? round((($package->original_price - $package->price) / $package->original_price) * 100)
                            : 0;
                    @endphp

                    <article class="group flex flex-col h-full bg-white rounded-2xl border border-slate-200/90 overflow-hidden shadow-sm hover:shadow-md hover:border-teal-500/40 transition-all duration-200">
                        {{-- COVER --}}
                        <div class="relative h-48 bg-slate-100 overflow-hidden shrink-0">
                            @if ($package->cover_image_url)
                                <img
                                    src="{{ $package->cover_image_url }}"
                                    alt="{{ $package->title }}"
                                    loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                >
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/35 via-transparent to-slate-900/15 pointer-events-none"></div>
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-teal-50 to-slate-200">
                                    <i data-lucide="image" class="w-10 h-10 text-slate-400"></i>
                                </div>
                            @endif

                            {{-- BADGES --}}
                            <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                                @if ($package->badge_label)
                                    <span class="px-2.5 py-0.5 rounded-full bg-amber-400 text-amber-950 text-[11px] font-bold shadow-sm">
                                        {{ $package->badge_label }}
                                    </span>
                                @endif

                                @if ($package->is_popular)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-slate-900/85 text-white text-[11px] font-semibold">
                                        <i data-lucide="flame" class="w-3 h-3 text-amber-400"></i>
                                        Populer
                                    </span>
                                @endif
                            </div>

                            {{-- STATUS --}}
                            <span class="absolute top-3 right-3 inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold ring-1 bg-white/95 {{ $status['class'] }}">
                                {{ $status['label'] }}
                            </span>
                        </div>

                        {{-- BODY --}}
                        <div class="p-5 flex-1 flex flex-col gap-3.5">
                            {{-- META & TITLE --}}
                            <div class="space-y-1">
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <span class="font-mono font-semibold text-teal-700 bg-teal-50 px-2 py-0.5 rounded">
                                        {{ $package->code }}
                                    </span>
                                    <span class="text-slate-500 truncate">
                                        {{ optional($package->destination)->name ?? 'Destinasi belum ditentukan' }}
                                    </span>
                                </div>

                                <h3 class="text-base font-bold text-slate-900 leading-snug line-clamp-2 pt-0.5">
                                    {{ $package->title }}
                                </h3>

                                @if ($package->subtitle)
                                    <p class="text-xs text-slate-500 line-clamp-2">
                                        {{ $package->subtitle }}
                                    </p>
                                @endif
                            </div>

                            {{-- TAGS --}}
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-blue-50 text-blue-700">
                                    {{ $tripLabel }}
                                </span>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-medium bg-slate-100 text-slate-600">
                                    <i data-lucide="clock" class="w-3.5 h-3.5 text-slate-400"></i>
                                    {{ $package->duration_text }}
                                </span>
                            </div>

                            {{-- DETAIL PERJALANAN --}}
                            <div class="space-y-1.5 border-t border-slate-100 pt-3 text-xs text-slate-600">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="calendar-days" class="w-3.5 h-3.5 text-teal-600 shrink-0"></i>
                                    <span>{{ $package->duration_days }} hari perjalanan</span>
                                </div>

                                <div class="flex items-center gap-2">
                                    <i data-lucide="map-pin" class="w-3.5 h-3.5 text-teal-600 shrink-0"></i>
                                    <span class="truncate">{{ $package->meeting_point }}</span>
                                </div>

                                @if ($package->transport_info)
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="bus" class="w-3.5 h-3.5 text-teal-600 shrink-0"></i>
                                        <span class="truncate">{{ $package->transport_info }}</span>
                                    </div>
                                @endif

                                @if ($package->schedule_note)
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="calendar-check" class="w-3.5 h-3.5 text-teal-600 shrink-0"></i>
                                        <span class="truncate">{{ $package->schedule_note }}</span>
                                    </div>
                                @endif
                            </div>

                            {{-- KUOTA --}}
                            <div class="grid grid-cols-2 divide-x divide-slate-200 bg-slate-50 rounded-xl py-2 text-center">
                                <div>
                                    <p class="text-[11px] text-slate-400">Min. Peserta</p>
                                    <p class="text-sm font-bold text-slate-700">{{ $package->min_pax }} Pax</p>
                                </div>
                                <div>
                                    <p class="text-[11px] text-slate-400">Kuota Maks.</p>
                                    <p class="text-sm font-bold text-slate-700">{{ $package->max_quota }} Pax</p>
                                </div>
                            </div>

                            {{-- RATING --}}
                            <div class="flex items-center justify-between text-xs pt-0.5">
                                <div class="flex items-center gap-1">
                                    <i data-lucide="star" class="w-3.5 h-3.5 text-amber-400 fill-amber-400"></i>
                                    <span class="font-bold text-slate-800">{{ number_format((float) $package->rating_avg, 1) }}</span>
                                    <span class="text-slate-400">({{ number_format((int) $package->review_count) }})</span>
                                </div>
                            </div>

                            {{-- HARGA --}}
                            <div class="mt-auto border-t border-slate-100 pt-3">
                                @if ($hasDiscount)
                                    <div class="flex items-center gap-1.5 mb-0.5">
                                        <span class="text-xs text-slate-400 line-through">
                                            Rp {{ number_format($package->original_price, 0, ',', '.') }}
                                        </span>
                                        @if ($discountPct > 0)
                                            <span class="px-1.5 py-0.5 rounded bg-rose-50 text-rose-600 text-[10px] font-bold">
                                                -{{ $discountPct }}%
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                <div class="flex items-baseline justify-between gap-2">
                                    <span class="text-lg font-extrabold text-teal-600">
                                        Rp {{ number_format($package->price, 0, ',', '.') }}
                                    </span>
                                    <span class="text-[11px] text-slate-400 shrink-0">
                                        {{ $package->price_unit }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
                        <div class="w-14 h-14 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                            <i data-lucide="package-search" class="w-7 h-7 text-slate-400"></i>
                        </div>
                        <h3 class="text-base font-bold text-slate-700">Paket Wisata Belum Tersedia</h3>
                        <p class="text-xs text-slate-400 mt-1">Belum ada paket yang sesuai dengan pencarian Anda.</p>
                    </div>
                @endforelse
            </div>

            {{-- PAGINATION --}}
            @if ($packages->hasPages())
                <div class="pt-1">
                    {{ $packages->links() }}
                </div>
            @endif
        </section>
    </main>
@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });
    </script>
@endsection