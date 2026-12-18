<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

use App\Models\Payment;

use Telegram\Bot\Laravel\Facades\Telegram;
use Telegram\Bot\FileUpload\InputFile;

use \Carbon\Carbon;

class TripayController extends Controller
{
    function __construct(
        Payment $payment
    ){
        if (env('TRIPAY_IS_PRODUCTION') == false) {
            $this->tripay_api_key = env('TRIPAY_API_KEY_SANDBOX');
            $this->tripay_private_key = env('TRIPAY_PRIVATE_KEY_SANDBOX');
            $this->tripay_merchant = env('TRIPAY_MERCHANT_SANDBOX');
            $this->tripay_url = env('TRIPAY_SANDBOX');
        }else{
            $this->tripay_api_key = env('TRIPAY_API_KEY_PRODUCTION');
            $this->tripay_private_key = env('TRIPAY_PRIVATE_KEY_PRODUCTION');
            $this->tripay_merchant = env('TRIPAY_MERCHANT_PRODUCTION');
            $this->tripay_url = env('TRIPAY_PRODUCTION');
        }

        $this->payment = $payment;
    }

    public function getPayment()
    {
        $apiKey = $this->tripay_api_key;
        $url_tripay = $this->tripay_url;
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_FRESH_CONNECT  => true,
            CURLOPT_URL            => $url_tripay.'/merchant/payment-channel',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER         => false,
            CURLOPT_HTTPHEADER     => ['Authorization: Bearer '.$apiKey],
            CURLOPT_FAILONERROR    => false,
            CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4
        ));

        $response = curl_exec($curl);
        // dd($response);
        $error = curl_error($curl);

        curl_close($curl);

        // echo empty($error) ? $response : $error;
        return $response ? $response : $error;
        // return 'test';
    }

    public function requestTransaction(
        $product,
        $method,$amount,
        $first_name,$last_name,$email,$phone,
        $merchantRef,$url
    )
    {
        $apiKey       = $this->tripay_api_key;
        $privateKey   = $this->tripay_private_key;
        $merchantCode = $this->tripay_merchant;
        $merchantRef  = $merchantRef;
        $amount       = $amount;
        $url_tripay   = $this->tripay_url;
        $return_url   = $url;

        $data = [
            'method'         => $method,
            'merchant_ref'   => $merchantRef,
            'amount'         => $amount,
            'customer_name'  => $first_name.' '.$last_name,
            'customer_email' => $email,
            'customer_phone' => $phone,
            'order_items'    => [
                [
                    'name'        => $product,
                    'price'       => $amount,
                    'quantity'    => 1,
                    // 'product_url' => 'https://tokokamu.com/product/nama-produk-1',
                    // 'image_url'   => 'https://tokokamu.com/product/nama-produk-1.jpg',
                    ]
                ],
                // 'return_url'   => 'https://domainanda.com/redirect',
                'callback_url'   => env('APP_URL').'/api/callback',
                'return_url'   => $return_url,
                'expired_time' => (time() + (24 * 60 * 60)), // 24 jam
                'signature'    => hash_hmac('sha256', $merchantCode.$merchantRef.$amount, $privateKey)
            ];

            $curl = curl_init();

            curl_setopt_array($curl, [
                CURLOPT_FRESH_CONNECT  => true,
                CURLOPT_URL            => $url_tripay.'/transaction/create',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HEADER         => false,
                CURLOPT_HTTPHEADER     => ['Authorization: Bearer '.$apiKey],
                CURLOPT_FAILONERROR    => false,
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => http_build_query($data),
                CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4
            ]);

            $response = curl_exec($curl);
            $error = curl_error($curl);

            curl_close($curl);
            // dd(json_decode($response)->data);
            // echo empty($error) ? $response : $error;
            return $response ? $response : $error;
    }

    public function handle(Request $request)
    {
        // dd($request->all());
        $privateKey = $this->tripay_private_key;
        $callbackSignature = $request->server('HTTP_X_CALLBACK_SIGNATURE');
        // dd($callbackSignature);
        // return $callbackSignature;
        $json = $request->getContent();
        $signature = hash_hmac('sha256', $json, $privateKey);
        if ($signature !== (string) $callbackSignature) {
            return Response::json([
                'success' => false,
                'message' => 'Invalid signature',
            ]);
        }

        if ('payment_status' !== (string) $request->server('HTTP_X_CALLBACK_EVENT')) {
            return Response::json([
                'success' => false,
                'message' => 'Unrecognized callback event, no action was taken',
            ]);
        }

        $data = json_decode($json);

        if (JSON_ERROR_NONE !== json_last_error()) {
            return Response::json([
                'success' => false,
                'message' => 'Invalid data sent by tripay',
            ]);
        }

        $invoiceId = $data->merchant_ref;
        $tripayReference = $data->reference;
        // return $tripayReference;
        $status = strtoupper((string) $data->status);

        if ($data->is_closed_payment === 1) {
            $datas['transaction'] = $this->payment->with(['v3Booking'])
                                            ->where('payment_references',$tripayReference)
                                            // ->where('status','Unpaid')
                                            ->first();
                                            // return $data;
            if (!$datas['transaction']) {
                return Response::json([
                    'success' => false,
                    'message' => 'No invoice found or already paid: ' . $invoiceId,
                ]);
            }
            switch ($status) {
                case 'PAID':
                    if (env('VERSI') == 3) {
                        $datas['transaction']->update([
                            'payment_date' => Carbon::now(),
                            'status' => 'Success'
                        ]);

                        $datas['transaction']['v3Booking']->update([
                            'paid_amount' => $data->amount_received,
                            'payment_status' => 'paid',
                            'booking_status' => 'confirmed'
                        ]);

                        $datas['transaction']['v3Booking']->paymentTripay()->create([
                            'v3_booking_id' => $datas['transaction']['v3Booking']['id'],
                            'payment_reference' => $tripayReference,
                            'payment_method' => $data->payment_method,
                            'payment_type' => 'full_payment',
                            'amount' => $data->amount_received,
                            'verified_at' => Carbon::now()
                        ]);

                        $datas['transaction']['v3Booking']['schedule']->update([
                            'quota_total' => $datas['transaction']['v3Booking']['schedule']['quota_total'] - $datas['transaction']['v3Booking']['pax_count'],
                            'quota_booked' => $datas['transaction']['v3Booking']['schedule']['quota_booked'] + $datas['transaction']['v3Booking']['pax_count'],
                        ]);

                        $notifWa = [
                            'toNumber'          => $datas['transaction']['v3Booking']['customer_phone'],
                            'kodeBooking'       => $datas['transaction']['v3Booking']['booking_code'],
                            'namaPaket'         => $datas['transaction']['v3Booking']['tourPackage']['title'],
                            'tanggalTrip'       => $datas['transaction']['v3Booking']['departure_date']->isoFormat('dddd, D MMMM Y'),
                            'jumlahPeserta'     => $datas['transaction']['v3Booking']['pax_count'],
                            'notes'             => $datas['transaction']['v3Booking']['special_notes'],
                            'totalTagihan'      => $datas['transaction']['v3Booking']['total_amount'],
                            'jumlahDibayar'     => $datas['transaction']['v3Booking']['paid_amount'],
                            'statusPembayaran'  => 'PAID',
                        ];

                        \Bus::dispatch(
                            (new \App\Jobs\SendWhatsappTripNotification($notifWa))->onQueue('default')
                        );

                        // return $data;

                        // return json_encode(
                        //     [
                        //         'v3_booking_id' => $datas['transaction']['v3Booking']['id'],
                        //         'payment_reference' => $tripayReference,
                        //         'payment_method' => $data->payment_method,
                        //         'payment_type' => 'full_payment',
                        //         'amount' => $data->amount_received,
                        //         'verified_at' => Carbon::now()
                        //     ]
                        // );

                        // $datas['transaction']['v3Booking']->paymentTripay()->create([
                        //     'v3_booking_id' => $datas['transaction']['v3Booking']['id'],
                        //     'payment_reference' => $tripayReference,
                        //     'payment_method' => $data->payment_name,
                        //     'payment_type' => 'full_payment',
                        //     'amount' => $data->amount_received,
                        //     'verified_at' => Carbon::now()
                        // ]);
                    }else{
                        $datas['transaction']->update([
                            'payment_date' => Carbon::now(),
                            'status' => 'Success'
                        ]);
    
                        $datas['transaction']['booking']->update([
                            'status' => 'Confirmed'
                        ]);
                    }
                    // $notifMail = $this->sendMail;
                    // $notifMail->sendMail(
                    //     $transaction->status,$transaction->transaction_code,$transaction->transaction_price,
                    //     json_decode($transaction->transaction_order)->first_name.' '.json_decode($transaction->transaction_order)->last_name,
                    //     json_decode($transaction->transaction_order)->email,json_decode($transaction->transaction_order)->phone,json_decode($transaction->transaction_order)->address,
                    //     $transaction->transaction_qty,$transaction->transaction_reference,$transaction->verifikasi_tiket->kode_tiket
                    // );
                    try {
                        // \Mail::to(json_decode($datas['transaction']->payment_billing)->email)
                        //         ->cc('rioanugrah999@gmail.com')
                        //         ->send(new \App\Mail\Payment($datas['transaction']));

                        // Telegram::sendMessage([
                        //     'chat_id' => env('TELEGRAM_CHAT_ID'),
                        //     'text' => 'Booking Code : '.$datas['transaction']['booking']['booking_code']."\n".
                        //             'Booking Name : '.$datas['transaction']['booking']['booking_name']."\n".
                        //             'Billing Name : '.json_decode($datas['transaction']['payment_billing'])->first_name.' '.json_decode($datas['transaction']['payment_billing'])->last_name."\n".
                        //             'Billing Email : '.json_decode($datas['transaction']['payment_billing'])->email."\n".
                        //             'Billing Phone : '.json_decode($datas['transaction']['payment_billing'])->phone."\n".
                        //             'Total : Rp. '.number_format($datas['transaction']['amount'],2,',','.')."\n".
                        //             'Status : '.$datas['transaction']['status']."\n".
                        //             'Tanggal Pembayaran : '.$datas['transaction']['payment_date']
                        // ]);
                    } catch (\Exception $th) {

                    }
                    break;

                case 'EXPIRED':
                    if (env('VERSI') == 3) {
                        $datas['transaction']->update([
                            'status' => 'Failed'
                        ]);
                        $datas['transaction']['v3Booking']->update([
                            'payment_status' => 'cancelled',
                            'booking_status' => 'cancelled'
                        ]);

                        // $datas['transaction']['v3Booking']['schedule']->update([
                        //     'quota_total' => $datas['transaction']['v3Booking']['schedule']['quota_total'] + $datas['transaction']['v3Booking']['pax_count'],
                        //     'quota_booked' => $datas['transaction']['v3Booking']['schedule']['quota_booked'] - $datas['transaction']['v3Booking']['pax_count'],
                        // ]);
                    }else{
                        $datas['transaction']->update([
                            // 'transaction_reference' => $data->reference,
                            'status' => 'Failed'
                        ]);

                        // $datas['transaction']['v3Booking']['schedule']->update([
                        //     'quota_total' => $datas['transaction']['v3Booking']['schedule']['quota_total'] + $datas['transaction']['v3Booking']['pax_count'],
                        //     'quota_booked' => $datas['transaction']['v3Booking']['schedule']['quota_booked'] - $datas['transaction']['v3Booking']['pax_count'],
                        // ]);
    
                        $datas['transaction']['booking']->update([
                            'status' => 'Cancelled'
                        ]);
                    }

                    break;

                case 'FAILED':
                    if (env('VERSI') == 3) {
                        $datas['transaction']->update([
                            'status' => 'Failed'
                        ]);
                        $datas['transaction']['v3Booking']->update([
                            'payment_status' => 'cancelled',
                            'booking_status' => 'cancelled'
                        ]);
                    }else{
                        $datas['transaction']->update([
                            // 'transaction_reference' => $data->reference,
                            'status' => 'Failed'
                        ]);
    
                        $datas['transaction']['booking']->update([
                            'status' => 'Cancelled'
                        ]);
                    }

                    break;

                default:
                    return Response::json([
                        'success' => false,
                        'message' => 'Unrecognized payment status',
                    ]);
            }

            return Response::json(['success' => true]);
        }
    }

    public function detailTransaction($reference)
    {
        $apiKey = $this->tripay_api_key;

        $payload = ['reference'	=> $reference];

        $curl = curl_init();

        $url_tripay = $this->tripay_url;

        curl_setopt_array($curl, [
            CURLOPT_FRESH_CONNECT  => true,
            CURLOPT_URL            => $url_tripay.'/transaction/detail?'.http_build_query($payload),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER         => false,
            CURLOPT_HTTPHEADER     => ['Authorization: Bearer '.$apiKey],
            CURLOPT_FAILONERROR    => false,
            CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4
        ]);

        $response = curl_exec($curl);
        $error = curl_error($curl);

        curl_close($curl);

        // echo empty($error) ? $response : $error;
        return $response ? json_decode($response) : $error;
    }

    public function handle_open_payment(Request $request)
    {
        // $privateKey = $this->tripay_private_key;
        // $callbackSignature = $request->server('HTTP_X_CALLBACK_SIGNATURE');
        // $merchantCode = $this->tripay_merchant;
        // $channel = 'BCAVA';
        // // $merchantRef = 'INV'.rand(1000000,999999);
        // $merchantRef = 'INV587214';
        // // dd($merchantRef);
        // $signature = hash_hmac('sha256', $merchantCode.$channel.$merchantRef, $privateKey);
        // // dd($signature);
        // if ($signature !== (string) $callbackSignature) {
        //     return Response::json([
        //         'success' => false,
        //         'message' => 'Invalid signature',
        //     ]);
        // }

        // if ('payment_status' !== (string) $request->server('HTTP_X_CALLBACK_EVENT')) {
        //     return Response::json([
        //         'success' => false,
        //         'message' => 'Unrecognized callback event, no action was taken',
        //     ]);
        // }

        // $data = json_decode($json);

        // if (JSON_ERROR_NONE !== json_last_error()) {
        //     return Response::json([
        //         'success' => false,
        //         'message' => 'Invalid data sent by tripay',
        //     ]);
        // }

        // $invoiceId = $data->merchant_ref;
        // $tripayReference = $data->reference;
        // $status = strtoupper((string) $data->status);

        $apiKey       = $this->tripay_api_key;
        $privateKey   = $this->tripay_private_key;
        $merchantCode = $this->tripay_merchant;
        $merchantRef  = 'INV'.Carbon::now()->format('Ymd').rand(1000,9999);
        $method       = 'BCAVA';

        $data = [
            'method'        => $method,
            'merchant_ref'  => $merchantRef,
            'customer_name' => $request->customer_name,
            'signature'     => hash_hmac('sha256', $merchantCode.$method.$merchantRef, $privateKey)
        ];

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_FRESH_CONNECT  => true,
            CURLOPT_URL            => $this->tripay_url."/open-payment/create",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER         => false,
            CURLOPT_HTTPHEADER     => ['Authorization: Bearer '.$apiKey],
            CURLOPT_FAILONERROR    => false,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => http_build_query($data),
            CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4
        ]);

        $response = curl_exec($curl);
        $error = curl_error($curl);

        curl_close($curl);

        // echo empty($error) ? $response : $error;
        return empty($error) ? $response : $error;

    }

    public function handle_open_payment_new()
    {
        $apiKey       = $this->tripay_api_key;
        $privateKey   = $this->tripay_private_key;
        $merchantCode = $this->tripay_merchant;
        $merchantRef  = rand(100000,999999);
        $amount       = 50000;
        $url_tripay   = $this->tripay_url;
        $return_url   = 'https://tripay.co.id/';

        $data = [
            'method'         => 'BCAVA',
            'merchant_ref'   => $merchantRef,
            'amount'         => $amount,
            'customer_name'  => 'Rio Anugrah',
            'customer_email' => 'rioanugrah999@gmail.com',
            'customer_phone' => '082233684670',
            'order_items'    => [
                [
                    'name'        => 'Trip Lagi',
                    'price'       => $amount,
                    'quantity'    => 1,
                    // 'product_url' => 'https://tokokamu.com/product/nama-produk-1',
                    // 'image_url'   => 'https://tokokamu.com/product/nama-produk-1.jpg',
                    ]
                ],
                // 'return_url'   => 'https://domainanda.com/redirect',
                'callback_url'   => env('APP_URL').'/api/callback',
                'return_url'   => $return_url,
                'expired_time' => (time() + (24 * 60 * 60)), // 24 jam
                'signature'    => hash_hmac('sha256', $merchantCode.$merchantRef.$amount, $privateKey)
            ];

            $curl = curl_init();

            curl_setopt_array($curl, [
                CURLOPT_FRESH_CONNECT  => true,
                CURLOPT_URL            => $url_tripay.'/transaction/create',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HEADER         => false,
                CURLOPT_HTTPHEADER     => ['Authorization: Bearer '.$apiKey],
                CURLOPT_FAILONERROR    => false,
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => http_build_query($data),
                CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4
            ]);

            $response = curl_exec($curl);
            $error = curl_error($curl);

            curl_close($curl);
            // dd(json_decode($response)->data);
            // echo empty($error) ? $response : $error;
            return $response ? $response : $error;
    }

}
