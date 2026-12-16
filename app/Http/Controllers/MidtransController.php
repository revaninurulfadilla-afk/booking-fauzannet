<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\MidtransService;
use Illuminate\Http\Request;

/** Webhook dari Midtrans (aktif jika aplikasi sudah online / memakai ngrok). */
class MidtransController extends Controller
{
    public function notifikasi(Request $request)
    {
        $d = $request->all();
        $serverKey = (string) config('midtrans.server_key');

        $tandaTangan = hash('sha512', ($d['order_id'] ?? '') . ($d['status_code'] ?? '') . ($d['gross_amount'] ?? '') . $serverKey);
        if (!hash_equals($tandaTangan, (string) ($d['signature_key'] ?? ''))) {
            return response()->json(['message' => 'Tanda tangan tidak valid'], 403);
        }

        $booking = Booking::where('kode_booking', $d['order_id'])->first();
        if ($booking) {
            MidtransService::terapkan($booking, $d);
        }
        return response()->json(['message' => 'OK']);
    }
}