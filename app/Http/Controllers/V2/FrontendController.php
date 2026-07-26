<?php

namespace App\Http\Controllers\V2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\Http\Controllers\Payment\TripayController;

use App\Models\Trip;
use App\Models\TripSchedule;
use App\Models\TripExtra;
use App\Models\Booking;
use App\Models\BookingDeparture;
use App\Models\BookingExtra;
use App\Models\Payment;

use \Carbon\Carbon;
use DB;

class FrontendController extends Controller
{
    function __construct(
        TripayController $tripayPayment,
        Booking $booking,
        BookingDeparture $bookingDeparture,
        BookingExtra $bookingExtra,
        Payment $payment,
        Trip $trip,
        TripExtra $trip_extra,
        TripSchedule $tripSchedule,
    ){
        $this->tripay_payment = $tripayPayment;
        $this->trip = $trip;
        $this->trip_schedule = $tripSchedule;
        $this->booking = $booking;
        $this->bookingDeparture = $bookingDeparture;
        $this->bookingExtra = $bookingExtra;
        $this->payment = $payment;
        $this->trip_extra = $trip_extra;
    }

    public function index()
    {
        // $data['trips'] = $this->trip->all();
        $data['trips'] = $this->trip->where('status','Active')->orderBy('created_at','desc')->paginate(8);

        return view('frontend.v2.index',$data);
    }

    public function tentang_kami()
    {
        return view('frontend.v2.tentang_kami');
    }

    public function trip()
    {
        $data['trips'] = $this->trip->orderBy('created_at','desc')->paginate(10);
        
        return view('frontend.trips.index',$data);
    }

    public function trip_detail($id,$trip_code)
    {
        $data['trip_detail'] = $this->trip->where('id',$id)->where('trip_code',$trip_code)->first();

        if (empty($data['trip_detail'])) {
            return redirect()->back()->with('error','Trip Tidak Ditemukan');
        }

        $data['listPayments'] = json_decode($this->tripay_payment->getPayment())->data;

        return view('frontend.v2.trips.detail',$data);
    }

    public function checkout_simpan(Request $request, $id, $trip_code)
    {
        DB::beginTransaction();
        try {
            $packet = $this->trip->where('id',$id)->where('trip_code',$trip_code)->first();

            if (empty($packet)) {
                return redirect()->back()->with('error','Trip Tidak Ditemukan');
            }

            $kode_jenis_transaksi = 'TRX-BRMO';
            $kode_random_transaksi = Carbon::now()->format('Ym').rand(100,999);

            $inputPayment['id'] = Str::uuid()->toString();
            $inputPayment['payment_method'] = explode('|',$request->method)[0];

            $idBooking = Str::uuid()->toString();

            if ($request->extra_id) {
                $idExtraPrice = $request->extra_id;
                $extraPrice = $this->trip_extra->whereIn('id',$idExtraPrice)->sum('extra_price');

                $extraList = $this->trip_extra->whereIn('id',$idExtraPrice)->get();

                foreach ($extraList as $key => $value) {
                    $this->bookingExtra->create([
                        'booking_id' => $idBooking,
                        'booking_extra_name' => $value->extra_name,
                        'booking_extra_price' => $value->extra_price,
                    ]);
                }
            }else{
                $extraPrice = 0;
            }

            if (explode('|',$request->method)[0] == 'QRISC') {
                if ($packet->trip_category == 'O') {
                    $trip_date = $request->tour_date;
                    $trip_time = $request->tour_time;
                    $adult = $request->adults;
                    $child = $request->children;

                    $cekSchedule = $this->trip_schedule->select('trip_prices')->where('trip_id',$id)->where('trip_date',$trip_date)->first();

                    $priceAdult = json_decode($cekSchedule->trip_prices)->prices->adult;
                    $priceChild = json_decode($cekSchedule->trip_prices)->prices->children;

                    // $feeAdmin = ( (($priceAdult * $adult) + ($priceChild * $child)) * ((explode('|',$request->method)[2] / 100) + explode('|',$request->method)[1]));
                    $feeAdmin = ( (($priceAdult * $adult) + ($priceChild * $child)) * (explode('|',$request->method)[2] / 100) + explode('|',$request->method)[1] );
                    $inputPayment['fee_admin'] = $feeAdmin;

                    $amount = ($priceAdult * $adult) + ($priceChild * $child);

                    $inputPayment['amount'] = $amount;

                    // dd($request->all(),$cekSchedule,$amount,$feeAdmin);
                }else{
                    $trip_date = $request->tour_date;
                    $trip_time = $request->tour_time;
                    $adult = $request->adults;
                    $child = $request->children;

                    $cekSchedule = $this->trip_schedule->select('trip_prices')->where('trip_id',$id)->where('trip_date',$trip_date)->first();

                    $priceAdult = json_decode($cekSchedule->trip_prices)->prices->adult;
                    $priceChild = json_decode($cekSchedule->trip_prices)->prices->children;

                    $feeAdmin = ( (($priceAdult * $adult) + ($priceChild * $child)) * (explode('|',$request->method)[2] / 100) + explode('|',$request->method)[1] );
                    $inputPayment['fee_admin'] = $feeAdmin;

                    $amount = ($priceAdult * $adult) + ($priceChild * $child);

                    $inputPayment['amount'] = $amount;
                }
            }else{
                $trip_date = $request->tour_date;
                $trip_time = $request->tour_time;
                $adult = $request->adults;
                $child = $request->children;

                $cekSchedule = $this->trip_schedule->select('trip_prices')->where('trip_id',$id)->where('trip_date',$trip_date)->first();

                $priceAdult = json_decode($cekSchedule->trip_prices)->prices->adult;
                $priceChild = json_decode($cekSchedule->trip_prices)->prices->children;

                $feeAdmin = explode('|',$request->method)[1];
                $inputPayment['fee_admin'] = $feeAdmin;

                $amount = ($priceAdult * $adult) + ($priceChild * $child);

                $inputPayment['amount'] = $amount;
            }

            $inputPayment['payment_billing'] = json_encode([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->no_telp,
            ]);

            $paymentDetail = $this->tripay_payment->requestTransaction(
                $packet->trip_name,
                $inputPayment['payment_method'],$amount,
                $request->first_name,$request->last_name,$request->email,$request->no_telp,
                $kode_random_transaksi,
                // $url_return
                route('frontend.paymentSuccess')
                // route('b.ticket_bromo.invoice',['transaction_code' => $input['transaction_code']])
            );

            $inputPayment['payment_references'] = json_decode($paymentDetail)->data->reference;

            $data['transaction'] = $this->payment->create($inputPayment);

            $data['booking'] = $this->booking->create([
                'id' => $idBooking,
                'user_id' => auth()->user()->generate,
                'payment_id' => $inputPayment['id'],
                'booking_code' => 'E-TIKET'.$kode_random_transaksi,
                'booking_name' => $packet->trip_name,
                'total_price' => $inputPayment['amount'],
            ]);

            $this->bookingDeparture->create([
                'booking_id' => $idBooking,
                'booking_date' => $trip_date,
                'booking_time' => $trip_time,
                'num_of_adult' => $adult,
                'num_of_child' => $child,
                'adult_price' => $priceAdult,
                'child_price' => $priceChild,
            ]);

            DB::commit();

            \Mail::to($request->email)
                // ->cc('rioanugrah999@gmail.com')
                ->send(new \App\Mail\Payment($data['transaction']));

            return redirect(json_decode($paymentDetail)->data->checkout_url);

        } catch (\Exception $th) {
            return $th;
        }

    }

    public function payment_success()
    {
        $data['detailPayment'] = json_decode($this->tripay_payment->detailTransaction(request()->get('tripay_reference')));
        // dd($data);
        return view('frontend.v2.payment.orderSuccess',$data);
    }
}
