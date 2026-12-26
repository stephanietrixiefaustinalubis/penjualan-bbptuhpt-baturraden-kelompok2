@extends('layouts.app')
@section('judul', 'Waktu Habis')
@section('subjudul', 'Pesanan '.$item->no_pesanan)
@section('isi')
@include('partials.tahapan', ['aktif' => 4])
<div class="card tengah">
    <p>Batas pembayaran sudah lewat. Hubungi admin untuk konfirmasi ulang.</p>
    <div class="btns"><a class="btn btn-wa" href="{{ route('chat.index') }}">Chat Admin</a><a class="btn btn-o" href="{{ route('pesanan.show', $item) }}">Lihat Status</a></div>
</div>
@endsection
