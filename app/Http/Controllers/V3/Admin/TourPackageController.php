<?php

namespace App\Http\Controllers\V3\Admin;

use App\Http\Controllers\Controller;
use App\Models\v3\V3Destination;
use App\Models\v3\V3TourPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

use \Carbon\Carbon;

use File;
use Image;

class TourPackageController extends Controller
{
    public function index(Request $request)
    {
        $query = V3TourPackage::with([
            'destination',
            'highlights',
            'facilities',
            'itineraries',
            'schedules',
        ]);

        // SEARCH
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('subtitle', 'like', "%{$search}%")
                    ->orWhere('meeting_point', 'like', "%{$search}%");
            });
        }

        // FILTER
        $query->when($request->filled('destination_id'), function ($q) use ($request) {
            $q->where('v3_destination_id', $request->destination_id);
        });

        $query->when($request->filled('trip_type'), function ($q) use ($request) {
            $q->where('trip_type', $request->trip_type);
        });

        $query->when($request->filled('status'), function ($q) use ($request) {
            $q->where('status', $request->status);
        });

        $packages = $query->latest()
            ->paginate(15)
            ->withQueryString();

        $destinations = V3Destination::where('is_active', true)
            ->orderBy('name')
            ->get();

        $tripTypes = [
            'open',
            'private',
            'honeymoon',
            'corporate',
        ];

        $stats = [
            'total' => V3TourPackage::count(),
            'active' => V3TourPackage::where('status', 'active')->count(),
            'draft' => V3TourPackage::where('status', 'draft')->count(),
            'popular' => V3TourPackage::where('is_popular', true)->count(),
            'rating' => number_format(
                V3TourPackage::avg('rating_avg') ?? 0,
                2
            ),
        ];

        return view(
            'backend.v3.admin.tourPackages.index',
            compact(
                'packages',
                'destinations',
                'tripTypes',
                'stats'
            )
        );
    }

    /**
     * STORE
     */
    public function store(Request $request)
    {
        $validated = $this->validatePackage($request);

        try {
            DB::transaction(function () use ($request, $validated) {
                $packageData = $this->extractPackageData($request, $validated);

                $package = V3TourPackage::create($packageData);

                $this->syncRelations($package, $request);
            });

            return redirect()
                ->route('admin.tour-packages.index')
                ->with('success', 'Paket wisata berhasil ditambahkan.');
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan paket wisata: ' . $e->getMessage());
        }
    }

    /**
     * UPDATE
     */
    public function update(Request $request, V3TourPackage $tourPackage)
    {
        $validated = $this->validatePackage($request, $tourPackage->id);

        try {
            DB::transaction(function () use ($request, $validated, $tourPackage) {
                $packageData = $this->extractPackageData($request, $validated);
                // dd($validated);

                $tourPackage->update($packageData);

                $this->syncRelations($tourPackage, $request);
            });

            return redirect()
                ->route('admin.tour-packages.index')
                ->with('success', 'Paket wisata berhasil diperbarui.');
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui paket wisata: ' . $e->getMessage());
        }
    }

    /**
     * TOGGLE POPULAR
     */
    public function togglePopular(V3TourPackage $tourPackage)
    {
        try {
            $tourPackage->is_popular = ! $tourPackage->is_popular;
            $tourPackage->save();

            return response()->json([
                'success' => true,
                'message' => 'Status popular berhasil diperbarui.',
                'is_popular' => (bool) $tourPackage->is_popular,
            ]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status popular.',
            ], 500);
        }
    }

    /**
     * UPDATE STATUS
     */
    public function updateStatus(Request $request, V3TourPackage $tourPackage)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['active', 'draft', 'inactive']),
            ],
        ]);

        try {
            $tourPackage->update([
                'status' => $validated['status'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Status paket berhasil diperbarui.',
                'status' => $tourPackage->status,
            ]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status paket.',
            ], 500);
        }
    }

    /**
     * DESTROY
     */
    public function destroy(V3TourPackage $tourPackage)
    {
        try {
            DB::transaction(function () use ($tourPackage) {
                $tourPackage->delete();
            });

            return redirect()
                ->route('admin.tour-packages.index')
                ->with('success', 'Paket wisata berhasil dihapus.');
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->with('error', 'Gagal menghapus paket wisata.');
        }
    }

    /**
     * PISAHKAN DATA UTAMA DARI RELASI
     */
    private function extractPackageData(Request $request, array $validated): array
    {
        $packageData = $validated;

        unset(
            $packageData['highlights'],
            $packageData['facilities'],
            $packageData['itineraries'],
            $packageData['schedules']
        );

        $rawSlug = $validated['slug'] ?? '';
        $packageData['slug'] = ! empty($rawSlug)
            ? Str::slug($rawSlug)
            : Str::slug($validated['title']);

        $packageData['is_popular'] = $request->boolean('is_popular');
        $packageData['price_unit'] = $validated['price_unit'] ?? 'IDR';

        if ($request->file('cover_image_url')) {
            $file = $request->file('cover_image_url');
            $tujuanUpload = 'plesiranindonesia/trip/'.$packageData['code'];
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

            $fileName = 'trip_wisata_'.Carbon::now()->format('dmY_His').'_'.rand(1000,9999).'.webp';
            $filePath = 'plesiranindonesia/trip/'.$packageData['code'].'/'.$fileName;

            Storage::disk('s3')->put($filePath, $img->stream(),"public");
            $resultTripImage = Storage::disk('s3')->url($filePath);
            $packageData['cover_image_url'] = $resultTripImage;
        }

        return $packageData;
    }

    /**
     * VALIDATION
     */
    private function validatePackage(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            // GENERAL
            'v3_destination_id' => [
                'required',
                'exists:v3_destinations,id',
            ],
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('v3_tour_packages', 'code')->ignore($ignoreId),
            ],
            'title' => [
                'required',
                'string',
                'max:180',
            ],
            'slug' => [
                'nullable',
                'string',
                'max:200',
                Rule::unique('v3_tour_packages', 'slug')->ignore($ignoreId),
            ],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'trip_type' => [
                'required',
                Rule::in(['open', 'private', 'honeymoon', 'corporate']),
            ],
            'badge_label' => ['nullable', 'string', 'max:50'],
            'is_popular' => ['nullable', 'boolean'],
            'duration_text' => ['required', 'string', 'max:80'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:65535'],
            'meeting_point' => ['required', 'string', 'max:255'],
            'transport_info' => ['nullable', 'string', 'max:255'],
            'original_price' => ['nullable', 'numeric', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'price_unit' => ['required', 'string', 'max:50'],
            'min_pax' => ['required', 'integer', 'min:1'],
            'max_quota' => ['required', 'integer', 'min:1'],
            'schedule_note' => ['nullable', 'string', 'max:150'],
            'rating_avg' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'review_count' => ['nullable', 'integer', 'min:0'],
            'cover_image_url' => ['nullable', 'file'],
            'status' => [
                'required',
                Rule::in(['active', 'draft', 'inactive']),
            ],

            // HIGHLIGHTS
            'highlights' => ['sometimes', 'array'],
            'highlights.*.spot_name' => ['nullable', 'string', 'max:255'],

            // FACILITIES
            'facilities' => ['sometimes', 'array'],
            'facilities.include' => ['sometimes', 'array'],
            'facilities.include.*.description' => ['nullable', 'string', 'max:255'],
            'facilities.exclude' => ['sometimes', 'array'],
            'facilities.exclude.*.description' => ['nullable', 'string', 'max:255'],

            // ITINERARIES
            'itineraries' => ['sometimes', 'array'],
            'itineraries.*.day_number' => ['nullable', 'integer', 'min:1'],
            'itineraries.*.time_label' => ['nullable', 'string', 'max:100'],
            'itineraries.*.activity_description' => ['nullable', 'string'],

            // SCHEDULES
            'schedules' => ['sometimes', 'array'],
            'schedules.*.departure_date' => ['nullable', 'date'],
            'schedules.*.return_date' => ['nullable', 'date', 'after_or_equal:schedules.*.departure_date'],
            'schedules.*.quota_total' => ['nullable', 'integer', 'min:0'],
            'schedules.*.quota_booked' => ['nullable', 'integer', 'min:0'],
            'schedules.*.status' => [
                'nullable',
                Rule::in(['open', 'full', 'ongoing', 'completed', 'cancelled']),
            ],
        ]);
    }

    /**
     * SYNC CHILD RELATIONS
     */
    private function syncRelations(V3TourPackage $package, Request $request): void
    {
        // 1. HIGHLIGHTS
        if ($request->boolean('sync_highlights')) {
            $package->highlights()->delete();

            foreach ($request->input('highlights', []) as $item) {
                $spotName = trim((string) data_get($item, 'spot_name', ''));

                if ($spotName === '') {
                    continue;
                }

                $package->highlights()->create([
                    'spot_name' => $spotName,
                ]);
            }
        }

        // 2. FACILITIES
        if ($request->boolean('sync_facilities')) {
            $package->facilities()->delete();

            foreach (['include', 'exclude'] as $type) {
                $items = $request->input("facilities.{$type}", []);

                foreach ($items as $item) {
                    $description = trim((string) data_get($item, 'description', ''));

                    if ($description === '') {
                        continue;
                    }

                    $package->facilities()->create([
                        'type' => $type,
                        'description' => $description,
                    ]);
                }
            }
        }

        // 3. ITINERARIES
        if ($request->boolean('sync_itineraries')) {
            $package->itineraries()->delete();

            foreach ($request->input('itineraries', []) as $item) {
                $activity = trim((string) data_get($item, 'activity_description', ''));

                if ($activity === '') {
                    continue;
                }

                $package->itineraries()->create([
                    'day_number' => (int) data_get($item, 'day_number', 1),
                    'time_label' => data_get($item, 'time_label'),
                    'activity_description' => $activity,
                ]);
            }
        }

        // 4. SCHEDULES
        if ($request->boolean('sync_schedules')) {
            $package->schedules()->delete();

            foreach ($request->input('schedules', []) as $item) {
                $departureDate = data_get($item, 'departure_date');

                if (empty($departureDate)) {
                    continue;
                }

                $package->schedules()->create([
                    'departure_date' => $departureDate,
                    'return_date' => data_get($item, 'return_date'),
                    'quota_total' => (int) data_get($item, 'quota_total', 0),
                    'quota_booked' => (int) data_get($item, 'quota_booked', 0),
                    'status' => data_get($item, 'status', 'open'),
                ]);
            }
        }
    }
}
