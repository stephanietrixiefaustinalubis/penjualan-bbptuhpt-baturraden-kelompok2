@extends('layouts.app')
@section('judul', 'Ubah Pengguna')
@section('isi')
<h1>Ubah Pengguna</h1>
<form action="{{ route('pengguna.update', $item) }}" method="POST">
    @csrf @method('PUT')
    @include('pengguna._form')
    <button type="submit">Simpan</button>
    <a href="{{ route('pengguna.index') }}">Batal</a>
</form>
@endsection
