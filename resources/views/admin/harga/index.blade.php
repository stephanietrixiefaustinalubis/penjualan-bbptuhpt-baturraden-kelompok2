@extends('layouts.admin')
@section('judul', 'Varian Harga')
@section('isi')
<h1>Varian Harga</h1>
<p class="sub">FR-2.7</p>
@forelse ($produk as $p)
<div class="card">
<h3>{{ $p->nama_produk }} <span class="muted">({{ $p->kategori->nama_kategori }})</span></h3>
<table>
<thead><tr><th>Ukuran</th><th>Rasa</th><th>Harga</th><th>Tambahan</th><th>Harga akhir</th></tr></thead>
<tbody>
@forelse ($p->varian as $v)
<tr><td>{{ $v->ukuran ?: '-' }}</td><td>{{ $v->rasa ?: '-' }}</td><td>Rp {{ number_format($v->harga, 0, ',', '.') }}</td><td>Rp {{ number_format($v->tambahan_harga, 0, ',', '.') }}</td><td>Rp {{ number_format($v->harga_akhir, 0, ',', '.') }}</td></tr>
@empty
<tr><td colspan="5" class="muted">Belum ada varian. Produk ini belum bisa dibeli.</td></tr>
@endforelse
</tbody></table></div>
@empty
<p class="muted">Belum ada produk.</p>
@endforelse
@endsection
