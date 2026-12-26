@extends('layouts.app')
@section('judul', 'Pesanan Dibuat')
@section('subjudul', 'Pesananmu sudah masuk dan menunggu konfirmasi admin.')
@section('isi')
@include('partials.tahapan', ['aktif' => 3])
<div class="card tengah">
    <div class="big-ok" style="font-size:36px">✓</div>
    <h2 class="h2">Pesanan {{ $item->no_pesanan }} berhasil dibuat</h2>
    <p class="sub">Admin akan mengecek stok dan ongkos kirim. Kamu belum perlu membayar. Pilihan pembayaran muncul setelah pesanan disetujui.</p>
    <div class="btns">
        <a class="btn btn-p" href="{{ route('pesanan.show', $item) }}">Lihat Status</a>
        <a class="btn btn-o" href="{{ route('katalog') }}">Belanja Lagi</a>
    </div>
</div>
@endsection
