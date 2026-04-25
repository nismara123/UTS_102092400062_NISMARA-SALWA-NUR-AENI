@extends('admin.layouts.app')

@section('content')

<div class="container">

<h2 class="mb-4">Invoice Pembayaran</h2>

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
    <td>Rp {{ number_format($pembayaran->jumlah_bayar,0,',','.') }}</td>
</tr>

<tr>
    <th>Metode Pembayaran</th>
    <td>{{ $pembayaran->metode_pembayaran }}</td>
</tr>

<tr>
    <th>Status</th>
    <td>
        <span class="badge bg-success">
            LUNAS
        </span>
    </td>
</tr>

<tr>
    <th>Tanggal Bayar</th>
    <td>{{ $pembayaran->tanggal_bayar }}</td>
</tr>

</table>

<a href="/pengadaan" class="btn btn-primary">
    Kembali
</a>

<a href="/invoice/pdf/{{ $pembayaran->id }}"
class="btn btn-success">
Download PDF
</a>

</div>

@endsection
