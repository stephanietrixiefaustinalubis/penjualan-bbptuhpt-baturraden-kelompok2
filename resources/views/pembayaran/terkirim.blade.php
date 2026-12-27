@extends('layouts.app')
@section('judul', 'Pembayaran')
@section('subjudul', 'Transfer sesuai total, lalu unggah bukti pembayaran sebelum batas waktu.')
@section('isi')
@include('partials.tahapan', ['aktif' => 4])
<div class="row">
    <div class="col-main tumpuk">
        @php($lunas = $bayar->status === 'lunas')
        <div class="card form" style="gap:10px">
            <h3>Bukti pembayaran terkirim</h3>
            <div class="angka">{{ $lunas ? 'Pembayaran lunas' : 'Menunggu verifikasi admin' }}</div>
            <p class="sub">{{ $lunas ? 'Pembayaran sudah diverifikasi.' : 'Admin akan memeriksa bukti transfer maksimal 1 x 24 jam kerja. Status pesanan akan berubah menjadi Dibayar setelah pembayaran terverifikasi.' }}</p>
        </div>
        <div class="card form">
            <h3>Metode bayar</h3>
            @include('pembayaran.partials.metode_tampil', ['pilih' => 'transfer'])
            <div class="upl"><h3 style="margin:0 0 10px">Bukti transfer</h3>
                <div class="drop tetap"><b>Transfer Bank BCA</b><br>
                    @if ($bayar->waktu_bayar ?? null)<small>Diunggah {{ \Illuminate\Support\Carbon::parse($bayar->waktu_bayar)->translatedFormat('j M Y, H.i') }}</small>@endif
                    <div style="margin-top:12px"><span class="st-chip {{ $lunas ? 'ok' : 'wait' }}">{{ $lunas ? 'Lunas' : 'Menunggu verifikasi' }}</span></div>
                </div>
            </div>
            <a class="btn btn-p" href="{{ route('pesanan.show', $item) }}">Lihat Status Pesanan</a>
        </div>
    </div>
    @include('pembayaran.partials.rincian')
</div>
@endsection