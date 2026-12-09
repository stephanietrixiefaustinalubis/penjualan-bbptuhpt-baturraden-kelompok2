@extends('layouts.app')
@section('judul', 'Ubah Produk')
@section('isi')
<h1>Ubah Produk</h1>
<form action="{{ route('produk.update', $item) }}" method="POST">
    @csrf @method('PUT')
    @include('produk._form')
    <button type="submit">Simpan</button>
    <a href="{{ route('produk.index') }}">Batal</a>
</form>
@endsection
