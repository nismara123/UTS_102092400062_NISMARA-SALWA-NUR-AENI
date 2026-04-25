@extends('admin.layouts.app')

@section('content')

<div class="container-fluid px-4 py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">Pengadaan Stok</h2>
            <p class="text-muted mb-0">
                Monitoring pengadaan & pembayaran
            </p>
        </div>

        <a href="{{ route('pengadaan.create') }}"
           class="btn btn-danger rounded-pill px-4">
            <i class="fas fa-plus me-2"></i>
            Tambah Pengadaan
        </a>

    </div>



    <!-- TABLE -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Tanggal</th>
                            <th>Supplier</th>
                            <th>Total</th>
                            <th>Status Pembayaran</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>


                    <tbody>

                    @forelse($pengadaanStok as $item)

                    <tr>

                        <!-- ID -->
                        <td class="fw-semibold">
                            {{ $item->id_pengadaan }}
                        </td>


                        <!-- TANGGAL -->
                        <td>
                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                        </td>


                        <!-- SUPPLIER -->
                        <td>
                            {{ $item->supplier->nama_supplier ?? '-' }}
                        </td>


                        <!-- TOTAL -->
                        <td class="fw-semibold">
                            Rp {{ number_format($item->total_harga,0,',','.') }}
                        </td>



                        <!-- STATUS PEMBAYARAN -->
                        <td>

                            @if($item->pembayaran)

                                @if($item->pembayaran->status_pembayaran == 'lunas')

                                    <span class="badge bg-success px-3 py-2">
                                        Lunas
                                    </span>

                                @elseif($item->pembayaran->status_pembayaran == 'pending')

                                    <span class="badge bg-warning text-dark px-3 py-2">
                                        Pending
                                    </span>

                                @elseif($item->pembayaran->status_pembayaran == 'expire')

                                    <span class="badge bg-secondary px-3 py-2">
                                        Expired
                                    </span>

                                @else

                                    <span class="badge bg-danger px-3 py-2">
                                        Gagal
                                    </span>

                                @endif

                            @else

                                <span class="badge bg-light text-dark px-3 py-2">
                                    Belum Bayar
                                </span>

                            @endif

                        </td>



                        <!-- AKSI -->
                        <td class="text-center">

                            <a href="{{ route('pengadaan.show',$item->id) }}"
                               class="btn btn-sm btn-primary rounded-circle"
                               style="width:36px;height:36px;">
                                <i class="fas fa-eye"></i>
                            </a>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="6"
                            class="text-center py-5 text-muted">
                            Tidak ada data pengadaan
                        </td>
                    </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>



            <!-- PAGINATION -->
            <div class="d-flex justify-content-between align-items-center mt-4">

                <small class="text-muted">
                    Menampilkan
                    {{ $pengadaanStok->firstItem() ?? 0 }}
                    -
                    {{ $pengadaanStok->lastItem() ?? 0 }}
                    dari
                    {{ $pengadaanStok->total() }} data
                </small>

                {{ $pengadaanStok->links('pagination::bootstrap-5') }}

            </div>

        </div>
    </div>

</div>

@endsection
