@extends('layouts.app')
@section('judul', 'Detail Permohonan')
@section('isi')
<h1>Detail Permohonan</h1>
<table>
    <tr><th>id_permohonan</th><td>{{ $item->id_permohonan }}</td></tr>
    <tr><th>no_permohonan</th><td>{{ $item->no_permohonan }}</td></tr>
    <tr><th>id_pengguna</th><td>{{ $item->id_pengguna }}</td></tr>
    <tr><th>id_produk</th><td>{{ $item->id_produk }}</td></tr>
    <tr><th>jenis</th><td>{{ $item->jenis }}</td></tr>
    <tr><th>jumlah</th><td>{{ $item->jumlah }}</td></tr>
    <tr><th>satuan</th><td>{{ $item->satuan }}</td></tr>
    <tr><th>jenis_kelamin</th><td>{{ $item->jenis_kelamin }}</td></tr>
    <tr><th>umur</th><td>{{ $item->umur }}</td></tr>
    <tr><th>catatan</th><td>{{ $item->catatan }}</td></tr>
    <tr><th>tahap</th><td>{{ $item->tahap }}</td></tr>
    <tr><th>status</th><td>{{ $item->status }}</td></tr>
    <tr><th>tanggal_kirim</th><td>{{ $item->tanggal_kirim }}</td></tr>
    <tr><th>batas_surat_balasan</th><td>{{ $item->batas_surat_balasan }}</td></tr>
</table>
<p><a href="{{ route('permohonan.index') }}">Kembali</a></p>
@endsection
