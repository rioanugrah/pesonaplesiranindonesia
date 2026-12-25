<?php

namespace App\Http\Controllers\V3;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

use App\Http\Resources\FrontendTripsResource;
use App\Http\Resources\FrontendPaketWisataResource;
use App\Http\Resources\FrontendTripResourceCollection;

use App\Models\Trip;
use App\Models\v3\V3Destination;
use App\Models\v3\V3TourPackage;
use Storage;

class FrontendController extends Controller
{
    function __construct(
        V3TourPackage $trip
    )
    {
        $this->trip = $trip;
    }

    public function index(Request $request)
    {
        $request->validate([
            'destination_id' => [
                'nullable',
                'integer',
                'exists:v3_destinations,id'
            ],
            'trip_type' => [
                'nullable',
                Rule::in([
                    'open',
                    'private',
                    'honeymoon',
                    'corporate'
                ])
            ],
            'pax' => [
                'nullable',
                'integer',
                'min:1',
                'max:99'
            ],
            'search' => [
                'nullable',
                'string',
                'max:180'
            ],
        ]);

        $query = V3TourPackage::with('destination')
            ->where('status', 'active');

        // Filter destinasi
        $query->when($request->filled('destination_id'), function ($q) use ($request) {
            $q->where(
                'v3_destination_id',
                $request->destination_id
            );
        });

        // Filter tipe perjalanan
        $query->when($request->filled('trip_type'), function ($q) use ($request) {
            $q->where('trip_type', $request->trip_type);
        });

        // Filter jumlah peserta
        $query->when($request->filled('pax'), function ($q) use ($request) {
            $pax = (int) $request->pax;

            $q->where('min_pax', '<=', $pax)
            ->where('max_quota', '>=', $pax);
        });

        // Pencarian paket
        $query->when($request->filled('search'), function ($q) use ($request) {
            $search = $request->search;

            $q->where(function ($sub) use ($search) {
                $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('subtitle', 'like', "%{$search}%")
                    ->orWhereHas('destination', function ($destination) use ($search) {
                        $destination->where('name', 'like', "%{$search}%");
                    });
            });
        });

        // Ambil data paket
        $trips = $query
            ->orderByDesc('is_popular')
            ->orderBy('price')
            ->paginate(12)
            ->withQueryString();

        // Ambil destinasi
        $destinations = V3Destination::orderBy('name')->get();

        return view('frontend.v3.index', compact(
            'trips',
            'destinations'
        ));
    }

    public function tentangKami()
    {
        return view('frontend.v3.tentangKami');
    }

    public function kontak()
    {
        return view('frontend.v3.kontak');
    }

    public function paketWisata()
    {
        $data['trips'] = FrontendPaketWisataResource::collection($this->trip->where('status','Active')->orderBy('created_at','desc')->get());

        return view('frontend.v3.paketWisata',$data);
    }

    public function paketWisataDetail($slug)
    {
        $trip = $this->trip->with([
                'destination',
                'highlights' => fn ($q) => $q->orderBy('sort_order'),
                'facilities' => fn ($q) => $q->orderBy('sort_order'),
                'itineraries' => fn ($q) => $q->orderBy('day_number')->orderBy('sort_order'),
                'schedules' => fn ($q) => $q->where('status', 'open')
                                            ->whereDate('departure_date', '>=', now())
                                            ->orderBy('departure_date'),
            ])
            ->where('slug', $slug)
            ->where('status', 'active')
            ->first();

        if (!$trip) {
            return redirect()->back()->with('error', 'Trip Tidak Ditemukan');
        }

        $data['trip'] = $trip;

        // Paket wisata populer lainnya (exclude paket yang sedang dibuka)
        $data['related_trips'] = $this->trip->with('destination')
            ->where('id', '!=', $trip->id)
            ->where('status', 'active')
            ->orderByDesc('is_popular')
            ->limit(3)
            ->get();

        return view('frontend.v3.trips.detail', $data);
    }
}
