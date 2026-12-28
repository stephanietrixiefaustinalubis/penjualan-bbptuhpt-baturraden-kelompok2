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
                <div style="display:flex;flex-direction:column;gap:6px;align-items:center">
                    <img src="{{ asset('storage/'.$f->nama_file) }}" alt="Foto {{ $item->nama_produk }}" style="width:110px;height:80px;object-fit:cover;border-radius:10px">
                    {{-- form="..." menghubungkan tombol ini ke form hapus di bawah --}}
                    <button class="b b-d b-s" type="submit" form="hapus-foto-{{ $f->id_foto }}" formnovalidate>Hapus</button>
                </div>
            @endforeach
        </div>
    @endif

    <div>
        <button class="b b-p" type="submit">Simpan Perubahan</button>
        <a class="b b-o" href="{{ route('admin.produk.index') }}">Batal</a>
    </div>
</form>

{{-- Form hapus ditaruh di luar, karena form tidak boleh berada di dalam form --}}
@foreach ($item->fotoProduk as $f)
    <form id="hapus-foto-{{ $f->id_foto }}" method="POST" action="{{ route('admin.produk.foto.destroy', [$item, $f]) }}" onsubmit="return confirm('Hapus foto ini?')">
        @csrf
        @method('DELETE')
    </form>
@endforeach
@endsection