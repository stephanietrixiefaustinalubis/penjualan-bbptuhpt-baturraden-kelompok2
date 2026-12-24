@extends('layouts.admin')

@section('judul', 'Tambah Produk')

@section('isi')
<div class="hd"><div><h1 class="t">Tambah Produk</h1><p>Stok diisi terpisah di menu Stok.</p></div></div>

<form method="POST" action="{{ route('admin.produk.store') }}" enctype="multipart/form-data" class="card" style="display:flex;flex-direction:column;gap:14px">
    @csrf
    @include('admin.produk._form')
    <div>
        <button class="b b-p" type="submit">Simpan Produk</button>
        <a class="b b-o" href="{{ route('admin.produk.index') }}">Batal</a>
    </div>
</form>
@endsection