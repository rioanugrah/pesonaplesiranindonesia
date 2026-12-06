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
        Trip $trip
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

    public function detail($id)
    {
        // $data['trip'] = $this->trip->findOrFail($id)->toResource(FrontendTripResource::class);
        $data['trip'] = new FrontendTripsResource($this->trip->where('id',$id)
                                                            ->where('status','Active')
                                                            ->first());
        // $tripModel = $this->trip->where('id',$id)
        //                         ->where('status','Active')
        //                         ->first();
        // $trip = new FrontendTripsResource($tripModel);
        // return view('frontend.v3.trips.testview',compact('trip'));

        if(empty($data['trip']))
        {
            return redirect()->back()->with('error','Trip Tidak Ditemukan');   
        }

        // dd($data['trip']);

        // dd(json_decode($data['trip']['trip_gallery']));

        foreach (json_decode($data['trip']['trip_gallery']) as $key => $tripGallery) {
            $data['tripGalleries'][] = [
                'src' => $tripGallery->trip_gallery,
                'caption' => $data['trip']['trip_name']
            ];
        }

        // dd($data);

        return view('frontend.v3.trips.detail',$data);
    }
}
