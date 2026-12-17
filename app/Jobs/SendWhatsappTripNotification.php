<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

use Illuminate\Support\Facades\Http;

class SendWhatsappTripNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    protected $data;

    // public $tries = 3;
    // public $timeout = 60;

    public function __construct(
        $data
        // $toNumber,
        // $kodeBooking,
        // $namaPaket,
        // $tanggalTrip,
        // $jumlahPeserta,
        // $totalTagihan,
        // $jumlahDibayar,
        // $statusPembayaran,
    )
    {
        $this->data = $data;
        // $this->toNumber = $toNumber;
        // $this->kodeBooking = $kodeBooking;
        // $this->namaPaket = $namaPaket;
        // $this->tanggalTrip = $tanggalTrip;
        // $this->jumlahPeserta = $jumlahPeserta;
        // $this->totalTagihan = $totalTagihan;
        // $this->jumlahDibayar = $jumlahDibayar;
        // $this->statusPembayaran = $statusPembayaran;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $message = "📋 *DETAIL PEMESANAN*\n";
        $message .= "━━━━━━━━━━━━━━━━\n";
        $message .= "🎫 Kode Booking: {$this->data['kodeBooking']}\n";
        $message .= "🏝️ Paket Trip: {$this->data['namaPaket']}\n";
        $message .= "📅 Tanggal Keberangkatan: {$this->data['tanggalTrip']}\n";
        $message .= "👥 Jumlah Peserta: {$this->data['jumlahPeserta']} Orang\n\n";
        $message .= "📒 Permintaan Khusus / Titik Kumpul: {$this->data['notes']}\n\n";

        $message .= "💰 *DETAIL PEMBAYARAN*\n";
        $message .= "━━━━━━━━━━━━━━━━\n";
        $message .= "Total Tagihan: Rp" . number_format($this->data['totalTagihan'], 0, ',', '.') . "\n";
        $message .= "Jumlah Dibayar: Rp" . number_format($this->data['jumlahDibayar'], 0, ',', '.') . "\n";
        $message .= "Status: *{$this->data['statusPembayaran']}*\n\n";

        $message .= "✅ Pembayaran Anda telah berhasil kami terima.\n\n";
        $message .= "Terima kasih telah memilih layanan trip kami. Sampai bertemu di perjalanan! 🌄\n\n";
        $message .= "Salam hangat,\n";
        $message .= "*Pesona Plesiran Indonesia*";

        $response = Http::withHeaders([
            'Authorization' => 'Bearer '.env('WHATSAPP_API_KEY'),
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->post(env('WHATSAPP_API_URL').'/messages', [
            'to' => $this->data['toNumber'],
            'text' => $message,
        ]);

        // if ($response->successful()) {
        //     echo $response->json();
        // }

        // echo response()->json([
        //     'status' => false,
        //     'message' => $response->body(),
        // ], $response->status());

        // print('success running job in queue');
    }
}
