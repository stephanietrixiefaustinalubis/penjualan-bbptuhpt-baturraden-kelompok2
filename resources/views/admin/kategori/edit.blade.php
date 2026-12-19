@extends('layouts.app')
@section('title', 'Edit Kategori')
@section('content')
<div class='topbar'>
    <div><h1>Edit Kategori</h1></div>
    <a class='btn' href='{{ route('admin.kategori.index') }}'>Kembali</a>
</div>
<div class='card'>
    <form action='{{ route('admin.kategori.update', $kategori) }}' method='POST'>
        @csrf
        @method('PUT')
        <div class='grid'>
            <div>
                <label for='nama_kategori'>Nama Kategori</label>
                <input id='nama_kategori' name='nama_kategori' value='{{ old('nama_kategori', $kategori->nama_kategori) }}'>
                @error('nama_kategori') <div class='error'>{{ $message }}</div> @enderror
            </div>
            <div class='full'>
                <label for='deskripsi'>Deskripsi</label>
                <textarea id='deskripsi' name='deskripsi' placeholder='Opsional'>{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                @error('deskripsi') <div class='error'>{{ $message }}</div> @enderror
            </div>
        </div>
        <div class='actions' style='margin-top: 18px;'>
            <button class='btn btn-primary' type='submit'>Simpan Perubahan</button>
            <a class='btn' href='{{ route('admin.kategori.index') }}'>Batal</a>
        </div>
    </form>
</div>
@endsection
