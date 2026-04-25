<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Controller;

class HariLiburController extends Controller
{
    // 1. Semua hari libur
    public function index()
    {
        $tahun = date('Y');
        $response = Http::get("https://date.nager.at/api/v3/PublicHolidays/$tahun/ID");

        return response()->json([
            'success' => true,
            'tahun' => $tahun,
            'data' => $response->json()
        ]);
    }

    // 2. Berdasarkan tahun
    public function byTahun($tahun)
    {
        $response = Http::get("https://date.nager.at/api/v3/PublicHolidays/$tahun/ID");

        return response()->json([
            'success' => true,
            'tahun' => $tahun,
            'data' => $response->json()
        ]);
    }

    // 3. Cek tanggal
    public function cek($tanggal)
    {
        $tahun = date('Y', strtotime($tanggal));
        $response = Http::get("https://date.nager.at/api/v3/PublicHolidays/$tahun/ID");

        $data = $response->json();
        $hasil = null;

        foreach ($data as $libur) {
            if ($libur['date'] === $tanggal) {
                $hasil = $libur;
                break;
            }
        }

        return response()->json([
            'tanggal' => $tanggal,
            'is_libur' => $hasil !== null,
            'data' => $hasil
        ]);
    }
}
