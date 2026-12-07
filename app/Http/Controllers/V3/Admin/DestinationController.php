<?php

namespace App\Http\Controllers\V3\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use App\Models\v3\V3Destination as Destination;

use \Carbon\Carbon;

use File;
use Image;

class DestinationController extends Controller
{
    public function index(Request $request)
    {
        $query = Destination::query();

        // Filter pencarian berdasarkan nama, slug, atau wilayah
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('region', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan wilayah spesifik
        if ($request->filled('region')) {
            $query->where('region', $request->region);
        }

        // Filter berdasarkan status aktif
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $destinations = $query->latest()->paginate(10)->withQueryString();

        // Data tambahan yang dikirim ke Blade View agar UI informatif
        $stats = [
            'total'    => Destination::count(),
            'active'   => Destination::where('is_active', true)->count(),
            'inactive' => Destination::where('is_active', false)->count(),
            'regions'  => Destination::whereNotNull('region')->distinct('region')->count('region'),
        ];

        $regions = Destination::whereNotNull('region')
            ->where('region', '!=', '')
            ->distinct()
            ->orderBy('region')
            ->pluck('region');

        return view('backend.v3.admin.destinations.index', compact('destinations', 'stats', 'regions'));
    }

    /**
     * Menampilkan form tambah destinasi baru.
     */
    public function create()
    {
        // Daftar saran provinsi untuk memudahkan input di Blade
        $suggestedRegions = [
            'Bali', 'Jawa Timur', 'Jawa Tengah', 'DI Yogyakarta', 'Jawa Barat',
            'Nusa Tenggara Timur', 'Nusa Tenggara Barat', 'Sumatera Utara', 'Sulawesi Selatan', 'Papua Barat'
        ];

        return view('backend.v3.admin.destinations.form', compact('suggestedRegions'));
    }

    /**
     * Menyimpan data destinasi baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:100',
            'region'        => 'nullable|string|max:100',
            'description'   => 'nullable|string',
            'thumbnail'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'thumbnail_url' => 'nullable|url|max:255',
        ], [
            'name.required'       => 'Nama destinasi wajib diisi.',
            'name.max'            => 'Nama destinasi maksimal 100 karakter.',
            'thumbnail.image'     => 'File harus berupa gambar.',
            'thumbnail.max'       => 'Ukuran gambar maksimal 2MB.',
            'thumbnail_url.url'   => 'Format URL gambar tidak valid.',
        ]);

        if ($request->hasFile('thumbnail')) {
            // $path = $request->file('thumbnail')->store('destinations', 'public');
            // $validated['thumbnail_url'] = Storage::url($path);
            $file = $request->file('thumbnail');
            $tujuanUpload = 'plesiranindonesia/trip/destination/';
            $img = Image::make($file->path());
            $watermark =  Image::make(public_path('logo/logoppiwhite.png'));
            $watermarkSize = $img->width() - 20; //size of the image minus 20 margins
            $watermarkSize = $img->width() / 2; //half of the image size
            $resizePercentage = 80;//70% less then an actual image (play with this value)
            $watermarkSize = round($img->width() * ((100 - $resizePercentage) / 100), 2); //watermark will be $resizePercentage less then the actual width of the image
            
            $watermark->resize($watermarkSize, null, function ($constraint) {
                $constraint->aspectRatio();
            });

            $img->insert($watermark, 'top-left', 50, 50);
            $img = $img->encode('webp', 75);

            $fileName = 'thumb_'.Carbon::now()->format('dmY_His').'_'.rand(1000,9999).'.webp';
            $filePath = 'plesiranindonesia/trip/destination/'.$fileName;

            Storage::disk('s3')->put($filePath, $img->stream(),"public");
            $resultThumbImage = Storage::disk('s3')->url($filePath);
            $validated['thumbnail_url'] = $resultThumbImage;
        }

        $validated['slug'] = Str::slug($request->name);
        // Checkbox HTML tidak terkirim jika tidak dicentang, sehingga dipastikan boolean
        $validated['is_active'] = $request->boolean('is_active');

        Destination::create($validated);

        return redirect()
            ->route('admin.destinations.index')
            ->with('success', 'Destinasi "' . $validated['name'] . '" berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail lengkap satu destinasi.
     */
    public function show(Destination $destination)
    {
        return view('backend.v3.admin.destinations.show', compact('destination'));
    }

    /**
     * Menampilkan form edit destinasi.
     */
    public function edit(Destination $destination)
    {
        $suggestedRegions = [
            'Bali', 'Jawa Timur', 'Jawa Tengah', 'DI Yogyakarta', 'Jawa Barat',
            'Nusa Tenggara Timur', 'Nusa Tenggara Barat', 'Sumatera Utara', 'Sulawesi Selatan', 'Papua Barat'
        ];

        return view('backend.v3.admin.destinations.form', compact('destination', 'suggestedRegions'));
    }

    /**
     * Memperbarui data destinasi di database.
     */
    public function update(Request $request, Destination $destination)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:100',
            'region'        => 'nullable|string|max:100',
            'description'   => 'nullable|string',
            'thumbnail'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'thumbnail_url' => 'nullable|url|max:255',
        ]);

        if ($request->hasFile('thumbnail')) {
            // $this->deleteLocalThumbnail($destination->thumbnail_url);
            // $path = $request->file('thumbnail')->store('destinations', 'public');
            // $validated['thumbnail_url'] = Storage::url($path);
            $file = $request->file('thumbnail');
            $tujuanUpload = 'plesiranindonesia/trip/destination/';
            $img = Image::make($file->path());
            $watermark =  Image::make(public_path('logo/logoppiwhite.png'));
            $watermarkSize = $img->width() - 20; //size of the image minus 20 margins
            $watermarkSize = $img->width() / 2; //half of the image size
            $resizePercentage = 80;//70% less then an actual image (play with this value)
            $watermarkSize = round($img->width() * ((100 - $resizePercentage) / 100), 2); //watermark will be $resizePercentage less then the actual width of the image
            
            $watermark->resize($watermarkSize, null, function ($constraint) {
                $constraint->aspectRatio();
            });

            $img->insert($watermark, 'top-left', 50, 50);
            $img = $img->encode('webp', 75);

            $fileName = 'thumb_'.Carbon::now()->format('dmY_His').'_'.rand(1000,9999).'.webp';
            $filePath = 'plesiranindonesia/trip/destination/'.$fileName;

            Storage::disk('s3')->put($filePath, $img->stream(),"public");
            $resultThumbImage = Storage::disk('s3')->url($filePath);
            $validated['thumbnail_url'] = $resultThumbImage;

        } elseif ($request->boolean('remove_thumbnail')) {
            // $this->deleteLocalThumbnail($destination->thumbnail_url);
            $validated['thumbnail_url'] = null;
        }

        $validated['slug'] = Str::slug($request->name);
        
        $validated['is_active'] = $request->boolean('is_active');

        $destination->update($validated);

        return redirect()
            ->route('admin.destinations.index')
            ->with('success', 'Perubahan pada "' . $destination->name . '" berhasil disimpan!');
    }

    /**
     * Mengubah status aktif/nonaktif langsung dari tabel index.
     */
    public function toggleStatus(Destination $destination)
    {
        $destination->update([
            'is_active' => !$destination->is_active
        ]);

        $statusText = $destination->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Destinasi \"{$destination->name}\" berhasil {$statusText}.");
    }

    /**
     * Menghapus destinasi dari database.
     */
    public function destroy(Destination $destination)
    {
        $name = $destination->name;
        $this->deleteLocalThumbnail($destination->thumbnail_url);
        $destination->delete();

        return redirect()
            ->route('admin.destinations.index')
            ->with('success', "Destinasi \"{$name}\" telah dihapus permanen.");
    }

    /**
     * Helper untuk menghapus file gambar lokal jika ada.
     */
    private function deleteLocalThumbnail(?string $url): void
    {
        if ($url && str_starts_with($url, '/storage/')) {
            $oldPath = str_replace('/storage/', '', $url);
            Storage::disk('public')->delete($oldPath);
        }
    }
}
