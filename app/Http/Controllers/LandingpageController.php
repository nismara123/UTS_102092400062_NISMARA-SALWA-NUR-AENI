<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingpageController extends Controller
{
    public function index()
    {
        $features = [
            [
                'title' => 'Laporan Pengadaan',
                'description' => 'Sistem dapat menghasilkan laporan pengadaan stok secara otomatis dan akurat. Laporan dapat disesuaikan dengan kebutuhan klinik.',
                'icon' => 'laporan.png'
            ],
            [
                'title' => 'Informasi Stok Barang',
                'description' => 'Menampilkan informasi lengkap tentang stok barang yang tersedia di klinik, termasuk jumlah, tanggal kedaluwarsa, dan status barang.',
                'icon' => 'info-stok.png'
            ],
            [
                'title' => 'Kategori Barang',
                'description' => 'Mengelompokkan barang berdasarkan kategori untuk memudahkan pencarian dan pengelolaan stok barang di klinik.',
                'icon' => 'kategori.png'
            ],
            [
                'title' => 'Informasi Suplier',
                'description' => 'Menyimpan dan mengelola informasi lengkap tentang supplier barang, termasuk kontak, alamat, dan riwayat pengadaan.',
                'icon' => 'supplier.png'
            ],
            [
                'title' => 'Permintaan Pengadaan Stok',
                'description' => 'Memfasilitasi proses permintaan pengadaan stok dari berbagai unit di klinik dengan sistem approval yang terstruktur.',
                'icon' => 'permintaan.png'
            ]
        ];

        $aboutContent = 'Sistem Pengadaan Stok pada klinik merupakan solusi digital yang dirancang untuk memastikan ketersediaan obat, alat medis, dan kebutuhan operasional klinik. Sistem ini membantu petugas klinik dalam mengelola stok barang, menjamin lebih akurat dan efisien karena setiap barang yang masuk dan keluar tercatat secara otomatis. Admin dapat mengelola kategori barang, memantau jumlah persediaan, serta melakukan pemesanan ulang sebelum stok benar-benar habis. Sementara itu, staf klinik dapat dengan mudah melaporkan kebutuhan barang melalui sistem permintaan yang terintegrasi. Dengan sistem pengadaan stok, klinik dapat menjalankan operasional dengan lebih lancar, mengurangi risiko kekurangan barang penting, dan meningkatkan kualitas pelayanan kepada pasien maupun hewan yang datang.';

        return view('landingpage', compact('features', 'aboutContent'));
    }
}
