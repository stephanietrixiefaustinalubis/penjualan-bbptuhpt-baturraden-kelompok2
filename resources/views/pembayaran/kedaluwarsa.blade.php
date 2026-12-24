@extends('layouts.app')
@section('judul', 'Waktu Habis')
@section('subjudul', 'Pesanan '.$item->no_pesanan)
@section('isi')
<div class="card" style="text-align:center;padding:32px">
    <p>Batas pembayaran sudah lewat. Hubungi admin untuk konfirmasi ulang.</p>
    <a class="btn btn-p" href="{{ route('chat.index') }}">Chat Admin</a>
    <a class="btn btn-o" href="{{ route('pesanan.show', $item) }}">Lihat Status</a>
</div>
@endsection