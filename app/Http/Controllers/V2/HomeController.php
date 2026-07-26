<?php

namespace App\Http\Controllers\V2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Controllers\Payment\TripayController;
use App\Models\Booking;
use App\Models\BookingDeparture;
use App\Models\BookingExtra;
use App\Models\Payment;

use Dompdf\Dompdf;
use Dompdf\Options;
use PDF;
use DNS2D;

class HomeController extends Controller
{
    function __construct(
        TripayController $tripayPayment,
        Booking $booking,
        BookingDeparture $bookingDeparture,
        BookingExtra $bookingExtra,
        Payment $payment
    ){
        $this->middleware('auth');

        $this->tripay_payment = $tripayPayment;
        $this->booking = $booking;
        $this->bookingDeparture = $bookingDeparture;
        $this->bookingExtra = $bookingExtra;
        $this->payment = $payment;
    }

    public function index_user()
    {
        $data['bookings'] = $this->booking->where('user_id', auth()->user()->generate)->orderBy('created_at','desc')->paginate(10);
        // dd($data);
        // $data['payments'] = $this->payment->orderBy('created_at','desc')->paginate(10);
        return view('backend.dashboard_user.home.v2.index',$data);
    }

    public function booking_pdf_user($id, $booking_code)
    {
        $data['booking'] = $this->booking->with('bookingExtra')->where('id',$id)->where('booking_code',$booking_code)->first();
        // dd($data);
        if (empty($data['booking'])) {
            return redirect()->back();
        }

        $data['barcode'] = DNS2D::getBarcodeHTML($data['booking']['id'], 'QRCODE', 5,5);

        // return view('backend.dashboard_user.home.cetakpdf',$data);

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultPaperSize', 'A4');
        $dompdf = new Dompdf($options);

        $dompdf->loadHtml('backend.dashboard_user.home.cetakpdf',$data);
        $dompdf->render();
        return $dompdf->stream();
    }
}
