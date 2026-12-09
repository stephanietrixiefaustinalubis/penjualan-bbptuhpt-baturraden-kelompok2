@extends('layouts.app')
@section('judul', 'Detail Produk')
@section('isi')
<h1>Detail Produk</h1>
<table>
    <tr><th>id_produk</th><td>{{ $item->id_produk }}</td></tr>
    <tr><th>id_kategori</th><td>{{ $item->id_kategori }}</td></tr>
    <tr><th>sku</th><td>{{ $item->sku }}</td></tr>
    <tr><th>nama_produk</th><td>{{ $item->nama_produk }}</td></tr>
    <tr><th>deskripsi</th><td>{{ $item->deskripsi }}</td></tr>
    <tr><th>jenis_ras</th><td>{{ $item->jenis_ras }}</td></tr>
    <tr><th>satuan</th><td>{{ $item->satuan }}</td></tr>
    <tr><th>stok</th><td>{{ $item->stok }}</td></tr>
    <tr><th>cara_jual</th><td>{{ $item->cara_jual }}</td></tr>
    <tr><th>status_aktif</th><td>{{ $item->status_aktif }}</td></tr>
</table>
<p><a href="{{ route('produk.index') }}">Kembali</a></p>
@endsection
