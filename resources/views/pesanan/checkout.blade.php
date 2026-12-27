@extends('layouts.app')
@section('judul', 'Checkout')
@section('subjudul', 'Isi data pembeli. Pembayaran dilakukan setelah admin mengonfirmasi pesanan.')
@section('isi')
@php($rp = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.'))

@include('partials.tahapan', ['aktif' => 2])

<form method="POST" action="{{ route('checkout.store') }}" class="row">
    @csrf
    <div class="card form col-main">
            @if ($errors->any())
            <div class="note salah" role="alert">Lengkapi {{ count($errors->keys()) }} kolom yang ditandai sebelum membuat pesanan.</div>
        @endif
        <h3>Data Pembeli</h3>
            <div class="f2">
                <div class="fld"><label for="nama_penerima">Nama</label>
                    <input class="input" id="nama_penerima" name="nama_penerima" value="{{ old('nama_penerima', $pengguna->nama_lengkap) }}" required></div>
                <div class="fld"><label for="no_hp">No. HP</label>
                    <input class="input" id="no_hp" name="no_hp" value="{{ old('no_hp', $pengguna->no_hp) }}" required></div>
            </div>
            <div class="fld"><label for="alamat_kirim">Alamat lengkap</label>
                <textarea class="input" id="alamat_kirim" name="alamat_kirim" rows="3">{{ old('alamat_kirim', $pengguna->alamat) }}</textarea></div>
            <div class="fld"><label for="catatan">Catatan untuk penjual (opsional)</label>
                <input class="input" id="catatan" name="catatan" placeholder="Mohon dikirim pagi hari, patokan depan toko." value="{{ old('catatan') }}"></div>
        <div>
            <h3 style="margin-bottom:12px">Pengiriman</h3>
            <div class="opts">
                <label class="opt"><input type="radio" name="metode_pengiriman" value="ekspedisi" @checked(old('metode_pengiriman', 'ekspedisi') === 'ekspedisi')>
                    <span><b>Antar</b><small>Dikirim ke alamatmu, ongkir dikonfirmasi admin</small></span></label>
                <label class="opt"><input type="radio" name="metode_pengiriman" value="ambil_sendiri" @checked(old('metode_pengiriman') === 'ambil_sendiri')>
                    <span><b>Ambil</b><small>Ambil sendiri di lokasi BBPTUHPT</small></span></label>
            </div>
        </div>
    </div>
    <aside class="card col-side">
        <h3 class="h2" style="font-size:20px">Ringkasan Pesanan</h3>
        @foreach ($items as $i)
            <div class="sum"><span>{{ $i->produk->nama_produk }} ×{{ $i->jumlah }}</span><b>{{ $rp($i->harga * $i->jumlah) }}</b></div>
        @endforeach
        <div class="sum"><span>Ongkos kirim</span><b>Dikonfirmasi admin</b></div>
        <div class="sum total"><span>Subtotal</span><b>{{ $rp($subtotal) }}</b></div>
        <button class="btn btn-p" type="submit">Buat Pesanan</button>
        <p class="sub">Setelah dibuat, pesanan menunggu konfirmasi admin. Kamu belum perlu membayar.</p>
    </aside>
</form>
@endsection