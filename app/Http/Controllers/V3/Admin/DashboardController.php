<?php

namespace App\Http\Controllers\V3\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

use App\Models\v3\Booking;
use App\Models\v3\Destination;
use App\Models\v3\TourPackage;

class DashboardController extends Controller
{
    function __construct(
        Booking $booking,
        Destination $destination,
        TourPackage $tourPackage
    ){
        $this->booking = $booking;
        $this->destination = $destination;
        $this->tourPackage = $tourPackage;
    }
    
    public function index(Request $request)
    {
        // Filter paket wisata
        $query = TourPackage::with('destination');

        // Pencarian nama dan kode paket
        $query->when($request->filled('search'), function ($q) use ($request) {
            $search = $request->search;

            $q->where(function ($sub) use ($search) {
                $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('subtitle', 'like', "%{$search}%");
            });
        });

        // Filter destinasi
        $query->when($request->filled('destination_id'), function ($q) use ($request) {
            $q->where('v3_destination_id', $request->destination_id);
        });

        // Filter tipe perjalanan
        $query->when($request->filled('trip_type'), function ($q) use ($request) {
            $q->where('trip_type', $request->trip_type);
        });

        // Filter status
        $query->when($request->filled('status'), function ($q) use ($request) {
            $q->where('status', $request->status);
        });

        // Data paket
        $packages = $query
            ->orderByDesc('is_popular')
            ->orderByDesc('created_at')
            ->paginate(9)
            ->withQueryString();

        // Data destinasi
        $destinations = Destination::orderBy('name')->get();

        // Statistik paket wisata
        $stats = [
            'total_packages' => TourPackage::count(),

            'active_packages' => TourPackage::where(
                'status',
                'active'
            )->count(),

            'popular_packages' => TourPackage::where(
                'is_popular',
                true
            )->count(),

            'avg_rating' => TourPackage::where(
                'review_count',
                '>',
                0
            )->avg('rating_avg') ?? 0,

            'total_reviews' => TourPackage::sum('review_count'),
        ];

        return view(
            'backend.v3.admin.dashboard',
            compact('packages', 'destinations', 'stats')
        );
    }
}
