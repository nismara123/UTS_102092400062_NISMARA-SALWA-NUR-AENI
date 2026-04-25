@extends('admin.layouts.app')

@section('content')

<div class="container">

<h2 class="mb-4">Pembayaran Pengadaan</h2>

<table class="table table-bordered">

<tr>
    <th>Kode Pengadaan</th>
    <td>{{ $pengadaan->id_pengadaan }}</td>
</tr>

<tr>
    <th>Kode Pembayaran</th>
    <td>{{ $pembayaran->kode_pembayaran }}</td>
</tr>

<tr>
    <th>Total Bayar</th>
    <td>
        Rp {{ number_format($pengadaan->total_harga,0,',','.') }}
    </td>
</tr>

<tr>
    <th>Status Pembayaran</th>
    <td>
        @if($pembayaran->status_pembayaran == 'pending')
            <span class="badge bg-warning">Pending</span>
        @elseif($pembayaran->status_pembayaran == 'lunas')
            <span class="badge bg-success">Lunas</span>
        @else
            <span class="badge bg-danger">Gagal</span>
        @endif
    </td>
</tr>

</table>

<button id="pay-button" class="btn btn-success">
    Bayar Sekarang
</button>

</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js"
data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}">
</script>

<script>
document.getElementById('pay-button').onclick = function () {

    snap.pay('{{ $snapToken }}', {

        onSuccess: function(result) {
            window.location.href =
            '/invoice/{{ $pembayaran->id }}';
        },

        onPending: function(result) {
            alert('Menunggu pembayaran');
        },

        onError: function(result) {
            alert('Pembayaran gagal');
        }

    });

}
</script>

@endsection
