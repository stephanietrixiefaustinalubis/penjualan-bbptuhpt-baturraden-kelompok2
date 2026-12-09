@extends('layouts.app')
@section('judul', 'Ubah Pesanan')
@section('isi')
<h1>Ubah Pesanan</h1>
<form action="{{ route('pesanan.update', $item) }}" method="POST">
    @csrf @method('PUT')
    @include('pesanan._form')
    <button type="submit">Simpan</button>
    <a href="{{ route('pesanan.index') }}">Batal</a>
</form>
@endsection
