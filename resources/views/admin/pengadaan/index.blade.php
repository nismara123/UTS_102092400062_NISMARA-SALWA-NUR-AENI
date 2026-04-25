
@extends('admin.layouts.app')

@section('content')

<div class="container-fluid px-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Pengadaan Stok</h3>
            <small class="text-muted">
                Monitoring pengadaan & pembayaran
            </small>
        </div>

        <a href="{{ route('pengadaan.create') }}"
           class="btn btn-danger">
            <i class="fas fa-plus me-1"></i>
            Tambah Pengadaan
        </a>
    </div>


    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Tanggal</th>
                            <th>Supplier</th>
                            <th>Total</th>
                            <th>Status Supplier</th>
                            <th>Status Pembayaran</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($pengadaanStok as $item)

                    <tr>

                        <td>{{ $item->id_pengadaan }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                        </td>

                        <td>
                            {{ $item->supplier->nama_supplier ?? '-' }}
                        </td>

                        <td>
                            Rp {{ number_format($item->total_harga,0,',','.') }}
                        </td>

                        <!-- STATUS SUPPLIER -->
                        <td>

                            @if($item->status == 'Disetujui')
                                <span class="badge bg-success">
                                    Setuju
                                </span>

                            @elseif($item->status == 'Menunggu')
                                <span class="badge bg-warning text-dark">
                                    Menunggu
                                </span>

                            @else
                                <span class="badge bg-danger">
                                    Ditolak
                                </span>
                            @endif

                        </td>



                        <!-- STATUS PEMBAYARAN -->
                        <td>

                        @if($item->pembayaran)

                            @if($item->pembayaran->status_pembayaran == 'lunas')

                                <span class="badge bg-success">
                                    Lunas
                                </span>

                            @elseif($item->pembayaran->status_pembayaran == 'pending')

                                <span class="badge bg-warning text-dark">
                                    Pending
                                </span>

                            @elseif($item->pembayaran->status_pembayaran == 'expire')

                                <span class="badge bg-secondary">
                                    Expired
                                </span>

                            @else

                                <span class="badge bg-danger">
                                    Gagal
                                </span>

                            @endif

                        @else

                            <span class="badge bg-light text-dark">
                                Belum Bayar
                            </span>

                        @endif

                        </td>



                        <!-- AKSI -->
                        <td class="text-center">

                            <a href="{{ route('pengadaan.show',$item->id) }}"
                               class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i>
                            </a>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="7"
                            class="text-center py-4 text-muted">
                            Tidak ada data
                        </td>
                    </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

@endsection
