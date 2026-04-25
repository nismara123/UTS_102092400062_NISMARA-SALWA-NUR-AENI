<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
body{
font-family: DejaVu Sans;
font-size:14px;
}
table{
width:100%;
border-collapse:collapse;
}
td,th{
border:1px solid #000;
padding:8px;
}
h2{
text-align:center;
}
</style>
</head>
<body>

<h2>INVOICE PEMBAYARAN</h2>

<table>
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
<th>Metode</th>
<td>{{ $pembayaran->metode_pembayaran }}</td>
</tr>

<tr>
<th>Tanggal Bayar</th>
<td>{{ $pembayaran->tanggal_bayar }}</td>
</tr>

<tr>
<th>Status</th>
<td>LUNAS</td>
</tr>

</table>

</body>
</html>
