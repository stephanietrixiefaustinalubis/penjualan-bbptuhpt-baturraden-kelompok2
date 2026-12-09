@extends('layouts.app')
@section('judul', 'Tambah Pengguna')
@section('isi')
<h1>Tambah Pengguna</h1>
<form action="{{ route('pengguna.store') }}" method="POST">
    @csrf 
    @include('pengguna._form')
    <button type="submit">Simpan</button>
    <a href="{{ route('pengguna.index') }}">Batal</a>
</form>
@endsection
