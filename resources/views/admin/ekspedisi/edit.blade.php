@extends('layouts.admin')
@section('judul', 'Edit Ekspedisi')
@section('isi')
<div class="hd"><div><h1 class="t">Edit Ekspedisi</h1></div><div><a class="b b-o" href="{{ route('admin.ekspedisi.index') }}">Kembali</a></div></div>

<form action="{{ route('admin.ekspedisi.update', $ekspedisi) }}" method="POST" class="card" style="max-width:720px">
    @csrf
    @method('PUT')
    @include('admin.ekspedisi._form')
    <button class="b b-p" type="submit">Simpan Perubahan</button>
    <a class="b b-o" href="{{ route('admin.ekspedisi.index') }}">Batal</a>
</form>
@endsection
