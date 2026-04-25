<?php

namespace App\Http\Controllers;

use App\Models\Pengadaan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Barryvdh\DomPDF\Facade\Pdf;

class PembayaranController extends Controller
{


    private function midtransConfig()
    {
        Config::$serverKey    = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = false;
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    public function bayar($id)
    {
        $pengadaan = Pengadaan::findOrFail($id);


        $cek = Pembayaran::where('pengadaan_stok_id', $id)
                    ->latest()
                    ->first();


        if ($cek && $cek->status_pembayaran == 'lunas') {
            return redirect('/invoice/' . $cek->id);
        }


        if ($cek && $cek->status_pembayaran == 'pending') {

            $pembayaran = $cek;
            $snapToken  = $cek->snap_token;

        } else {


            $this->midtransConfig();

            $kode = 'PAY-' . time();

            $params = [
                'transaction_details' => [
                    'order_id'     => $kode,
                    'gross_amount' => $pengadaan->total_harga,
                ],
                'customer_details' => [
                    'first_name' => 'Admin'
                ]
            ];

            $snapToken = Snap::getSnapToken($params);

            $pembayaran = Pembayaran::create([
                'pengadaan_stok_id'   => $pengadaan->id,
                'kode_pembayaran'     => $kode,
                'jumlah_bayar'        => $pengadaan->total_harga,
                'status_pembayaran'   => 'pending',
                'metode_pembayaran'   => 'midtrans',
                'snap_token'          => $snapToken,
            ]);
        }

        return view(
            'admin.pengadaan.bayar',
            compact('pengadaan', 'pembayaran', 'snapToken')
        );
    }

    public function success($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);

        $pembayaran->update([
            'status_pembayaran' => 'lunas',
            'tanggal_bayar'     => now(),
            'metode_pembayaran' => 'midtrans'
        ]);

        return redirect('/invoice/' . $id);
    }


    public function callback(Request $request)
{
    $orderId = $request->order_id;

    $pembayaran = Pembayaran::where(
        'kode_pembayaran',
        $orderId
    )->latest()->first();

    if (!$pembayaran) {
        return response()->json([
            'message' => 'Data tidak ditemukan'
        ]);
    }

    $status = $request->transaction_status;

    if ($status == 'settlement' || $status == 'capture') {

        $pembayaran->update([
            'status_pembayaran' => 'lunas',
            'tanggal_bayar' => now(),
            'metode_pembayaran' => $request->payment_type,
            'transaction_id' => $request->transaction_id
        ]);

    } elseif ($status == 'pending') {

        $pembayaran->update([
            'status_pembayaran' => 'pending'
        ]);

    } else {

        $pembayaran->update([
            'status_pembayaran' => 'gagal'
        ]);
    }

    return response()->json([
        'success' => true
    ]);
}


    public function invoice($id)
    {
        $pembayaran = Pembayaran::with('pengadaan')
                        ->findOrFail($id);

        $pengadaan = $pembayaran->pengadaan;

        return view(
            'admin.pengadaan.invoice',
            compact('pembayaran', 'pengadaan')
        );
    }




    public function downloadPdf($id)
    {
        $pembayaran = Pembayaran::with('pengadaan')
                        ->findOrFail($id);

        $pengadaan = $pembayaran->pengadaan;

        $pdf = Pdf::loadView(
            'admin.pengadaan.invoice_pdf',
            compact('pembayaran', 'pengadaan')
        );

        return $pdf->download(
            'Invoice-' . $pembayaran->kode_pembayaran . '.pdf'
        );
    }
}
