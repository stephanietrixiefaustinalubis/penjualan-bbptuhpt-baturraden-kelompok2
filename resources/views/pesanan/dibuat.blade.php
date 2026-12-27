@extends('layouts.app')
@section('judul', 'Pesanan Dibuat')
@section('subjudul', 'Pesananmu sudah masuk dan menunggu konfirmasi admin.')
@section('isi')
@include('partials.tahapan', ['aktif' => 3])

<div class="card ok">
    <div class="big-ok">@include('partials.ikon', ['n' => 'ok'])</div>
    <h2 class="h2" style="margin:0;font-size:28px">Pesanan berhasil dibuat</h2>
    <div style="font-size:18px;font-weight:800;color:#384929">#{{ $item->no_pesanan }}</div>
    <p class="sub" style="margin:0;max-width:460px">Admin akan mengecek stok dan ongkos kirim, lalu menghubungi kamu lewat Chat Admin. Stok pesananmu langsung dicadangkan dan dikembalikan bila pesanan ditolak atau dibatalkan. Kamu belum perlu membayar. Tagihan dan batas waktu bayar akan muncul di halaman Status Pesanan setelah pesanan dikonfirmasi.</p>
    <div style="display:flex;gap:12px;margin-top:8px"><a class="btn btn-p" href="{{ route('pesanan.show', $item) }}">Lihat Status Pesanan</a><a class="btn btn-o" href="{{ route('katalog') }}">Lanjut Belanja</a></div>
</div>
@endsection