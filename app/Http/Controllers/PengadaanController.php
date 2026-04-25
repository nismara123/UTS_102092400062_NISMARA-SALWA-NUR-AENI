<?php

namespace App\Http\Controllers;

use App\Services\HariLiburService;
use App\Models\Pengadaan;
use App\Models\DetailPengadaan;
use App\Models\Barang;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PengadaanController extends Controller
{
    protected $hariLiburService;

    public function __construct(HariLiburService $hariLiburService)
    {
        $this->hariLiburService = $hariLiburService;
    }

    public function index(Request $request)
    {
        $query = Pengadaan::with([
        'supplier',
        'pembayaran'

        ]);

        if ($request->search) {
            $search = $request->search;

            $query->where('id_pengadaan', 'like', "%$search%")
                  ->orWhereHas('supplier', function ($q) use ($search) {
                      $q->where('nama_supplier', 'like', "%$search%");
                  });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $pengadaanStok = $query->latest()->paginate(10);

        return view('admin.pengadaan.index', compact('pengadaanStok'));
    }

    public function create()
    {
        $idPengadaan = Pengadaan::generateIdPengadaan();
        $suppliers = Supplier::all();
        $barangs = Barang::all();

        $hariLibur = $this->hariLiburService->getHariLibur(date('Y'));
        $tanggalSaran = $this->hariLiburService->getTanggalPengadaanBerikutnya();

        return view('admin.pengadaan.create', compact(
            'idPengadaan',
            'suppliers',
            'barangs',
            'hariLibur',
            'tanggalSaran'
        ));
    }

public function store(Request $request)
{
    $cek = $this->hariLiburService->isHariLibur($request->tanggal);

    if ($cek['libur']) {
        return back()
            ->withInput()
            ->withErrors([
                'tanggal' => "Tanggal ini hari libur ({$cek['nama']})"
            ]);
    }

    $request->validate([
        'supplier_id' => 'required|exists:suppliers,id',
        'tanggal' => 'required|date',
        'barang_id' => 'required|array|min:1',
        'barang_id.*' => 'required|exists:barangs,id',
        'jumlah_pesan' => 'required|array',
        'jumlah_pesan.*' => 'required|integer|min:1',
        'harga_satuan' => 'required|array',
        'harga_satuan.*' => 'required|numeric|min:0',
    ]);

    DB::beginTransaction();

    try {

        // ===============================
        // SIMPAN HEADER PENGADAAN
        // ===============================
        $pengadaan = Pengadaan::create([
            'id_pengadaan' => Pengadaan::generateIdPengadaan(),
            'tanggal'      => $request->tanggal,
            'suppliers_id' => $request->supplier_id,
            'total_harga'  => 0,
            'status'       => 'Menunggu',
        ]);

        $totalHarga = 0;

        // ===============================
        // SIMPAN DETAIL BARANG
        // ===============================
        foreach ($request->barang_id as $i => $barangId) {

            $jumlah = $request->jumlah_pesan[$i];
            $harga  = $request->harga_satuan[$i];

            $subtotal = $jumlah * $harga;

            $totalHarga += $subtotal;

            DetailPengadaan::create([
                'pengadaan_stok_id' => $pengadaan->id,
                'barangs_id'        => $barangId,
                'jumlah_pesan'      => $jumlah,
                'harga_satuan'      => $harga,
                'subtotal'          => $subtotal,
            ]);
        }

        // ===============================
        // UPDATE TOTAL HARGA
        // ===============================
        $pengadaan->update([
            'total_harga' => $totalHarga
        ]);

        DB::commit();

        // redirect ke pembayaran
        return redirect('/bayar/' . $pengadaan->id);

    } catch (\Exception $e) {

        DB::rollBack();

        return back()
            ->withInput()
            ->with('error', 'Gagal menyimpan pengadaan : ' . $e->getMessage());
    }
}

    public function show($id)
    {
        $pengadaan = Pengadaan::with(['details.barang', 'supplier','pembayaran'])->findOrFail($id);

        return view('admin.pengadaan.show', compact('pengadaan'));
    }

    public function edit($id)
    {
        $pengadaan = Pengadaan::with(['details.barang'])->findOrFail($id);

        $suppliers = Supplier::all();
        $barangs = Barang::all();

        return view('admin.pengadaan.edit', compact(
            'pengadaan',
            'suppliers',
            'barangs'
        ));
    }

    public function update(Request $request, $id)
    {
        $pengadaan = Pengadaan::findOrFail($id);

        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'tanggal' => 'required|date',
        ]);

        $pengadaan->update([
            'tanggal' => $request->tanggal,
            'suppliers_id' => $request->supplier_id,
        ]);

        return redirect()->route('pengadaan.index')
            ->with('success', 'Pengadaan berhasil diperbarui');
    }

    public function destroy($id)
    {
        $pengadaan = Pengadaan::findOrFail($id);

        $pengadaan->delete();

        return redirect()->route('pengadaan.index')
            ->with('success', 'Pengadaan berhasil dihapus');
    }

    public function updateStatus(Request $request, $id)
    {
        $pengadaan = Pengadaan::findOrFail($id);

        $pengadaan->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status berhasil diubah');
    }

    public function getHargaBarang($id)
    {
        $barang = Barang::find($id);

        if (!$barang) {
            return response()->json([
                'success' => false
            ]);
        }

        return response()->json([
            'success' => true,
            'harga_beli' => $barang->harga_beli,
            'satuan' => $barang->satuan
        ]);
    }
}
