@extends('admin.layouts.app')

@section('content')

<div class="container-fluid px-4 py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Detail Pengadaan</h3>
            <small class="text-muted">Informasi pengadaan & pembayaran</small>
        </div>

        <a href="{{ route('pengadaan.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <!-- Info -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <div class="row g-4">

                <div class="col-md-3">
                    <small class="text-muted">ID Pengadaan</small>
                    <div class="fw-bold">{{ $pengadaan->id_pengadaan }}</div>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">Tanggal</small>
                    <div class="fw-bold">
                        {{ \Carbon\Carbon::parse($pengadaan->tanggal)->format('d M Y') }}
                    </div>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">Supplier</small>
                    <div class="fw-bold">
                        {{ $pengadaan->supplier->nama_supplier ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">Status Supplier</small>
                    <div>

                        @if($pengadaan->status == 'Disetujui')
                            <span class="badge bg-success">Setuju</span>

                        @elseif($pengadaan->status == 'Menunggu')
                            <span class="badge bg-warning text-dark">Menunggu</span>

                        @else
                            <span class="badge bg-danger">Menolak</span>
                        @endif

                    </div>
                </div>

            </div>

        </div>
    </div>


    <!-- Pembayaran -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <h5 class="mb-3">Status Pembayaran</h5>

            @php
                $bayar = $pengadaan->pembayaran;
            @endphp

            @if($bayar)

                <div class="row g-4">

                    <div class="col-md-3">
                        <small class="text-muted">Kode Bayar</small>
                        <div class="fw-bold">
                            {{ $bayar->kode_pembayaran }}
                        </div>
                    </div>

                    <div class="col-md-3">
                        <small class="text-muted">Metode</small>
                        <div class="fw-bold">
                            {{ $bayar->metode_pembayaran ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-3">
                        <small class="text-muted">Tanggal Bayar</small>
                        <div class="fw-bold">
                            {{ $bayar->tanggal_bayar ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-3">
                        <small class="text-muted">Status</small>
                        <div>

                            @if($bayar->status_pembayaran == 'lunas')
                                <span class="badge bg-success">Lunas</span>

                            @elseif($bayar->status_pembayaran == 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>

                            @else
                                <span class="badge bg-danger">Gagal</span>
                            @endif

                        </div>
                    </div>

                </div>

                <div class="mt-4">

                    @if($bayar->status_pembayaran == 'lunas')

                    <a href="/invoice/{{ $bayar->id }}"
                       class="btn btn-primary">
                        <i class="fas fa-file-invoice me-1"></i>
                        Lihat Invoice
                    </a>

                    @else

                    <a href="/bayar/{{ $pengadaan->id }}"
                       class="btn btn-success">
                        <i class="fas fa-credit-card me-1"></i>
                        Bayar Sekarang
                    </a>

                    @endif

                </div>

            @else

                <div class="alert alert-secondary mb-0">
                    Belum ada data pembayaran.
                </div>

                @if($pengadaan->status == 'Disetujui')
                <a href="/bayar/{{ $pengadaan->id }}"
                   class="btn btn-success mt-3">
                    <i class="fas fa-credit-card me-1"></i>
                    Bayar Sekarang
                </a>
                @endif

            @endif

        </div>

    </div>


    <!-- Barang -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <h5 class="mb-3">Daftar Barang</h5>

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Barang</th>
                            <th>Jumlah</th>
                            <th>Harga</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                    @foreach($pengadaan->details as $no => $detail)

                    <tr>
                        <td>{{ $no+1 }}</td>
                        <td>{{ $detail->barang->nama_barang }}</td>
                        <td>{{ $detail->jumlah_pesan }}</td>
                        <td>Rp {{ number_format($detail->harga_satuan,0,',','.') }}</td>
                        <td>Rp {{ number_format($detail->subtotal,0,',','.') }}</td>
                    </tr>

                    @endforeach

                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">Total</th>
                            <th class="text-primary">
                                Rp {{ number_format($pengadaan->total_harga,0,',','.') }}
                            </th>
                        </tr>
                    </tfoot>

                </table>

            </div>

        </div>

    </div>



    <!-- Approval Supplier -->
    @if($pengadaan->status == 'Menunggu')

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h5 class="mb-3">Konfirmasi Supplier</h5>

            <p class="text-muted">
                Supplier belum memiliki akun login,
                sehingga admin menginput hasil komunikasi supplier.
            </p>

            <div class="d-flex gap-2">

                <form method="POST"
                      action="{{ route('pengadaan.updateStatus',$pengadaan->id) }}">
                    @csrf
                    <input type="hidden" name="status" value="Ditolak">

                    <button class="btn btn-danger">
                        Supplier Menolak
                    </button>
                </form>


                <form method="POST"
                      action="{{ route('pengadaan.updateStatus',$pengadaan->id) }}">
                    @csrf
                    <input type="hidden" name="status" value="Disetujui">

                    <button class="btn btn-success">
                        Supplier Menyetujui
                    </button>
                </form>

            </div>

        </div>
    </div>

    @endif

</div>

@endsection
