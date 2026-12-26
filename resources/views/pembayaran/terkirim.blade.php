@extends('layouts.app')
@section('judul', 'Bukti Terkirim')
@section('subjudul', 'Pesanan '.$item->no_pesanan)
@section('isi')
@include('partials.tahapan', ['aktif' => 4])
<div class="card tengah">
    <div class="big-ok" style="font-size:36px">✓</div>
    <p>{{ $bayar->status === 'lunas' ? 'Pembayaran sudah diverifikasi.' : 'Bukti transfer sedang diperiksa admin.' }}</p>
    <a class="btn btn-p" href="{{ route('pesanan.show', $item) }}">Lihat Status</a>
</div>
@endsection
