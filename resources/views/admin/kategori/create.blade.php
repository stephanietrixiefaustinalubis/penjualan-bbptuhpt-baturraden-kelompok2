@extends('layouts.admin')
@section('judul', 'Tambah Kategori')
@section('isi')
<div class="hd"><div><h1 class="t">Tambah Kategori</h1></div><div><a class="b b-o" href="{{ route('admin.kategori.index') }}">Kembali</a></div></div>

<form action="{{ route('admin.kategori.store') }}" method="POST" class="card" style="max-width:720px">
    @csrf
    <div class="fld">
        <label for="nama_kategori">Nama Kategori</label>
        <input class="inp" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori') }}" required>
        @error('nama_kategori') <small>{{ $message }}</small> @enderror
    </div>
    <div class="fld">
        <label for="deskripsi">Deskripsi</label>
        <textarea class="inp" id="deskripsi" name="deskripsi" placeholder="Opsional">{{ old('deskripsi') }}</textarea>
        @error('deskripsi') <small>{{ $message }}</small> @enderror
    </div>
    <button class="b b-p" type="submit">Simpan</button>
    <a class="b b-o" href="{{ route('admin.kategori.index') }}">Batal</a>
</form>
@endsection
