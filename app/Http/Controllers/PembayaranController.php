<?php

namespace App\Http\Controllers;

use App\Models\Pengadaan;
use Illuminate\Http\Request;
use App\Models\Pembayaran;
use Midtrans\Config;
use Midtrans\Snap;
use Barryvdh\DomPDF\Facade\Pdf;

class PembayaranController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN BAYAR
    |--------------------------------------------------------------------------
    */
    public function bayar($id)
    {
        $pengadaan = Pengadaan::findOrFail($id);

        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $kode = 'PAY-' . time();

        $params = [
            'transaction_details' => [
                'order_id' => $kode,
                'gross_amount' => $pengadaan->total_harga,
            ],
            'customer_details' => [
                'first_name' => 'Admin'
            ]
        ];

        $snapToken = Snap::getSnapToken($params);

        $pembayaran = Pembayaran::create([
            'pengadaan_stok_id' => $pengadaan->id,
            'kode_pembayaran'   => $kode,
            'jumlah_bayar'      => $pengadaan->total_harga,
            'status_pembayaran' => 'pending',
            'metode_pembayaran' => 'midtrans',
            'snap_token'        => $snapToken
        ]);

        return view(
            'admin.pengadaan.bayar',
            compact('snapToken', 'pengadaan', 'pembayaran')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | JIKA PEMBAYARAN SUCCESS DARI FRONTEND
    |--------------------------------------------------------------------------
    */
    public function success($id)
    {
    $pembayaran = Pembayaran::findOrFail($id);

    $pembayaran->update([
        'status_pembayaran' => 'lunas',
        'tanggal_bayar' => now(),
        'metode_pembayaran' => 'midtrans'
    ]);

    return redirect('/invoice/' . $id);
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN INVOICE
    |--------------------------------------------------------------------------
    */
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

    /*
    |--------------------------------------------------------------------------
    | CALLBACK MIDTRANS
    |--------------------------------------------------------------------------
    */
    public function callback(Request $request)
    {
        $orderId = $request->order_id;

        $pembayaran = Pembayaran::where(
            'kode_pembayaran',
            $orderId
        )->first();

        if ($pembayaran) {

            if (
                $request->transaction_status == 'settlement' ||
                $request->transaction_status == 'capture'
            ) {

                $pembayaran->update([
                    'status_pembayaran' => 'lunas',
                    'tanggal_bayar'     => now(),
                    'metode_pembayaran' => $request->payment_type,
                    'transaction_id'    => $request->transaction_id
                ]);

            } elseif ($request->transaction_status == 'pending') {

                $pembayaran->update([
                    'status_pembayaran' => 'pending'
                ]);

            } else {

                $pembayaran->update([
                    'status_pembayaran' => 'gagal'
                ]);
            }
        }

        return response()->json([
            'success' => true
        ]);
    }

    public function downloadPdf($id)
    {
    $pembayaran = Pembayaran::with('pengadaan')
                    ->findOrFail($id);

    $pengadaan = $pembayaran->pengadaan;

    $pdf = Pdf::loadView(
        'admin.pengadaan.invoice_pdf',
        compact('pembayaran','pengadaan')
    );

    return $pdf->download(
        'Invoice-'.$pembayaran->kode_pembayaran.'.pdf'
    );
    }
}
