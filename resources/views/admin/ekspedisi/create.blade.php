@extends('layouts.admin')
@section('judul', 'Tambah Ekspedisi')
@section('isi')
<div class="hd"><div><h1 class="t">Tambah Ekspedisi</h1></div><div><a class="b b-o" href="{{ route('admin.ekspedisi.index') }}">Kembali</a></div></div>

<form action="{{ route('admin.ekspedisi.store') }}" method="POST" class="card" style="max-width:720px">
    @csrf
    @include('admin.ekspedisi._form')
    <button class="b b-p" type="submit">Simpan</button>
    <a class="b b-o" href="{{ route('admin.ekspedisi.index') }}">Batal</a>
</form>
@endsection
