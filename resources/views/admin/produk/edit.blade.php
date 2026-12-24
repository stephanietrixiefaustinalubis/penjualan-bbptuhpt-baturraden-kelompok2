@extends('layouts.admin')

@section('judul', 'Ubah Produk')

@section('isi')
<div class="hd"><div><h1 class="t">Edit Produk</h1><p>Stok sekarang {{ $item->stok }} {{ $item->satuan }}. Ubah stok di menu Stok.</p></div></div>

<form method="POST" action="{{ route('admin.produk.update', $item) }}" enctype="multipart/form-data" class="card" style="display:flex;flex-direction:column;gap:14px">
    @csrf
    @method('PUT')
    @include('admin.produk._form')

    @if ($item->fotoProduk->isNotEmpty())
        <div style="display:flex;gap:10px;flex-wrap:wrap">
            @foreach ($item->fotoProduk as $f)
                <img src="{{ asset('storage/'.$f->nama_file) }}" alt="Foto {{ $item->nama_produk }}" style="width:110px;height:80px;object-fit:cover;border-radius:10px">
            @endforeach
        </div>
    @endif

    <div>
        <button class="b b-p" type="submit">Simpan Perubahan</button>
        <a class="b b-o" href="{{ route('admin.produk.index') }}">Batal</a>
    </div>
</form>
@endsection