<?php

namespace App\Http\Controllers\V3\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Carbon\Carbon;

use App\Models\v3\V3Booking;
use App\Models\v3\V3BookingPayment;
use App\Models\v3\V3TourPackage;
use App\Models\v3\V3PackageSchedule;

class BookingController extends Controller
{
    /**
     * Daftar booking
     */
    public function index(Request $request)
    {
        $query = V3Booking::with([
            'tourPackage',
            'schedule',
        ])->withCount('payments');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('booking_status')) {
            $query->where(
                'booking_status',
                $request->booking_status
            );
        }

        if ($request->filled('payment_status')) {
            $query->where(
                'payment_status',
                $request->payment_status
            );
        }

        if ($request->filled('date_from')) {
            $query->whereDate(
                'departure_date',
                '>=',
                $request->date_from
            );
        }

        if ($request->filled('date_to')) {
            $query->whereDate(
                'departure_date',
                '<=',
                $request->date_to
            );
        }

        $data['bookings'] = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $data['totalBookings'] = V3Booking::count();

        $data['pendingBookings'] = V3Booking::where(
            'booking_status',
            'pending'
        )->count();

        $data['confirmedBookings'] = V3Booking::where(
            'booking_status',
            'confirmed'
        )->count();

        $data['totalRevenue'] = V3Booking::sum('paid_amount');

        return view(
            'backend.v3.admin.bookings.index',
            $data
        );
    }

    /**
     * Form tambah booking
     */
    public function create()
    {
        $data['packages'] = V3TourPackage::where(
            'status',
            'active'
        )->orderBy('title')->get();

        $data['schedules'] = V3PackageSchedule::with(
            'tourPackage'
        )->get();

        return view(
            'backend.v3.admin.bookings.create',
            $data
        );
    }

    /**
     * Simpan booking
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'v3_tour_package_id' => [
                'nullable',
                'exists:v3_tour_packages,id'
            ],

            'v3_package_schedule_id' => [
                'nullable',
                'exists:v3_package_schedules,id'
            ],

            'customer_name' => 'required|string|max:150',
            'customer_phone' => 'required|string|max:30',
            'customer_email' => 'nullable|email|max:150',
            'pax_count' => 'required|integer|min:1',
            'departure_date' => 'required|date',
            'unit_price' => 'required|numeric|min:0',
            'special_notes' => 'nullable|string',

            'booking_status' => [
                'required',
                Rule::in([
                    'pending',
                    'confirmed',
                    'completed',
                    'cancelled'
                ])
            ],
        ]);

        if (
            empty($validated['v3_tour_package_id']) &&
            !empty($validated['v3_package_schedule_id'])
        ) {
            return back()->withInput()->withErrors([
                'v3_package_schedule_id' =>
                    'Custom Trip tidak dapat menggunakan jadwal paket.'
            ]);
        }

        if (!empty($validated['v3_package_schedule_id'])) {
            $schedule = V3PackageSchedule::findOrFail(
                $validated['v3_package_schedule_id']
            );

            if (
                $schedule->v3_tour_package_id !=
                $validated['v3_tour_package_id']
            ) {
                return back()->withInput()->withErrors([
                    'v3_package_schedule_id' =>
                        'Jadwal tidak sesuai dengan paket wisata.'
                ]);
            }
        }

        DB::transaction(function () use ($validated) {

            $dateCode = now()->format('Ymd');

            $lastBooking = V3Booking::whereDate(
                'created_at',
                today()
            )->lockForUpdate()->count();

            $bookingCode = 'INV-' . $dateCode . '-' .
                str_pad($lastBooking + 1, 3, '0', STR_PAD_LEFT);

            $total = $validated['unit_price'] *
                $validated['pax_count'];

            V3Booking::create([
                ...$validated,
                'booking_code' => $bookingCode,
                'total_amount' => $total,
                'paid_amount' => 0,
                'payment_status' => 'unpaid',
            ]);
        });

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Booking berhasil ditambahkan.');
    }

    /**
     * Detail booking
     */
    public function show(V3Booking $booking)
    {
        $booking->load([
            'tourPackage',
            'schedule',
            'payments',
        ]);

        return view(
            'backend.v3.admin.bookings.show',
            compact('booking')
        );
    }

    /**
     * Form edit
     */
    public function edit(V3Booking $booking)
    {
        $data['booking'] = $booking;

        $data['packages'] = V3TourPackage::orderBy(
            'title'
        )->get();

        $data['schedules'] = V3PackageSchedule::with(
            'tourPackage'
        )->get();

        return view(
            'backend.v3.admin.bookings.edit',
            $data
        );
    }

    /**
     * Update booking
     */
    public function update(
        Request $request,
        V3Booking $booking
    ) {
        $validated = $request->validate([
            'v3_tour_package_id' => [
                'nullable',
                'exists:v3_tour_packages,id'
            ],

            'v3_package_schedule_id' => [
                'nullable',
                'exists:v3_package_schedules,id'
            ],

            'customer_name' => 'required|string|max:150',
            'customer_phone' => 'required|string|max:30',
            'customer_email' => 'nullable|email|max:150',
            'pax_count' => 'required|integer|min:1',
            'departure_date' => 'required|date',
            'unit_price' => 'required|numeric|min:0',
            'special_notes' => 'nullable|string',

            'booking_status' => [
                'required',
                Rule::in([
                    'pending',
                    'confirmed',
                    'completed',
                    'cancelled'
                ])
            ],
        ]);

        if (
            empty($validated['v3_tour_package_id']) &&
            !empty($validated['v3_package_schedule_id'])
        ) {
            return back()->withInput()->withErrors([
                'v3_package_schedule_id' =>
                    'Custom Trip tidak dapat menggunakan jadwal paket.'
            ]);
        }

        if (!empty($validated['v3_package_schedule_id'])) {
            $schedule = V3PackageSchedule::findOrFail(
                $validated['v3_package_schedule_id']
            );

            if (
                $schedule->v3_tour_package_id !=
                $validated['v3_tour_package_id']
            ) {
                return back()->withInput()->withErrors([
                    'v3_package_schedule_id' =>
                        'Jadwal tidak sesuai dengan paket wisata.'
                ]);
            }
        }

        $total = $validated['unit_price'] *
            $validated['pax_count'];

        if ($total < (float) $booking->paid_amount) {
            return back()->withInput()->withErrors([
                'unit_price' =>
                    'Total booking tidak boleh lebih kecil dari pembayaran yang sudah diverifikasi.'
            ]);
        }

        $booking->update([
            ...$validated,
            'total_amount' => $total,
        ]);

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Booking berhasil diperbarui.');
    }

    /**
     * Hapus booking
     */
    public function destroy(V3Booking $booking)
    {
        DB::transaction(function () use ($booking) {

            foreach ($booking->payments as $payment) {
                if ($payment->proof_image_url) {
                    Storage::disk('public')->delete(
                        $payment->proof_image_url
                    );
                }
            }

            $booking->delete();
        });

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Booking berhasil dihapus.');
    }

    /**
     * Tambah pembayaran
     */
    public function storePayment(
        Request $request,
        V3Booking $booking
    ) {
        $validated = $request->validate([
            'payment_reference' => 'nullable|string|max:100',
            'payment_method' => 'required|string|max:50',

            'payment_type' => [
                'required',
                Rule::in([
                    'dp',
                    'installment',
                    'full_payment'
                ])
            ],

            'amount' => 'required|numeric|min:1',
            'proof_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($booking->booking_status === 'cancelled') {
            return back()->withErrors([
                'amount' => 'Booking yang dibatalkan tidak dapat menerima pembayaran.'
            ]);
        }

        if ($booking->remaining_amount <= 0) {
            return back()->withErrors([
                'amount' => 'Booking sudah lunas.'
            ]);
        }

        if ($validated['amount'] > $booking->remaining_amount) {
            return back()->withErrors([
                'amount' => 'Nominal pembayaran melebihi sisa tagihan.'
            ]);
        }

        $path = null;

        if ($request->hasFile('proof_image')) {
            $path = $request->file('proof_image')
                ->store('booking-payments', 'public');
        }

        V3BookingPayment::create([
            'v3_booking_id' => $booking->id,
            'payment_reference' =>
                $validated['payment_reference'] ?? null,
            'payment_method' => $validated['payment_method'],
            'payment_type' => $validated['payment_type'],
            'amount' => $validated['amount'],
            'proof_image_url' => $path,
        ]);

        return back()->with(
            'success',
            'Pembayaran berhasil dicatat dan menunggu verifikasi.'
        );
    }

    /**
     * Verifikasi pembayaran
     */
    public function verifyPayment(
        V3Booking $booking,
        V3BookingPayment $payment
    ) {
        abort_if(
            $payment->v3_booking_id !== $booking->id,
            404
        );

        if ($payment->verified_at) {
            return back()->with(
                'info',
                'Pembayaran sudah diverifikasi.'
            );
        }

        if ($booking->booking_status === 'cancelled') {
            return back()->withErrors([
                'payment' => 'Booking dibatalkan.'
            ]);
        }

        DB::transaction(function () use ($booking, $payment) {

            $booking = V3Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            $payment = V3BookingPayment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->verified_at) {
                return;
            }

            $newPaidAmount = (float) $booking->paid_amount +
                (float) $payment->amount;

            if ($newPaidAmount > (float) $booking->total_amount) {
                abort(422, 'Pembayaran melebihi total tagihan.');
            }

            $payment->update([
                'verified_at' => now(),
            ]);

            $booking->update([
                'paid_amount' => $newPaidAmount,
                'payment_status' => $newPaidAmount >=
                    (float) $booking->total_amount
                    ? 'paid'
                    : ($newPaidAmount >=
                        (float) $booking->total_amount * 0.5
                        ? 'dp_50'
                        : 'unpaid'),
            ]);
        });

        return back()->with(
            'success',
            'Pembayaran berhasil diverifikasi.'
        );
    }
}
