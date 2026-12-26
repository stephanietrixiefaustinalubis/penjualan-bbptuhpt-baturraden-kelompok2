@extends('layouts.app')
@section('judul', 'Hubungi Admin Kami')
@section('subjudul', 'Tanyakan stok, kondisi hewan, atau ongkos kirim sebelum memesan.')
@section('isi')

<div class="row">
    <div class="card chat">
        <div class="chat-top">
            <div class="av"><img src="{{ asset('img/logo.png') }}" alt="Logo" width="48" height="48"></div>
            <div><b>Chat Admin BBPTUHPT Baturraden</b><span><i class="on"></i>Online · biasanya membalas dalam 15 menit</span></div>
        </div>
        <div class="msgs" id="daftar-pesan">
            @forelse ($pesan as $p)
                @php($saya = (int) $p->id_pengirim === (int) auth()->id())
                <div class="msg {{ $saya ? 'out' : 'in' }}">{{ $p->isi }}<small>{{ $saya ? 'Anda' : 'Admin' }} · {{ \Illuminate\Support\Carbon::parse($p->waktu)->format('d M Y H.i') }}</small></div>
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
                <textarea class="input" id="isi" name="isi" rows="1" maxlength="2000" placeholder="Tulis pesan untuk admin" aria-label="Pesan" required>{{ old('isi') }}</textarea>
                <button class="btn btn-p btn-s kirim" type="submit">Kirim</button>
            </div>
        </form>
    </div>
    <aside class="side">
        <div class="card faq">
            <h3>Info Admin</h3>
            <div class="li"><div><b>0895-0511-1118</b>Nomor admin toko</div></div>
            <div class="li"><div><b>08.00–15.30</b>Senin–Sabtu</div></div>
            <div class="li"><div><b>Jl. Peternakan No. 1, Baturraden</b>Bisa dikunjungi dengan janji</div></div>
        </div>
        @if ($pesananTerkait)
            <div class="card faq">
                <h3>Pesanan terkait</h3>
                <div class="li"><div><b>#{{ $pesananTerkait->no_pesanan }}</b>Rp {{ number_format((float) $pesananTerkait->total, 0, ',', '.') }}</div></div>
                @if (\Illuminate\Support\Facades\Route::has('pesanan.show'))
                    <a class="btn btn-o btn-s" href="{{ route('pesanan.show', $percakapan->id_pesanan) }}">Lihat Status Pesanan</a>
                @endif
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
