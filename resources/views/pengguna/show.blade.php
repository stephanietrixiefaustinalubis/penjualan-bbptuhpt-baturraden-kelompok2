@extends('layouts.app')
@section('judul', 'Detail Pengguna')
@section('isi')
<h1>Detail Pengguna</h1>
<table>
    <tr><th>id_pengguna</th><td>{{ $item->id_pengguna }}</td></tr>
    <tr><th>nama_lengkap</th><td>{{ $item->nama_lengkap }}</td></tr>
    <tr><th>no_hp</th><td>{{ $item->no_hp }}</td></tr>
    <tr><th>email</th><td>{{ $item->email }}</td></tr>
    <tr><th>kota_kabupaten</th><td>{{ $item->kota_kabupaten }}</td></tr>
    <tr><th>alamat</th><td>{{ $item->alamat }}</td></tr>
    <tr><th>peran</th><td>{{ $item->peran }}</td></tr>
    <tr><th>bagian</th><td>{{ $item->bagian }}</td></tr>
    <tr><th>status_akun</th><td>{{ $item->status_akun }}</td></tr>
    <tr><th>tanggal_daftar</th><td>{{ $item->tanggal_daftar }}</td></tr>
</table>
<p><a href="{{ route('pengguna.index') }}">Kembali</a></p>
@endsection
