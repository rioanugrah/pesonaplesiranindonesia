@extends('layouts.backend.v3.admin.app')
@section('title')
    Destination Form
@endsection
@section('content')
    <div class="mx-auto">
        <!-- Header Form -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                <a href="{{ route('admin.destinations.index') }}"
                    class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-slate-800 transition">
                    &larr; Kembali ke Daftar
                </a>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
                    {{ isset($destination) ? 'Edit Destinasi' : 'Tambah Destinasi Baru' }}
                </h1>
            </div>
        </div>

        <form action="{{ isset($destination) ? route('admin.destinations.update', $destination) : route('destinations.store') }}"
            method="POST" enctype="multipart/form-data"
            class="bg-white rounded-3xl shadow-sm border border-slate-200/80 overflow-hidden">
            @csrf
            @if (isset($destination))
                @method('PUT')
            @endif

            <div class="p-6 sm:p-8 space-y-6">
                <!-- Grid Nama & Wilayah -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-bold text-slate-700 mb-2">
                            Nama Destinasi <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" maxlength="100" required
                            value="{{ old('name', $destination->name ?? '') }}" placeholder="Misal: Kawah Ijen"
                            class="w-full px-4 py-2.5 rounded-xl border @error('name') border-rose-500 bg-rose-50/30 @else border-slate-300 @enderror text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                        @error('name')
                            <p class="text-xs font-medium text-rose-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="region" class="block text-sm font-bold text-slate-700 mb-2">
                            Provinsi / Wilayah
                        </label>
                        <input type="text" name="region" id="region" maxlength="100" list="region-suggestions"
                            value="{{ old('region', $destination->region ?? '') }}"
                            placeholder="Misal: Jawa Timur, Bali, NTT"
                            class="w-full px-4 py-2.5 rounded-xl border @error('region') border-rose-500 @else border-slate-300 @enderror text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">
                        <datalist id="region-suggestions">
                            @foreach ($suggestedRegions ?? [] as $item)
                                <option value="{{ $item }}">
                            @endforeach
                        </datalist>
                        @error('region')
                            <p class="text-xs font-medium text-rose-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Deskripsi -->
                <div>
                    <label for="description" class="block text-sm font-bold text-slate-700 mb-2">
                        Deskripsi Destinasi
                    </label>
                    <textarea name="description" id="description" rows="4"
                        placeholder="Ceritakan keindahan, lokasi, atau daya tarik utama destinasi ini..."
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition">{{ old('description', $destination->description ?? '') }}</textarea>
                    @error('description')
                        <p class="text-xs font-medium text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Thumbnail Upload & Live Preview -->
                <div class="p-5 bg-slate-50/80 rounded-2xl border border-slate-200/80 space-y-4">
                    <div class="flex items-center justify-between">
                        <label class="text-sm font-bold text-slate-800">Gambar Thumbnail</label>
                        <span class="text-xs text-slate-400">JPG, PNG, WEBP (Maks. 2MB)</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-5 items-center">
                        <!-- Kotak Preview -->
                        <div class="sm:col-span-5">
                            <div
                                class="relative aspect-video rounded-xl overflow-hidden bg-slate-200/70 border border-slate-300/80 flex items-center justify-center">
                                <img id="thumbnail-preview"
                                    src="{{ old('thumbnail_url', $destination->thumbnail_url ?? '') }}" alt="Preview"
                                    class="{{ empty(old('thumbnail_url', $destination->thumbnail_url ?? '')) ? 'hidden' : '' }} w-full h-full object-cover">
                                <div id="thumbnail-placeholder"
                                    class="{{ !empty(old('thumbnail_url', $destination->thumbnail_url ?? '')) ? 'hidden' : '' }} text-center p-4">
                                    <svg class="w-8 h-8 text-slate-400 mx-auto mb-1" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span class="text-[11px] font-medium text-slate-500 block">Pratinjau Gambar</span>
                                </div>
                            </div>
                        </div>

                        <!-- Input File & URL -->
                        <div class="sm:col-span-7 space-y-3">
                            <div>
                                <label for="thumbnail" class="block text-xs font-semibold text-slate-600 mb-1">Unggah dari
                                    Perangkat</label>
                                <input type="file" name="thumbnail" id="thumbnail" accept="image/*"
                                    onchange="previewFile(this)"
                                    class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-600 file:text-white hover:file:bg-emerald-700 cursor-pointer">
                                @error('thumbnail')
                                    <p class="text-xs font-medium text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="thumbnail_url" class="block text-xs font-semibold text-slate-600 mb-1">Atau
                                    Tempel URL Gambar</label>
                                <input type="url" name="thumbnail_url" id="thumbnail_url"
                                    oninput="previewUrl(this.value)"
                                    value="{{ old('thumbnail_url', $destination->thumbnail_url ?? '') }}"
                                    placeholder="https://images.unsplash.com/..."
                                    class="w-full px-3.5 py-2 bg-white rounded-xl border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                                @error('thumbnail_url')
                                    <p class="text-xs font-medium text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            @if (isset($destination) && $destination->thumbnail_url)
                                <label
                                    class="inline-flex items-center gap-2 text-xs text-rose-600 font-medium cursor-pointer pt-1">
                                    <input type="checkbox" name="remove_thumbnail" value="1"
                                        class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                    <span>Hapus gambar thumbnail saat ini</span>
                                </label>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Status Aktif -->
                <div class="flex items-center justify-between p-4 rounded-2xl border border-slate-200/80 bg-white">
                    <div>
                        <span class="text-sm font-bold text-slate-800 block">Status Publikasi Destinasi</span>
                        <span class="text-xs text-slate-500">Aktifkan agar destinasi dapat ditampilkan di katalog
                            wisata.</span>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" class="sr-only peer"
                            {{ old('is_active', $destination->is_active ?? true) ? 'checked' : '' }}>
                        <div
                            class="w-12 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-emerald-500/20 rounded-full peer peer-checked:after:translate-x-6 peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600">
                        </div>
                    </label>
                </div>
            </div>

            <!-- Footer Tombol -->
            <div class="px-6 sm:px-8 py-4 bg-slate-50 border-t border-slate-200/80 flex items-center justify-end gap-3">
                <a href="{{ route('admin.destinations.index') }}"
                    class="px-5 py-2.5 text-sm font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-200/60 rounded-xl transition">
                    Batal
                </a>
                <button type="submit"
                    class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-xl shadow-sm shadow-emerald-600/20 transition">
                    {{ isset($destination) ? 'Simpan Perubahan' : 'Simpan Destinasi' }}
                </button>
            </div>
        </form>
    </div>
@endsection
@section('js')
    <script>
        function previewFile(input) {
            const preview = document.getElementById('thumbnail-preview');
            const placeholder = document.getElementById('thumbnail-placeholder');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewUrl(url) {
            const preview = document.getElementById('thumbnail-preview');
            const placeholder = document.getElementById('thumbnail-placeholder');
            if (url && url.startsWith('http')) {
                preview.src = url;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            } else if (!url) {
                preview.classList.add('hidden');
                placeholder.classList.remove('hidden');
            }
        }
    </script>
@endsection
