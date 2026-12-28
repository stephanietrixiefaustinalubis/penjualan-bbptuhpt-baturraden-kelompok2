@extends('layouts.app')
@section('judul', 'Hubungi Admin Kami')
@section('subjudul', 'Tanyakan stok, kondisi hewan, atau ongkos kirim sebelum memesan.')
@section('isi')

<div class="row">
    <div class="card chat">
        <div class="chat-top">
            <div class="av"><img src="{{ asset('img/logo.png') }}" alt="Logo" width="48" height="48"></div>
            <div><b>Admin BBPTUHPT Baturraden</b><span><i class="on"></i>Online · biasanya membalas dalam 15 menit</span></div>
        </div>
        <div class="msgs" id="daftar-pesan">
            @php($hari = null)
            @forelse ($pesan as $p)
                @php($saya = (int) $p->id_pengirim === (int) auth()->id())
                @php($waktu = \Illuminate\Support\Carbon::parse($p->waktu))
                @if ($hari !== $waktu->toDateString())
                    @php($hari = $waktu->toDateString())
                    <span class="day">{{ $waktu->isToday() ? 'Hari ini, ' : '' }}{{ $waktu->translatedFormat('j M Y') }}</span>
                @endif
                <div class="msg {{ $saya ? 'out' : 'in' }}">{{ $p->isi }}<small>{{ $waktu->format('H.i') }}</small></div>
            @empty
                <span class="day">Belum ada pesan. Tulis pesan pertamamu di bawah.</span>
            @endforelse
        </div>
        <form method="POST" action="{{ route('chat.store') }}" style="margin:0">
            @csrf
            <div class="qr">
                <button type="button" class="chip cepat" data-isi="Apakah stok masih ada?">Apakah stok masih ada?</button>
                <button type="button" class="chip cepat" data-isi="Berapa ongkos kirim?">Berapa ongkos kirim?</button>
                <button type="button" class="chip cepat" data-isi="Bisa lihat langsung ke kandang?">Bisa lihat langsung ke kandang?</button>
                <button type="button" class="chip cepat" data-isi="Bagaimana cara pembayaran?">Cara pembayaran</button>
            </div>
            <div class="compose">
                <button type="button" class="round" disabled title="Lampiran belum tersedia" aria-label="Lampirkan (belum tersedia)">@include('partials.ikon', ['n' => 'lampir'])</button>
                <textarea class="input" id="isi" name="isi" rows="1" maxlength="2000" placeholder="Tulis pesan untuk admin" aria-label="Pesan" required>{{ old('isi') }}</textarea>
                <button class="round go" type="submit" aria-label="Kirim">@include('partials.ikon', ['n' => 'kirim'])</button>
            </div>
        </form>
    </div>
    <aside class="side">
        <div class="card faq">
            <h3>Info Admin</h3>
            <div class="li"><span class="ico">@include('partials.ikon', ['n' => 'telp'])</span><div><b>0895-0511-1118</b>Nomor admin toko</div></div>
            <div class="li"><span class="ico b">@include('partials.ikon', ['n' => 'jam2'])</span><div><b>08.00–15.30</b>Senin – Sabtu</div></div>
            <div class="li"><span class="ico">@include('partials.ikon', ['n' => 'pin'])</span><div><b>Jl. Peternakan No. 1, Baturraden</b>Bisa dikunjungi dengan janji</div></div>
        </div>
        @if ($pesananTerkait)
            <div class="card faq">
                <h3>Pesanan Terkait</h3>
                <div class="li"><span class="ico b">@include('partials.ikon', ['n' => 'pesanan'])</span><div><b>#{{ $pesananTerkait->no_pesanan }}</b>{{ $pesananTerkait->itemPesanan->map(fn ($i) => $i->produk->nama_produk.' ×'.$i->jumlah)->implode(', ') }} · Rp {{ number_format((float) $pesananTerkait->total, 0, ',', '.') }}</div></div>
                <a class="btn btn-o btn-s" href="{{ route('pesanan.show', $pesananTerkait) }}">Lihat Status Pesanan</a>
            </div>
        @endif
    </aside>
</div>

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