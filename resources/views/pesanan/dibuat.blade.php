@extends('layouts.app')
@section('judul', 'Pesanan Dibuat')
@section('subjudul', 'Tunggu konfirmasi admin.')
@section('isi')
<div class="card" style="text-align:center;padding:32px">
    <h2 class="h2">Pesanan {{ $item->no_pesanan }} berhasil dibuat</h2>
    <p>Admin akan mengecek stok dan ongkos kirim. Pilihan pembayaran muncul setelah pesanan disetujui.</p>
    <a class="btn btn-p" href="{{ route('pesanan.show', $item) }}">Lihat Status</a>
    <a class="btn btn-o" href="{{ route('katalog') }}">Belanja Lagi</a>
</div>
@endsection