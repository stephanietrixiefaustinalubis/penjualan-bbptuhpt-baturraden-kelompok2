@extends('layouts.app')
@section('judul', 'Bayar di Tempat')
@section('subjudul', 'Pesanan '.$item->no_pesanan)
@section('isi')
<div class="card" style="text-align:center;padding:32px">
    <h2 class="h2">Rp {{ number_format((float) $item->total, 0, ',', '.') }} tunai</h2>
    <p>Siapkan uang sesuai total. Dibayar saat diambil di BBPTUHPT Baturraden atau saat pesanan diterima.</p>
    <a class="btn btn-p" href="{{ route('pesanan.show', $item) }}">Lihat Status</a>
</div>
@endsection