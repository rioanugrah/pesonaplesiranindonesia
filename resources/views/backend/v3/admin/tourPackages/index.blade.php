@extends('layouts.backend.v3.admin.app')

@section('title')
    Dashboard Admin - Tour Packages
@endsection

@section('content')
    <main class="flex-1 min-w-0 overflow-y-auto bg-slate-50">

        {{-- HEADER --}}
        <header class="bg-white border-b border-slate-200 px-6 py-5">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">
                        Tour Packages
                    </h1>
                    <p class="text-sm text-slate-500 mt-1">
                        Kelola seluruh paket wisata, harga, jadwal dan fasilitas.
                    </p>
                </div>

                <button type="button" onclick="openModal('create')"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold shadow-sm transition">
                    <i class="fa-solid fa-plus"></i>
                    Tambah Paket
                </button>
            </div>
        </header>

        <div class="p-6 space-y-6">

            {{-- STATISTICS --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

                <div class="bg-white rounded-2xl border border-slate-200 p-5">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-slate-500">Total Paket</p>
                            <h3 class="text-3xl font-bold text-slate-800 mt-2">
                                {{ number_format($stats['total'] ?? $packages->total()) }}
                            </h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <i class="fa-solid fa-suitcase-rolling text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-5">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-slate-500">Paket Aktif</p>
                            <h3 class="text-3xl font-bold text-emerald-600 mt-2">
                                {{ number_format($stats['active'] ?? 0) }}
                            </h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <i class="fa-solid fa-circle-check text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-5">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-slate-500">Draft</p>
                            <h3 class="text-3xl font-bold text-amber-600 mt-2">
                                {{ number_format($stats['draft'] ?? 0) }}
                            </h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                            <i class="fa-solid fa-file-lines text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-5">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-slate-500">Paket Popular</p>
                            <h3 class="text-3xl font-bold text-pink-600 mt-2">
                                {{ number_format($stats['popular'] ?? 0) }}
                            </h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-pink-50 text-pink-600 flex items-center justify-center">
                            <i class="fa-solid fa-fire text-xl"></i>
                        </div>
                    </div>
                </div>

            </div>

            {{-- FLASH MESSAGE --}}
            @if (session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
                    <i class="fa-solid fa-circle-check mr-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                    <i class="fa-solid fa-circle-exclamation mr-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                    <p class="font-semibold mb-1">
                        <i class="fa-solid fa-circle-exclamation mr-1"></i>
                        Terdapat kesalahan pada input:
                    </p>
                    <ul class="list-disc list-inside space-y-1 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- FILTER --}}
            <form action="{{ route('admin.tour-packages.index') }}" method="GET"
                class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-3">

                    <div class="xl:col-span-2">
                        <label class="block text-xs font-semibold text-slate-600 mb-2">
                            Pencarian
                        </label>
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-slate-400"></i>
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Cari kode, judul atau meeting point..."
                                class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-2">
                            Destination
                        </label>
                        <select name="destination_id"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm">
                            <option value="">Semua Destination</option>
                            @foreach ($destinations as $destination)
                                <option value="{{ $destination->id }}" @selected(request('destination_id') == $destination->id)>
                                    {{ $destination->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-2">
                            Trip Type
                        </label>
                        <select name="trip_type"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm">
                            <option value="">Semua Tipe</option>
                            @foreach ($tripTypes ?? [] as $type)
                                <option value="{{ $type }}" @selected(request('trip_type') == $type)>
                                    {{ ucwords(str_replace('_', ' ', $type)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-2">
                            Status
                        </label>
                        <select name="status"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm">
                            <option value="">Semua Status</option>
                            <option value="active" @selected(request('status') == 'active')>Active</option>
                            <option value="draft" @selected(request('status') == 'draft')>Draft</option>
                            <option value="inactive" @selected(request('status') == 'inactive')>Inactive</option>
                        </select>
                    </div>

                </div>

                <div class="flex justify-end gap-2 mt-4">
                    <a href="{{ route('admin.tour-packages.index') }}"
                        class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-sm font-medium">
                        Reset
                    </a>

                    <button type="submit"
                        class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-medium">
                        <i class="fa-solid fa-filter mr-1"></i>
                        Terapkan Filter
                    </button>
                </div>
            </form>

            {{-- TABLE --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                <div
                    class="px-5 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 class="font-bold text-slate-800">Daftar Tour Packages</h2>
                        <p class="text-xs text-slate-500 mt-1">
                            Menampilkan {{ $packages->firstItem() ?? 0 }} -
                            {{ $packages->lastItem() ?? 0 }} dari
                            {{ $packages->total() }} paket
                        </p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left whitespace-nowrap">

                        <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                            <tr>
                                <th class="px-5 py-4">Paket Wisata</th>
                                <th class="px-5 py-4">Destination</th>
                                <th class="px-5 py-4">Trip Type</th>
                                <th class="px-5 py-4">Durasi</th>
                                <th class="px-5 py-4">Harga</th>
                                <th class="px-5 py-4">Rating</th>
                                <th class="px-5 py-4">Status</th>
                                <th class="px-5 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="package-table-body" class="divide-y divide-slate-100">

                            @forelse($packages as $pkg)
                                <tr class="hover:bg-slate-50">

                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-14 h-14 rounded-xl bg-slate-100 overflow-hidden shrink-0">
                                                @if ($pkg->cover_image_url)
                                                    <img src="{{ $pkg->cover_image_url }}" alt="{{ $pkg->title }}"
                                                        class="w-full h-full object-cover">
                                                @else
                                                    <div
                                                        class="w-full h-full flex items-center justify-center text-slate-400">
                                                        <i class="fa-solid fa-image text-xl"></i>
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="min-w-0">
                                                <p class="font-semibold text-slate-800 max-w-xs truncate">
                                                    {{ $pkg->title }}
                                                </p>
                                                <p class="text-xs text-slate-400 mt-1">
                                                    {{ $pkg->code }}
                                                </p>
                                                @if ($pkg->is_popular)
                                                    <span
                                                        class="inline-flex items-center gap-1 text-[10px] font-bold text-pink-600 mt-1">
                                                        <i class="fa-solid fa-fire"></i> POPULAR
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $pkg->destination->name ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <span
                                            class="px-2.5 py-1 bg-indigo-50 text-indigo-600 rounded-lg text-xs font-medium">
                                            {{ ucwords(str_replace('_', ' ', $pkg->trip_type ?? '-')) }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $pkg->duration_text ?: ($pkg->duration_days ?? 0) . ' Hari' }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-slate-800">
                                            {{ $pkg->price_unit ?? 'IDR' }}
                                            {{ number_format($pkg->price ?? 0, 0, ',', '.') }}
                                        </p>
                                        @if ($pkg->original_price)
                                            <p class="text-xs text-slate-400 line-through">
                                                {{ number_format($pkg->original_price, 0, ',', '.') }}
                                            </p>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-1">
                                            <i class="fa-solid fa-star text-amber-400"></i>
                                            <span class="font-semibold text-slate-700">
                                                {{ number_format($pkg->rating_avg ?? 0, 1) }}
                                            </span>
                                            <span class="text-xs text-slate-400">
                                                ({{ $pkg->review_count ?? 0 }})
                                            </span>
                                        </div>
                                    </td>

                                    <td class="px-5 py-4">
                                        @php
                                            $statusClasses = [
                                                'active' => 'bg-emerald-50 text-emerald-700',
                                                'draft' => 'bg-amber-50 text-amber-700',
                                                'inactive' => 'bg-slate-100 text-slate-600',
                                            ];
                                            $statusClass =
                                                $statusClasses[$pkg->status] ?? 'bg-slate-100 text-slate-600';
                                        @endphp

                                        <span class="px-2.5 py-1 rounded-lg text-xs font-semibold {{ $statusClass }}">
                                            {{ ucfirst($pkg->status) }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-center gap-1">

                                            <button type="button" onclick="viewDetail({{ $pkg->id }})"
                                                title="Detail"
                                                class="w-9 h-9 rounded-lg hover:bg-indigo-50 text-slate-500 hover:text-indigo-600">
                                                <i class="fa-solid fa-eye"></i>
                                            </button>

                                            <button type="button" onclick="openModal('edit', {{ $pkg->id }})"
                                                title="Edit"
                                                class="w-9 h-9 rounded-lg hover:bg-amber-50 text-slate-500 hover:text-amber-600">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>

                                            <button type="button"
                                                onclick="deletePackage({{ $pkg->id }}, @js($pkg->title))"
                                                title="Hapus"
                                                class="w-9 h-9 rounded-lg hover:bg-red-50 text-slate-500 hover:text-red-600">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>

                                        </div>
                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="8" class="px-5 py-16 text-center">
                                        <div class="text-slate-300 text-4xl mb-3">
                                            <i class="fa-solid fa-box-open"></i>
                                        </div>
                                        <p class="font-semibold text-slate-600">
                                            Data paket belum tersedia
                                        </p>
                                        <p class="text-xs text-slate-400 mt-1">
                                            Silakan tambahkan tour package baru.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                @if ($packages->hasPages())
                    <div class="px-5 py-4 border-t border-slate-200">
                        {{ $packages->withQueryString()->links() }}
                    </div>
                @endif

            </div>
        </div>
    </main>


    {{-- ======================================================
    MODAL CREATE / EDIT
====================================================== --}}
    <div id="package-modal" class="fixed inset-0 z-[80] hidden" role="dialog" aria-modal="true">

        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeModal()"></div>

        <div class="relative flex items-center justify-center min-h-full p-3 sm:p-5">

            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-5xl max-h-[94vh] flex flex-col overflow-hidden">

                {{-- MODAL HEADER --}}
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h2 id="modal-title" class="text-lg font-bold text-slate-800">
                            Tambah Tour Package Baru
                        </h2>
                        <p class="text-xs text-slate-500 mt-1">
                            Lengkapi informasi paket wisata di bawah ini.
                        </p>
                    </div>

                    <button type="button" onclick="closeModal()"
                        class="w-9 h-9 rounded-xl hover:bg-slate-100 text-slate-500">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                {{-- FORM --}}
                <form id="package-form" action="{{ route('admin.tour-packages.store') }}" method="POST"
                    enctype="multipart/form-data" class="flex flex-col min-h-0 flex-1">

                    @csrf

                    <input type="hidden" name="_method" id="form-method" value="POST">
                    <input type="hidden" name="sync_highlights" value="1">
                    <input type="hidden" name="sync_facilities" value="1">
                    <input type="hidden" name="sync_itineraries" value="1">
                    <input type="hidden" name="sync_schedules" value="1">
                    <input type="hidden" name="package_id" id="package_id">

                    {{-- TABS --}}
                    <div class="px-6 pt-4 border-b border-slate-200 overflow-x-auto">
                        <div class="flex min-w-max gap-6">

                            <button type="button" onclick="switchTab('tab-general')"
                                class="tab-button active-tab pb-3 text-sm font-semibold" data-tab="tab-general">
                                <i class="fa-solid fa-circle-info mr-1"></i>
                                Informasi Umum
                            </button>

                            <button type="button" onclick="switchTab('tab-content')"
                                class="tab-button pb-3 text-sm font-semibold" data-tab="tab-content">
                                <i class="fa-solid fa-list-check mr-1"></i>
                                Highlights & Fasilitas
                            </button>

                            <button type="button" onclick="switchTab('tab-itinerary')"
                                class="tab-button pb-3 text-sm font-semibold" data-tab="tab-itinerary">
                                <i class="fa-solid fa-route mr-1"></i>
                                Itinerary
                            </button>

                            <button type="button" onclick="switchTab('tab-schedule')"
                                class="tab-button pb-3 text-sm font-semibold" data-tab="tab-schedule">
                                <i class="fa-solid fa-calendar-days mr-1"></i>
                                Jadwal
                            </button>

                        </div>
                    </div>

                    {{-- MODAL BODY --}}
                    <div class="flex-1 overflow-y-auto p-6">

                        {{-- TAB 1: GENERAL --}}
                        <section id="tab-general" class="tab-content space-y-5">

                            <div>
                                <h3 class="font-bold text-slate-800">
                                    Informasi Paket
                                </h3>
                                <p class="text-xs text-slate-500 mt-1">
                                    Informasi utama dan identitas paket wisata.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                <div>
                                    <label for="v3_destination_id" class="form-label">Destination *</label>
                                    <select name="v3_destination_id" id="v3_destination_id" required class="form-input">
                                        <option value="">Pilih Destination</option>
                                        @foreach ($destinations as $destination)
                                            <option value="{{ $destination->id }}" @selected(old('v3_destination_id') == $destination->id)>
                                                {{ $destination->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label for="code" class="form-label">Kode Paket *</label>
                                    <input type="text" name="code" id="code" required class="form-input"
                                        placeholder="Contoh: PKG-BRM-01" value="{{ old('code') }}">
                                </div>

                                <div class="md:col-span-2">
                                    <label for="title" class="form-label">Nama Paket *</label>
                                    <input type="text" name="title" id="title" required class="form-input"
                                        placeholder="Contoh: Explore Bromo Sunrise" value="{{ old('title') }}">
                                </div>

                                <div>
                                    <label for="slug" class="form-label">Slug</label>
                                    <input type="text" name="slug" id="slug" class="form-input"
                                        placeholder="explore-bromo-sunrise" value="{{ old('slug') }}">
                                </div>

                                <div>
                                    <label for="trip_type" class="form-label">Trip Type *</label>
                                    <select name="trip_type" id="trip_type" required class="form-input">
                                        <option value="">Pilih Tipe Trip</option>
                                        <option value="open" @selected(old('trip_type') == 'open')>Open</option>
                                        <option value="private" @selected(old('trip_type') == 'private')>Private</option>
                                        <option value="honeymoon" @selected(old('trip_type') == 'honeymoon')>Honeymoon</option>
                                        <option value="corporate" @selected(old('trip_type') == 'corporate')>Corporate</option>
                                    </select>
                                </div>

                                <div class="md:col-span-2">
                                    <label for="subtitle" class="form-label">Subtitle</label>
                                    <textarea name="subtitle" id="subtitle" rows="2" class="form-input"
                                        placeholder="Deskripsi singkat paket wisata...">{{ old('subtitle') }}</textarea>
                                </div>

                                <div>
                                    <label for="badge_label" class="form-label">Badge Label</label>
                                    <input type="text" name="badge_label" id="badge_label" class="form-input"
                                        placeholder="Best Seller" value="{{ old('badge_label') }}">
                                </div>

                                <div>
                                    <label for="duration_text" class="form-label">Duration Text</label>
                                    <input type="text" name="duration_text" id="duration_text" class="form-input"
                                        placeholder="3 Hari 2 Malam" value="{{ old('duration_text') }}">
                                </div>

                                <div>
                                    <label for="duration_days" class="form-label">Duration Days</label>
                                    <input type="number" name="duration_days" id="duration_days" min="1"
                                        class="form-input" value="{{ old('duration_days') }}">
                                </div>

                                <div>
                                    <label for="meeting_point" class="form-label">Meeting Point</label>
                                    <input type="text" name="meeting_point" id="meeting_point" class="form-input"
                                        placeholder="Lokasi titik kumpul" value="{{ old('meeting_point') }}">
                                </div>

                                <div class="md:col-span-2">
                                    <label for="transport_info" class="form-label">Transport Info</label>
                                    <textarea name="transport_info" id="transport_info" rows="2" class="form-input">{{ old('transport_info') }}</textarea>
                                </div>

                                <div>
                                    <label for="original_price" class="form-label">Harga Normal</label>
                                    <input type="number" name="original_price" id="original_price" min="0"
                                        class="form-input" value="{{ old('original_price') }}">
                                </div>

                                <div>
                                    <label for="price" class="form-label">Harga Promo *</label>
                                    <input type="number" name="price" id="price" min="0" required
                                        class="form-input" value="{{ old('price') }}">
                                </div>

                                <div>
                                    <label for="price_unit" class="form-label">Price Unit</label>
                                    <input type="text" name="price_unit" id="price_unit"
                                        value="{{ old('price_unit', 'IDR') }}" class="form-input">
                                </div>

                                <div>
                                    <label for="min_pax" class="form-label">Minimum Pax</label>
                                    <input type="number" name="min_pax" id="min_pax" min="1"
                                        class="form-input" value="{{ old('min_pax') }}">
                                </div>

                                <div>
                                    <label for="max_quota" class="form-label">Maximum Quota</label>
                                    <input type="number" name="max_quota" id="max_quota" min="1"
                                        class="form-input" value="{{ old('max_quota') }}">
                                </div>

                                <div>
                                    <label for="rating_avg" class="form-label">Rating Average</label>
                                    <input type="number" name="rating_avg" id="rating_avg" min="0"
                                        max="5" step="0.1" class="form-input"
                                        value="{{ old('rating_avg') }}">
                                </div>

                                <div>
                                    <label for="review_count" class="form-label">Review Count</label>
                                    <input type="number" name="review_count" id="review_count" min="0"
                                        class="form-input" value="{{ old('review_count') }}">
                                </div>

                                <div class="md:col-span-2">
                                    <label for="schedule_note" class="form-label">Schedule Note</label>
                                    <textarea name="schedule_note" id="schedule_note" rows="2" class="form-input">{{ old('schedule_note') }}</textarea>
                                </div>

                                <div class="md:col-span-2">
                                    <label for="cover_image_url" class="form-label">Cover Image</label>
                                    <input type="file" name="cover_image_url" id="cover_image_url" accept="image/*"
                                        class="form-input">
                                    <div id="current-cover-preview" class="hidden mt-2 flex items-center gap-3">
                                        <img id="current-cover-img" src="" alt="Preview Cover"
                                            class="w-16 h-16 rounded-lg object-cover border border-slate-200">
                                        <span class="text-xs text-slate-500">
                                            Gambar saat ini (kosongkan jika tidak ingin mengganti).
                                        </span>
                                    </div>
                                </div>

                                <div>
                                    <label for="status" class="form-label">Status *</label>
                                    <select name="status" id="status" required class="form-input">
                                        <option value="draft" @selected(old('status', 'draft') == 'draft')>Draft</option>
                                        <option value="active" @selected(old('status') == 'active')>Active</option>
                                        <option value="inactive" @selected(old('status') == 'inactive')>Inactive</option>
                                    </select>
                                </div>

                                <div class="flex items-center pt-6">
                                    <label class="flex items-center gap-3 cursor-pointer">
                                        <input type="checkbox" name="is_popular" id="is_popular" value="1"
                                            @checked(old('is_popular')) class="w-4 h-4 rounded text-indigo-600">
                                        <span class="text-sm font-medium text-slate-700">
                                            Tandai sebagai paket popular
                                        </span>
                                    </label>
                                </div>

                            </div>
                        </section>

                        {{-- TAB 2: CONTENT --}}
                        <section id="tab-content" class="tab-content hidden space-y-7">

                            {{-- HIGHLIGHTS --}}
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <div>
                                        <h3 class="font-bold text-slate-800">Highlights</h3>
                                        <p class="text-xs text-slate-500 mt-1">
                                            Tempat menarik dalam paket wisata.
                                        </p>
                                    </div>

                                    <button type="button" onclick="addHighlightRow()" class="btn-add">
                                        <i class="fa-solid fa-plus"></i>
                                        Tambah
                                    </button>
                                </div>

                                <div id="highlights-container" class="space-y-3"></div>
                            </div>

                            <div class="border-t border-slate-200"></div>

                            {{-- FACILITIES --}}
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <div>
                                        <h3 class="font-bold text-slate-800">Fasilitas</h3>
                                        <p class="text-xs text-slate-500 mt-1">
                                            Fasilitas yang termasuk dan tidak termasuk.
                                        </p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

                                    <div class="bg-emerald-50/50 border border-emerald-100 rounded-xl p-4">
                                        <div class="flex items-center justify-between mb-4">
                                            <h4 class="font-semibold text-emerald-700 text-sm">
                                                <i class="fa-solid fa-circle-check mr-1"></i>
                                                Include
                                            </h4>

                                            <button type="button" onclick="addFacilityRow('include')" class="btn-add">
                                                <i class="fa-solid fa-plus"></i>
                                            </button>
                                        </div>

                                        <div id="includes-container" class="space-y-3"></div>
                                    </div>

                                    <div class="bg-red-50/50 border border-red-100 rounded-xl p-4">
                                        <div class="flex items-center justify-between mb-4">
                                            <h4 class="font-semibold text-red-700 text-sm">
                                                <i class="fa-solid fa-circle-xmark mr-1"></i>
                                                Exclude
                                            </h4>

                                            <button type="button" onclick="addFacilityRow('exclude')" class="btn-add">
                                                <i class="fa-solid fa-plus"></i>
                                            </button>
                                        </div>

                                        <div id="excludes-container" class="space-y-3"></div>
                                    </div>

                                </div>
                            </div>
                        </section>

                        {{-- TAB 3: ITINERARY --}}
                        <section id="tab-itinerary" class="tab-content hidden">

                            <div class="flex items-center justify-between mb-5">
                                <div>
                                    <h3 class="font-bold text-slate-800">Itinerary Perjalanan</h3>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Susunan aktivitas perjalanan wisata.
                                    </p>
                                </div>

                                <button type="button" onclick="addItineraryRow()" class="btn-add">
                                    <i class="fa-solid fa-plus"></i>
                                    Tambah Itinerary
                                </button>
                            </div>

                            <div id="itineraries-container" class="space-y-4"></div>

                        </section>

                        {{-- TAB 4: SCHEDULE --}}
                        <section id="tab-schedule" class="tab-content hidden">

                            <div class="flex items-center justify-between mb-5">
                                <div>
                                    <h3 class="font-bold text-slate-800">Jadwal Keberangkatan</h3>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Atur tanggal keberangkatan, kuota dan status.
                                    </p>
                                </div>

                                <button type="button" onclick="addScheduleRow()" class="btn-add">
                                    <i class="fa-solid fa-plus"></i>
                                    Tambah Jadwal
                                </button>
                            </div>

                            <div id="schedules-container" class="space-y-4"></div>

                            <div class="flex items-center justify-between mt-5 mb-5">
                                <div>
                                    <h3 class="font-bold text-slate-800">Jadwal Keberangkatan</h3>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Atur tanggal keberangkatan, kuota dan status.
                                    </p>
                                </div>

                                <button type="button" onclick="addScheduleRow()" class="btn-add">
                                    <i class="fa-solid fa-plus"></i>
                                    Tambah Jadwal
                                </button>
                            </div>

                        </section>

                    </div>

                    {{-- MODAL FOOTER --}}
                    <div class="px-6 py-4 border-t border-slate-200 bg-white flex items-center justify-between gap-3">

                        <button type="button" onclick="closeModal()"
                            class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-sm font-semibold">
                            Batal
                        </button>

                        <button type="submit" id="submit-package"
                            class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold">
                            <i class="fa-solid fa-floppy-disk mr-1"></i>
                            Simpan Paket
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>


    {{-- ======================================================
    MODAL DETAIL
====================================================== --}}
    <div id="detail-modal" class="fixed inset-0 z-[90] hidden" role="dialog" aria-modal="true">

        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeDetail()"></div>

        <div class="relative flex items-center justify-center min-h-full p-3 sm:p-5">

            <div class="bg-white w-full max-w-4xl max-h-[90vh] rounded-2xl shadow-2xl overflow-hidden flex flex-col">

                <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center">
                    <div>
                        <h2 class="font-bold text-lg text-slate-800">Detail Tour Package</h2>
                        <p class="text-xs text-slate-500">Informasi lengkap paket wisata.</p>
                    </div>

                    <button type="button" onclick="closeDetail()"
                        class="w-9 h-9 rounded-xl hover:bg-slate-100 text-slate-500">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div id="detail-content" class="p-6 overflow-y-auto">
                    <div class="text-center py-12 text-slate-400">
                        Memuat detail...
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-slate-200 flex justify-end">
                    <button type="button" onclick="closeDetail()"
                        class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 rounded-xl text-sm font-semibold text-slate-600">
                        Tutup
                    </button>
                </div>

            </div>
        </div>
    </div>


    {{-- ======================================================
    DELETE FORM
====================================================== --}}
    <form id="delete-package-form" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>


    {{-- TOAST --}}
    <div id="toast-container" class="fixed top-5 right-5 z-[110] space-y-2">
    </div>
@endsection


@section('css')
    <style>
        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 7px;
        }

        .form-input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
            font-size: 13px;
            color: #334155;
            outline: none;
            transition: .2s;
        }

        .form-input:focus {
            border-color: #6366f1;
            background: white;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .1);
        }

        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 12px;
            border-radius: 9px;
            background: #eef2ff;
            color: #4f46e5;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .btn-add:hover {
            background: #e0e7ff;
        }

        .tab-button {
            color: #94a3b8;
            border-bottom: 2px solid transparent;
            transition: .2s;
        }

        .tab-button:hover {
            color: #4f46e5;
        }

        .tab-button.active-tab {
            color: #4f46e5;
            border-color: #4f46e5;
        }

        .repeat-card {
            padding: 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }

        .repeat-input {
            width: 100%;
            padding: 9px 11px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            font-size: 12px;
            outline: none;
        }

        .repeat-input:focus {
            border-color: #6366f1;
        }

        body.modal-open {
            overflow: hidden;
        }
    </style>
@endsection


@section('js')
    <script>
        /* =========================================================
               DATA DARI LARAVEL
            ========================================================= */
        const tourPackageData = @json($packages->getCollection()->values());
        const storeUrl = @json(route('admin.tour-packages.store'));
        const updateBaseUrl = @json(url('admin/tour-packages'));

        // Input jadwal terakhir dari Laravel jika validasi gagal.
        const oldSchedules = @json(old('schedules', []));
        const hasOldSchedules = @json(session()->hasOldInput('schedules'));

        let highlightIndex = 0;
        let includeIndex = 0;
        let excludeIndex = 0;
        let itineraryIndex = 0;
        let scheduleIndex = 0;

        /* =========================================================
           HELPER
        ========================================================= */
        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            })[char]);
        }
        // function escapeHtml(value) {
        //     return String(value ?? '').replace(/[&<>"']/g, char => ({
        //     '&': '&',
        //         '<': '<',
        //         '>': '>',
        //         '"': '"',
        //         "'": ''
        //     })[char];
        // }

        function formatDateInput(value) {
            if (!value) return '';
            const str = String(value).trim();
            const match = str.match(/^(\d{4}-\d{2}-\d{2})/);
            return match ? match[1] : '';
        }

        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            if (!container) return;

            const toast = document.createElement('div');
            const styles = {
                success: 'bg-emerald-600',
                error: 'bg-red-600',
                warning: 'bg-amber-500'
            };
            const icons = {
                success: 'fa-circle-check',
                error: 'fa-circle-exclamation',
                warning: 'fa-triangle-exclamation'
            };

            toast.className =
                `${styles[type] || styles.success} text-white px-5 py-3 rounded-xl shadow-lg text-sm flex items-center gap-3`;

            const icon = document.createElement('i');
            icon.className = `fa-solid ${icons[type] || icons.success}`;

            const text = document.createElement('span');
            text.textContent = message;

            toast.append(icon, text);
            container.appendChild(toast);

            setTimeout(() => toast.remove(), 3500);
        }

        function setCoverPreview(url = '') {
            const previewBox = document.getElementById('current-cover-preview');
            const previewImg = document.getElementById('current-cover-img');
            if (!previewBox || !previewImg) return;

            if (url) {
                previewImg.src = url;
                previewBox.classList.remove('hidden');
            } else {
                previewImg.src = '';
                previewBox.classList.add('hidden');
            }
        }

        function resetSubmitButton() {
            const button = document.getElementById('submit-package');
            const isEdit = document.getElementById('form-method')?.value === 'PUT';
            if (!button) return;

            button.disabled = false;
            button.innerHTML = isEdit ?
                '<i class="fa-solid fa-floppy-disk mr-1"></i> Update Paket' :
                '<i class="fa-solid fa-floppy-disk mr-1"></i> Simpan Paket';
        }

        /* =========================================================
           MODAL CONTROL
        ========================================================= */
        function switchTab(tabId) {
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.add('hidden');
            });

            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('active-tab');
            });

            document.getElementById(tabId)?.classList.remove('hidden');
            document.querySelector(`[data-tab="${tabId}"]`)?.classList.add('active-tab');
        }

        function closeModal() {
            document.getElementById('package-modal')?.classList.add('hidden');
            document.body.classList.remove('modal-open');
        }

        function closeDetail() {
            document.getElementById('detail-modal')?.classList.add('hidden');
            document.body.classList.remove('modal-open');
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                if (!document.getElementById('detail-modal')?.classList.contains('hidden')) {
                    closeDetail();
                } else if (!document.getElementById('package-modal')?.classList.contains('hidden')) {
                    closeModal();
                }
            }
        });

        window.addEventListener('pageshow', function() {
            resetSubmitButton();
        });

        function resetRepeater() {
            [
                'highlights-container',
                'includes-container',
                'excludes-container',
                'itineraries-container',
                'schedules-container'
            ].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.innerHTML = '';
            });

            highlightIndex = 0;
            includeIndex = 0;
            excludeIndex = 0;
            itineraryIndex = 0;
            scheduleIndex = 0;
        }

        function resetPackageForm() {
            const form = document.getElementById('package-form');
            const slugInput = document.getElementById('slug');
            if (!form) return;

            form.reset();
            if (slugInput) {
                delete slugInput.dataset.manual;
            }

            document.getElementById('form-method').value = 'POST';
            document.getElementById('package_id').value = '';
            form.action = storeUrl;

            resetSubmitButton();
            setCoverPreview('');
            resetRepeater();
            switchTab('tab-general');

            document.getElementById('price_unit').value = 'IDR';
            document.getElementById('status').value = 'draft';
            document.getElementById('is_popular').checked = false;
        }

        /* =========================================================
           CREATE / EDIT MODAL
        ========================================================= */
        function openModal(mode, id = null) {
            const modal = document.getElementById('package-modal');
            const form = document.getElementById('package-form');
            if (!modal || !form) return;

            resetPackageForm();

            if (mode === 'create') {
                document.getElementById('modal-title').textContent = 'Tambah Tour Package Baru';
                resetSubmitButton();
            } else {
                const pkg = tourPackageData.find(item => Number(item.id) === Number(id));

                if (!pkg) {
                    showToast('Data paket tidak ditemukan.', 'error');
                    return;
                }

                form.action = `${updateBaseUrl}/${pkg.id}`;
                document.getElementById('form-method').value = 'PUT';
                document.getElementById('package_id').value = pkg.id;
                document.getElementById('modal-title').textContent = 'Edit Tour Package';
                resetSubmitButton();

                const fields = [
                    'v3_destination_id',
                    'code',
                    'title',
                    'slug',
                    'subtitle',
                    'trip_type',
                    'badge_label',
                    'duration_text',
                    'duration_days',
                    'meeting_point',
                    'transport_info',
                    'original_price',
                    'price',
                    'price_unit',
                    'min_pax',
                    'max_quota',
                    'schedule_note',
                    'rating_avg',
                    'review_count',
                    'status'
                ];

                fields.forEach(field => {
                    const element = document.getElementById(field);
                    if (element) {
                        element.value = pkg[field] ?? '';
                    }
                });

                document.getElementById('is_popular').checked = Boolean(Number(pkg.is_popular));
                setCoverPreview(pkg.cover_image_url || '');

                (pkg.highlights || []).forEach(item => {
                    addHighlightRow(item.spot_name);
                });

                (pkg.facilities || []).forEach(item => {
                    addFacilityRow(item.type === 'exclude' ? 'exclude' : 'include', item.description);
                });

                (pkg.itineraries || []).forEach(item => {
                    addItineraryRow(item);
                });

                (pkg.schedules || []).forEach(item => {
                    addScheduleRow(item);
                });
            }

            modal.classList.remove('hidden');
            document.body.classList.add('modal-open');
        }

        /* =========================================================
           HIGHLIGHTS REPEATER
        ========================================================= */
        function addHighlightRow(value = '') {
            const container = document.getElementById('highlights-container');
            if (!container) return;

            const index = highlightIndex++;
            const row = document.createElement('div');
            row.className = 'flex gap-2 items-center repeat-card';

            row.innerHTML = `
                <div class="w-9 h-9 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-location-dot"></i>
                </div>

                <input type="text"
                    name="highlights[${index}][spot_name]"
                    value="${escapeHtml(value)}"
                    class="repeat-input"
                    placeholder="Nama tempat menarik">

                <button type="button"
                    onclick="this.closest('.repeat-card').remove()"
                    class="w-9 h-9 shrink-0 text-red-500 hover:bg-red-50 rounded-lg">
                    <i class="fa-solid fa-trash"></i>
                </button>
            `;

            container.appendChild(row);
        }

        /* =========================================================
           FACILITIES REPEATER
        ========================================================= */
        function addFacilityRow(type = 'include', value = '') {
            const normalizedType = type === 'exclude' ? 'exclude' : 'include';
            const isInclude = normalizedType === 'include';

            const container = document.getElementById(
                isInclude ? 'includes-container' : 'excludes-container'
            );
            if (!container) return;

            const index = isInclude ? includeIndex++ : excludeIndex++;
            const row = document.createElement('div');
            row.className = 'flex gap-2 items-center repeat-card';

            row.innerHTML = `
                <input type="hidden"
                    name="facilities[${normalizedType}][${index}][type]"
                    value="${escapeHtml(normalizedType)}">

                <input type="text"
                    name="facilities[${normalizedType}][${index}][description]"
                    value="${escapeHtml(value)}"
                    class="repeat-input"
                    placeholder="Deskripsi fasilitas">

                <button type="button"
                    onclick="this.closest('.repeat-card').remove()"
                    class="w-8 h-8 shrink-0 text-red-500 hover:bg-red-50 rounded-lg">
                    <i class="fa-solid fa-trash"></i>
                </button>
            `;

            container.appendChild(row);
        }

        /* =========================================================
           ITINERARY REPEATER
        ========================================================= */
        function addItineraryRow(data = {}) {
            const container = document.getElementById('itineraries-container');
            if (!container) return;

            const index = itineraryIndex++;
            const row = document.createElement('div');
            row.className = 'repeat-card space-y-3';

            row.innerHTML = `
                <div class="flex items-center justify-between">
                    <h4 class="font-semibold text-sm text-slate-700">
                        <i class="fa-solid fa-route text-indigo-500 mr-1"></i>
                        Itinerary
                    </h4>

                    <button type="button"
                        onclick="this.closest('.repeat-card').remove()"
                        class="text-red-500 text-sm hover:text-red-700">
                        <i class="fa-solid fa-trash mr-1"></i> Hapus
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="form-label">Hari Ke</label>
                        <input type="number"
                            min="1"
                            name="itineraries[${index}][day_number]"
                            value="${escapeHtml(data.day_number)}"
                            class="repeat-input"
                            placeholder="1">
                    </div>

                    <div>
                        <label class="form-label">Waktu / Label</label>
                        <input type="text"
                            name="itineraries[${index}][time_label]"
                            value="${escapeHtml(data.time_label)}"
                            class="repeat-input"
                            placeholder="07:00 - 08:00">
                    </div>
                </div>

                <div>
                    <label class="form-label">Deskripsi Aktivitas</label>
                    <textarea
                        name="itineraries[${index}][activity_description]"
                        rows="3"
                        class="repeat-input"
                        placeholder="Deskripsikan aktivitas perjalanan...">${escapeHtml(data.activity_description)}</textarea>
                </div>
            `;

            container.appendChild(row);
        }

        /* =========================================================
           SCHEDULE REPEATER
        ========================================================= */
        function addScheduleRow(data = {}) {
            const container = document.getElementById('schedules-container');
            if (!container) return;

            const index = scheduleIndex++;
            const row = document.createElement('div');
            row.className = 'repeat-card space-y-4';

            row.innerHTML = `
                <div class="flex items-center justify-between">
                    <h4 class="font-semibold text-sm text-slate-700">
                        <i class="fa-solid fa-calendar-days text-indigo-500 mr-1"></i>
                        Jadwal Keberangkatan
                    </h4>

                    <button type="button"
                        onclick="this.closest('.repeat-card').remove()"
                        class="text-red-500 text-sm hover:text-red-700">
                        <i class="fa-solid fa-trash mr-1"></i> Hapus
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="form-label">Tanggal Berangkat</label>
                        <input type="date"
                            name="schedules[${index}][departure_date]"
                            value="${escapeHtml(formatDateInput(data.departure_date))}"
                            class="repeat-input">
                    </div>

                    <div>
                        <label class="form-label">Tanggal Pulang</label>
                        <input type="date"
                            name="schedules[${index}][return_date]"
                            value="${escapeHtml(formatDateInput(data.return_date))}"
                            class="repeat-input">
                    </div>

                    <div>
                        <label class="form-label">Total Kuota</label>
                        <input type="number"
                            min="1"
                            name="schedules[${index}][quota_total]"
                            value="${escapeHtml(data.quota_total)}"
                            class="repeat-input"
                            placeholder="20">
                    </div>

                    <div>
                        <label class="form-label">Kuota Terisi</label>
                        <input type="number"
                            min="0"
                            name="schedules[${index}][quota_booked]"
                            value="${escapeHtml(data.quota_booked ?? 0)}"
                            class="repeat-input"
                            placeholder="0">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="form-label">Status Jadwal</label>
                        <select name="schedules[${index}][status]" class="repeat-input">
                            <option value="open" ${data.status === 'open' ? 'selected' : ''}>Open</option>
                            <option value="full" ${data.status === 'full' ? 'selected' : ''}>Full</option>
                            <option value="ongoing" ${data.status === 'ongoing' ? 'selected' : ''}>Ongoing</option>
                            <option value="completed" ${data.status === 'completed' ? 'selected' : ''}>Completed</option>
                            <option value="cancelled" ${data.status === 'cancelled' ? 'selected' : ''}>Cancelled</option>
                        </select>
                    </div>
                </div>
            `;

            container.appendChild(row);
        }

        /* =========================================================
           DETAIL MODAL
        ========================================================= */
        function viewDetail(id) {
            const pkg = tourPackageData.find(item => Number(item.id) === Number(id));
            const content = document.getElementById('detail-content');

            if (!pkg || !content) {
                showToast('Data detail tidak ditemukan.', 'error');
                return;
            }

            const price = new Intl.NumberFormat('id-ID').format(pkg.price || 0);

            const highlights = (pkg.highlights || []).map(item => `
                <li class="flex gap-2 items-start text-sm text-slate-600">
                    <i class="fa-solid fa-location-dot text-indigo-500 mt-1"></i>
                    <span>${escapeHtml(item.spot_name)}</span>
                </li>
            `).join('');

            const facilities = (pkg.facilities || []).map(item => `
                <li class="flex gap-2 items-start text-sm text-slate-600">
                    <i class="fa-solid ${item.type === 'include' ? 'fa-circle-check text-emerald-500' : 'fa-circle-xmark text-red-500'} mt-1"></i>
                    <span>${escapeHtml(item.description)}</span>
                </li>
            `).join('');

            const itineraries = (pkg.itineraries || []).map(item => `
                <div class="border-l-2 border-indigo-200 pl-4 py-2">
                    <p class="text-xs text-indigo-600 font-semibold">
                        Hari ${escapeHtml(item.day_number)} - ${escapeHtml(item.time_label)}
                    </p>
                    <p class="text-sm text-slate-600 mt-1">
                        ${escapeHtml(item.activity_description)}
                    </p>
                </div>
            `).join('');

            const schedules = (pkg.schedules || []).map(item => `
                <div class="p-3 border border-slate-200 rounded-xl">
                    <div class="flex justify-between gap-2">
                        <p class="font-semibold text-sm text-slate-700">
                            ${escapeHtml(item.departure_date)}
                        </p>
                        <span class="text-xs px-2 py-1 bg-indigo-50 text-indigo-600 rounded-lg">
                            ${escapeHtml(item.status)}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-2">
                        Pulang: ${escapeHtml(item.return_date)}
                    </p>
                    <p class="text-xs text-slate-500 mt-1">
                        Kuota: ${escapeHtml(item.quota_booked ?? 0)} / ${escapeHtml(item.quota_total ?? 0)}
                    </p>
                </div>
            `).join('');

            content.innerHTML = `
                <div class="space-y-6">
                    <div class="flex flex-col md:flex-row gap-5">
                        <div class="w-full md:w-64 h-48 rounded-xl bg-slate-100 overflow-hidden shrink-0">
                            ${pkg.cover_image_url
                                ? `<img src="${escapeHtml(pkg.cover_image_url)}" class="w-full h-full object-cover" alt="${escapeHtml(pkg.title)}">`
                                : `<div class="w-full h-full flex items-center justify-center text-slate-400"><i class="fa-solid fa-image text-4xl"></i></div>`
                            }
                        </div>

                        <div class="flex-1">
                            <span class="text-xs font-semibold text-indigo-600">
                                ${escapeHtml(pkg.code)}
                            </span>

                            <h3 class="text-xl font-bold text-slate-800 mt-1">
                                ${escapeHtml(pkg.title)}
                            </h3>

                            <p class="text-sm text-slate-500 mt-2">
                                ${escapeHtml(pkg.subtitle)}
                            </p>

                            <div class="mt-4">
                                <p class="text-xs text-slate-400">Harga Paket</p>
                                <p class="text-2xl font-bold text-indigo-600">
                                    ${escapeHtml(pkg.price_unit || 'IDR')} ${price}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        <div class="bg-slate-50 p-3 rounded-xl">
                            <p class="text-xs text-slate-400">Durasi</p>
                            <p class="font-semibold text-sm text-slate-700 mt-1">
                                ${escapeHtml(pkg.duration_text || '-')}
                            </p>
                        </div>

                        <div class="bg-slate-50 p-3 rounded-xl">
                            <p class="text-xs text-slate-400">Trip Type</p>
                            <p class="font-semibold text-sm text-slate-700 mt-1">
                                ${escapeHtml(pkg.trip_type || '-')}
                            </p>
                        </div>

                        <div class="bg-slate-50 p-3 rounded-xl">
                            <p class="text-xs text-slate-400">Rating</p>
                            <p class="font-semibold text-sm text-slate-700 mt-1">
                                ${escapeHtml(pkg.rating_avg || 0)} / 5
                            </p>
                        </div>

                        <div class="bg-slate-50 p-3 rounded-xl">
                            <p class="text-xs text-slate-400">Status</p>
                            <p class="font-semibold text-sm text-slate-700 mt-1">
                                ${escapeHtml(pkg.status)}
                            </p>
                        </div>
                    </div>

                    <div>
                        <h4 class="font-bold text-slate-800 mb-3">Highlights</h4>
                        <ul class="space-y-2">
                            ${highlights || '<li class="text-sm text-slate-400">Belum ada highlights.</li>'}
                        </ul>
                    </div>

                    <div>
                        <h4 class="font-bold text-slate-800 mb-3">Fasilitas</h4>
                        <ul class="space-y-2">
                            ${facilities || '<li class="text-sm text-slate-400">Belum ada fasilitas.</li>'}
                        </ul>
                    </div>

                    <div>
                        <h4 class="font-bold text-slate-800 mb-3">Itinerary</h4>
                        <div class="space-y-3">
                            ${itineraries || '<p class="text-sm text-slate-400">Belum ada itinerary.</p>'}
                        </div>
                    </div>

                    <div>
                        <h4 class="font-bold text-slate-800 mb-3">Jadwal Keberangkatan</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            ${schedules || '<p class="text-sm text-slate-400">Belum ada jadwal.</p>'}
                        </div>
                    </div>
                </div>
            `;

            document.getElementById('detail-modal')?.classList.remove('hidden');
            document.body.classList.add('modal-open');
        }

        /* =========================================================
           DELETE PACKAGE
        ========================================================= */
        function deletePackage(id, title) {
            if (!confirm(`Apakah Anda yakin ingin menghapus paket "${title}"?`)) {
                return;
            }

            const form = document.getElementById('delete-package-form');
            if (!form) return;

            form.action = `${updateBaseUrl}/${id}`;
            form.submit();
        }

        /* =========================================================
           FORM SUBMIT & AUTO SLUG
        ========================================================= */
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('package-form');
            const titleInput = document.getElementById('title');
            const slugInput = document.getElementById('slug');

            if (form) {
                form.addEventListener('submit', function(e) {
                    if (!this.checkValidity()) {
                        e.preventDefault();

                        const invalidField = this.querySelector(':invalid');
                        const parentTab = invalidField?.closest('.tab-content');
                        if (parentTab?.id) {
                            switchTab(parentTab.id);
                        }

                        this.reportValidity();
                        resetSubmitButton();
                        return;
                    }

                    const button = document.getElementById('submit-package');
                    if (button) {
                        button.disabled = true;
                        button.innerHTML = `
                            <i class="fa-solid fa-spinner fa-spin mr-2"></i>
                            Menyimpan...
                        `;
                    }
                });
            }

            if (titleInput && slugInput) {
                titleInput.addEventListener('input', function() {
                    if (!slugInput.dataset.manual) {
                        slugInput.value = this.value
                            .toLowerCase()
                            .trim()
                            .replace(/[^a-z0-9]+/g, '-')
                            .replace(/^-|-$/g, '');
                    }
                });

                slugInput.addEventListener('input', function() {
                    this.dataset.manual = this.value.trim() !== '' ? 'true' : '';
                });
            }

            @if ($errors->any())
                const isUpdate = @json(old('_method') === 'PUT');
                const oldPackageId = @json(old('package_id'));

                // Buka kembali modal sesuai proses sebelumnya.
                openModal(isUpdate ? 'edit' : 'create', oldPackageId);

                // Pulihkan jadwal yang dikirim sebelum validasi gagal.
                // Jangan mengambil ulang jadwal dari database karena pengguna
                // mungkin sudah mengubah tanggal, kuota, atau statusnya.
                if (hasOldSchedules) {
                    const scheduleContainer = document.getElementById('schedules-container');

                    if (scheduleContainer) {
                        scheduleContainer.innerHTML = '';
                        scheduleIndex = 0;

                        const schedulesToRestore = Array.isArray(oldSchedules)
                            ? oldSchedules
                            : Object.values(oldSchedules || {});

                        schedulesToRestore.forEach(function(schedule) {
                            addScheduleRow({
                                departure_date: schedule?.departure_date ?? '',
                                return_date: schedule?.return_date ?? '',
                                quota_total: schedule?.quota_total ?? '',
                                quota_booked: schedule?.quota_booked ?? 0,
                                status: schedule?.status ?? 'open'
                            });
                        });
                    }
                }

                // Jika kesalahan berasal dari jadwal, langsung tampilkan tab Jadwal.
                const validationErrors = @json($errors->keys());
                const hasScheduleError = validationErrors.some(function(key) {
                    return key.startsWith('schedules');
                });
                const hasItineraryError = validationErrors.some(function(key) {
                    return key.startsWith('itineraries');
                });

                if (hasScheduleError) {
                    switchTab('tab-schedule');
                } else if (hasItineraryError) {
                    switchTab('tab-itinerary');
                } else {
                    switchTab('tab-general');
                }

                showToast(
                    'Periksa kembali input yang belum valid. Input jadwal sebelumnya tetap dipertahankan.',
                    'error'
                );
            @endif

            @if (session('success'))
                showToast(@json(session('success')), 'success');
            @endif

            @if (session('error'))
                showToast(@json(session('error')), 'error');
            @endif
        });
    </script>
@endsection
