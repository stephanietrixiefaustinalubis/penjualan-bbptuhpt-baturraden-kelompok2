@extends('layouts.app')
@section('judul', 'Pembayaran')
@section('subjudul', 'Transfer sesuai total, lalu unggah bukti pembayaran sebelum batas waktu.')
@section('isi')
@include('partials.tahapan', ['aktif' => 4])
<div class="row">
    <div class="col-main tumpuk">
        <div class="card form" style="gap:10px">
            <h3>Batas waktu pembayaran</h3>
            <div class="angka" style="color:#A8321F">00:00:00</div>
            <p class="sub" style="color:#A8321F"><b>Batas waktu pembayaran sudah habis.</b> Pesanan perlu dikonfirmasi ulang oleh admin sebelum kamu bisa membayar.</p>
        </div>
        <div class="card form">
            <h3>Metode bayar</h3>
            @include('pembayaran.partials.metode_tampil', ['pilih' => 'transfer'])
            <div class="upl"><h3 style="margin:0 0 10px">Unggah bukti transfer</h3><div class="drop tetap">Pilih file bukti transfer<br><small>JPG, PNG, atau PDF · maksimal 2 MB</small><div style="margin-top:12px"><button type="button" class="btn btn-o btn-s" disabled>Pilih File</button></div></div></div>
            <a class="btn btn-wa" href="{{ route('chat.index') }}">Hubungi Admin untuk Konfirmasi Ulang</a>
        </div>
    </div>
    @include('pembayaran.partials.rincian')
</div>
@endsection