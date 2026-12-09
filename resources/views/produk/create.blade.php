@extends('layouts.app')
@section('judul', 'Tambah Produk')
@section('isi')
<h1>Tambah Produk</h1>
<form action="{{ route('produk.store') }}" method="POST">
    @csrf 
    @include('produk._form')
    <button type="submit">Simpan</button>
    <a href="{{ route('produk.index') }}">Batal</a>
</form>
@endsection
