@extends('layouts.app')

@section('judul', 'Chat Admin')

@section('isi')
<h1>Hubungi Admin Kami</h1>
<p class="sub">Tanyakan stok, kondisi hewan, atau ongkos kirim sebelum memesan.</p>

<div class="kartu">
    <strong>Admin BBPTUHPT Baturraden</strong>
    <p class="sub">Online &middot; biasanya membalas dalam 15 menit</p>
</div>

<div class="kartu" id="daftar-pesan">
    @forelse ($pesan as $p)
        @php($saya = (int) $p->id_pengirim === (int) auth()->id())
        <div class="pesan {{ $saya ? 'pesan-saya' : 'pesan-admin' }}">
            <div>{{ $p->isi }}</div>
            <small>
                {{ $saya ? 'Anda' : 'Admin' }} &middot;
                {{ \Illuminate\Support\Carbon::parse($p->waktu)->format('d M Y H.i') }}
            </small>
        </div>
    @empty
        <p class="sub">Belum ada pesan. Tulis pesan pertamamu di bawah.</p>
    @endforelse
</div>

<form method="POST" action="{{ route('chat.store') }}">
    @csrf

    <p class="sub">Pertanyaan cepat:</p>
    <div>
        <button type="button" class="cepat" data-isi="Apakah stok masih ada?">Apakah stok masih ada?</button>
        <button type="button" class="cepat" data-isi="Berapa ongkos kirim?">Berapa ongkos kirim?</button>
        <button type="button" class="cepat" data-isi="Bisa lihat langsung ke kandang?">Bisa lihat langsung ke kandang?</button>
        <button type="button" class="cepat" data-isi="Bagaimana cara pembayaran?">Cara pembayaran</button>
    </div>

    <div class="kolom">
        <label for="isi">Pesan</label>
        <textarea id="isi" name="isi" rows="3" maxlength="2000" required>{{ old('isi') }}</textarea>
        @error('isi') <small>{{ $message }}</small> @enderror
    </div>
    <button class="tombol" type="submit">Kirim</button>
</form>

<div class="kartu">
    <strong>Info Admin</strong>
    <p>Telepon: 0895-0511-1118 (nomor admin toko)</p>
    <p>Jam layanan: 08.00–15.30, Senin–Sabtu</p>
    <p>Lokasi: Jl. Peternakan No. 1, Baturraden (bisa dikunjungi dengan janji)</p>
</div>

@if ($pesananTerkait)
    <div class="kartu">
        <strong>Pesanan terkait</strong>
        <p>#{{ $pesananTerkait->no_pesanan }} &middot; Rp {{ number_format((float) $pesananTerkait->total, 0, ',', '.') }}</p>
        @if (\Illuminate\Support\Facades\Route::has('pesanan.show'))
            <p><a href="{{ route('pesanan.show', $percakapan->id_pesanan) }}">Lihat Status Pesanan</a></p>
        @endif
    </div>
@endif

<script>
    // Tombol "Pertanyaan cepat" mengisi kotak pesan, pelanggan tinggal menekan Kirim.
    document.querySelectorAll('.cepat').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            var kotak = document.getElementById('isi');
            kotak.value = tombol.dataset.isi;
            kotak.focus();
        });
    });
    // Gulir ke pesan terbaru.
    var daftar = document.getElementById('daftar-pesan');
    if (daftar) { daftar.scrollTop = daftar.scrollHeight; }
</script>
@endsection