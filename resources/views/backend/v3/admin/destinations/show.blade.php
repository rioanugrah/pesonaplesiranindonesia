@extends('layouts.backend.v3.admin.app')
@section('title')
    {{ $destination->name }}
@endsection
@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb & Tombol Aksi -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('admin.destinations.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-slate-900 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar
        </a>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.destinations.edit', $destination) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit Destinasi
            </a>
        </div>
    </div>

    <!-- Card Utama -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200/80 overflow-hidden">
        <!-- Banner Gambar -->
        <div class="relative h-72 sm:h-96 bg-slate-100">
            @if($destination->thumbnail_url)
                <img src="{{ $destination->thumbnail_url }}" alt="{{ $destination->name }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex flex-col items-center justify-center text-slate-400">
                    <svg class="w-16 h-16 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span class="text-sm font-medium">Tidak ada gambar thumbnail</span>
                </div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/70 via-transparent to-transparent"></div>
            
            <div class="absolute bottom-6 left-6 right-6 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        @if($destination->region)
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-white/90 text-slate-900 backdrop-blur-xs">
                                📍 {{ $destination->region }}
                            </span>
                        @endif
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $destination->is_active ? 'bg-emerald-500 text-white' : 'bg-slate-600 text-white' }}">
                            {{ $destination->is_active ? 'Aktif Publik' : 'Nonaktif' }}
                        </span>
                    </div>
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">{{ $destination->name }}</h1>
                </div>
            </div>
        </div>

        <!-- Konten Detail -->
        <div class="p-6 sm:p-8 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 p-4 bg-slate-50 rounded-2xl border border-slate-200/60 text-xs">
                <div>
                    <span class="text-slate-400 block">Slug URL</span>
                    <span class="font-mono font-semibold text-slate-800 mt-0.5 block">/{{ $destination->slug }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block">Dibuat Pada</span>
                    <span class="font-semibold text-slate-800 mt-0.5 block">{{ $destination->created_at->translatedFormat('d F Y, H:i') }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block">Terakhir Diperbarui</span>
                    <span class="font-semibold text-slate-800 mt-0.5 block">{{ $destination->updated_at->diffForHumans() }}</span>
                </div>
            </div>

            <div>
                <h2 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-3">Deskripsi Destinasi</h2>
                <div class="prose prose-slate max-w-none text-slate-700 leading-relaxed whitespace-pre-line">
                    {{ $destination->description ?: 'Belum ada deskripsi rinci yang ditulis untuk destinasi wisata ini.' }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection