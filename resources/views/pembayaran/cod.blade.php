@extends('layouts.app')
@section('judul', 'Bayar di Tempat')
@section('subjudul', 'Pesanan '.$item->no_pesanan)
@section('isi')
@include('partials.tahapan', ['aktif' => 4])
<div class="card tengah">
    <div class="big-ok" style="font-size:36px">✓</div>
    <h2 class="h2">Rp {{ number_format((float) $item->total, 0, ',', '.') }} tunai</h2>
    <p class="sub">Siapkan uang sesuai total. Dibayar saat diambil di BBPTUHPT Baturraden atau saat pesanan diterima.</p>
    <a class="btn btn-p" href="{{ route('pesanan.show', $item) }}">Lihat Status</a>
</div>
@endsection
