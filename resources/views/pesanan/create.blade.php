@extends('layouts.app')
@section('judul', 'Tambah Pesanan')
@section('isi')
<h1>Tambah Pesanan</h1>
<form action="{{ route('pesanan.store') }}" method="POST">
    @csrf 
    @include('pesanan._form')
    <button type="submit">Simpan</button>
    <a href="{{ route('pesanan.index') }}">Batal</a>
</form>
@endsection
