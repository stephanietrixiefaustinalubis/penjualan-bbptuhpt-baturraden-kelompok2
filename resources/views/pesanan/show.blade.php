@extends('layouts.app')
@section('judul', 'Detail Pesanan')
@section('isi')
<h1>Detail Pesanan</h1>
<table>
    <tr><th>id_pesanan</th><td>{{ $item->id_pesanan }}</td></tr>
    <tr><th>no_pesanan</th><td>{{ $item->no_pesanan }}</td></tr>
    <tr><th>id_pengguna</th><td>{{ $item->id_pengguna }}</td></tr>
    <tr><th>id_ekspedisi</th><td>{{ $item->id_ekspedisi }}</td></tr>
    <tr><th>nama_penerima</th><td>{{ $item->nama_penerima }}</td></tr>
    <tr><th>no_hp</th><td>{{ $item->no_hp }}</td></tr>
    <tr><th>alamat_kirim</th><td>{{ $item->alamat_kirim }}</td></tr>
    <tr><th>catatan</th><td>{{ $item->catatan }}</td></tr>
    <tr><th>metode_pengiriman</th><td>{{ $item->metode_pengiriman }}</td></tr>
    <tr><th>ongkos_kirim</th><td>{{ $item->ongkos_kirim }}</td></tr>
    <tr><th>total</th><td>{{ $item->total }}</td></tr>
    <tr><th>status</th><td>{{ $item->status }}</td></tr>
    <tr><th>alasan_penolakan</th><td>{{ $item->alasan_penolakan }}</td></tr>
    <tr><th>no_antrean</th><td>{{ $item->no_antrean }}</td></tr>
    <tr><th>no_resi</th><td>{{ $item->no_resi }}</td></tr>
    <tr><th>estimasi_tanggal</th><td>{{ $item->estimasi_tanggal }}</td></tr>
    <tr><th>jenis_estimasi</th><td>{{ $item->jenis_estimasi }}</td></tr>
    <tr><th>tanggal_pesan</th><td>{{ $item->tanggal_pesan }}</td></tr>
    <tr><th>batas_bayar</th><td>{{ $item->batas_bayar }}</td></tr>
</table>
<p><a href="{{ route('pesanan.index') }}">Kembali</a></p>
@endsection
