@extends('layouts.app')
@section('judul', 'Bukti Terkirim')
@section('subjudul', 'Pesanan '.$item->no_pesanan)
@section('isi')
<div class="card" style="text-align:center;padding:32px">
    <p>{{ $bayar->status === 'lunas' ? 'Pembayaran sudah diverifikasi.' : 'Bukti transfer sedang diperiksa admin.' }}</p>
    <a class="btn btn-p" href="{{ route('pesanan.show', $item) }}">Lihat Status</a>
</div>
@endsection