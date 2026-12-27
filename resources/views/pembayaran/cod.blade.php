@extends('layouts.app')
@section('judul', 'Pembayaran')
@section('subjudul', 'Transfer sesuai total, lalu unggah bukti pembayaran sebelum batas waktu.')
@section('isi')
@include('partials.tahapan', ['aktif' => 4])
<div class="row">
    <div class="col-main tumpuk">
        <div class="card form" style="gap:10px">
            <h3>COD</h3>
            <div class="angka">Rp {{ number_format((float) $item->total, 0, ',', '.') }} tunai</div>
            <p class="sub">Siapkan uang tunai sesuai total. Pembayaran dilakukan saat pick up di BBPTUHPT Baturraden atau saat pesanan diterima. Tidak ada batas waktu bayar dan tidak perlu unggah bukti.</p>
        </div>
        <div class="card form">
            <h3>Metode bayar</h3>
            @include('pembayaran.partials.metode_tampil', ['pilih' => 'cod'])
            <div class="upl"><h3 style="margin:0 0 10px">Lokasi pembayaran</h3><div class="drop tetap"><b>BBPTUHPT Baturraden</b><br><small>Jl. Peternakan No. 1, Baturraden · 08.00 – 15.30 WIB</small></div></div>
            <a class="btn btn-p" href="{{ route('pesanan.show', $item) }}">Lihat Status Pesanan</a>
        </div>
    </div>
    @include('pembayaran.partials.rincian')
</div>
@endsection