<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class HariLiburService
{
    protected $baseUrl = 'https://date.nager.at/api/v3';
    protected $countryCode = 'ID';

    // Ambil semua hari libur Indonesia
    public function getHariLibur($tahun = null)
    {
        $tahun = $tahun ?? date('Y');
        $cacheKey = "hari_libur_{$tahun}";

        return Cache::remember($cacheKey, now()->addHours(24), function () use ($tahun) {
            $response = Http::get("{$this->baseUrl}/PublicHolidays/{$tahun}/{$this->countryCode}");

            if ($response->successful()) {
                return $response->json();
            }

            return [];
        });
    }

    // Cek apakah tanggal tertentu hari libur
    public function isHariLibur($tanggal)
    {
        $tahun = date('Y', strtotime($tanggal));
        $hariLibur = $this->getHariLibur($tahun);

        foreach ($hariLibur as $libur) {
            if ($libur['date'] === $tanggal) {
                return ['libur' => true, 'nama' => $libur['localName']];
            }
        }

        return ['libur' => false, 'nama' => null];
    }

    // Ambil tanggal pengadaan berikutnya (skip hari libur & weekend)
    public function getTanggalPengadaanBerikutnya($tanggal = null)
    {
        $tanggal = $tanggal ? new \DateTime($tanggal) : new \DateTime();
        $hariLibur = $this->getHariLibur($tanggal->format('Y'));
        $tanggalLibur = array_column($hariLibur, 'date');

        while (true) {
            $tanggal->modify('+1 day');
            $tgl = $tanggal->format('Y-m-d');
            $hariIni = (int) $tanggal->format('N');

            if ($hariIni < 6 && !in_array($tgl, $tanggalLibur)) {
                return $tgl;
            }
        }
    }
}
