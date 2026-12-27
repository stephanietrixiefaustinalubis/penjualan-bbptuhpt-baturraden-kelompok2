<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'BBPTUHPT Baturraden')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pelanggan.css') }}">
</head>
<body>
@php
    $adaHero = trim($__env->yieldContent('hero')) !== '';
    $adaSubjudul = trim($__env->yieldContent('subjudul')) !== '';
@endphp

<header class="hero utama @yield('kelasHero')">
    <div class="wrap wadah">
        @if (trim($__env->yieldContent('kelasHero')) === 'gerbang')
        <div class="nav gate-nav">
            <a class="brand gate-brand" href="{{ route('masuk') }}">
                <span class="mark"><img src="{{ asset('img/logo.png') }}" alt="Logo BBPTUHPT"></span>
                <span class="bn">BBPTUHPT<small>Balai Besar Perbibitan dan Hijauan Pakan Ternak</small></span>
            </a>
        </div>
        @else
        <div class="nav">
            <a class="brand" href="{{ route('beranda') }}">
                <span class="mark"><img src="{{ asset('img/logo.png') }}" alt="Logo" width="38"></span>
                BBPTUHPT Baturraden
            </a>
            <nav class="links">
                <a href="{{ route('beranda') }}" @class(['on' => request()->routeIs('beranda')])>Beranda</a>
                <a href="{{ route('katalog') }}" @class(['on' => request()->routeIs('katalog', 'produk.*')])>Katalog</a>
                @auth
                    <a href="{{ route('pesanan.index') }}" @class(['on' => request()->routeIs('pesanan.*', 'pembayaran.*', 'permohonan.terkirim', 'permohonan.show')])>Riwayat Pesanan</a>
                @endauth
                <a href="{{ route('bantuan') }}" @class(['on' => request()->routeIs('bantuan')])>Bantuan</a>
            </nav>
            @auth
                @php($jml = (int) \App\Models\ItemKeranjang::whereHas('keranjang', fn ($q) => $q->where('id_pengguna', auth()->id()))->sum('jumlah'))
                <a @class(['cart', 'on' => request()->routeIs('keranjang.*')]) href="{{ route('keranjang.index') }}">@include('partials.ikon', ['n' => 'keranjang'])Keranjang @if ($jml)<b>{{ $jml }}</b>@endif</a>
                <div class="acct">
                    <button type="button" id="acb" aria-haspopup="true"><i>{{ mb_strtoupper(mb_substr(auth()->user()->nama_lengkap ?? 'A', 0, 1)) }}</i>{{ \Illuminate\Support\Str::before(auth()->user()->nama_lengkap.' ', ' ') }}@include('partials.ikon', ['n' => 'turun'])</button>
                    <div class="am" id="amn" hidden>
                        <small>Masuk sebagai {{ auth()->user()->nama_lengkap }}</small>
                        <a href="{{ route('profil.edit') }}">Profil Saya</a>
                        <a href="{{ route('pesanan.index') }}">Riwayat Pesanan</a>
                        <a href="{{ route('chat.index') }}">Chat Admin</a>
                        <a href="{{ route('bantuan') }}">Bantuan</a>
                        <a class="lx" href="#" data-logout>@include('partials.ikon', ['n' => 'keluar'])Keluar</a>
                    </div>
                </div>
            @else
                <a class="cart" href="{{ route('masuk') }}">Masuk</a>
                <a class="cart" href="{{ route('masuk') }}#daftar">Daftar</a>
            @endauth
        </div>
        @endif

        @if ($adaHero)
            @yield('hero')
        @elseif ($adaSubjudul)
            <div class="page-title">
                <h1>@yield('judul')</h1>
                <p>@yield('subjudul')</p>
            </div>
        @endif
    </div>
</header>

<main @class(['wrap', 'wadah', 'main', 'isi', 'naik' => $adaHero || $adaSubjudul, $__env->yieldContent('kelasMain')])>
    @if (session('sukses'))<div class="sukses">{{ session('sukses') }}</div>@endif
    @if (session('galat'))<div class="galat">{{ session('galat') }}</div>@endif
    @if ($errors->any())
        <div class="galat"><ul>@foreach ($errors->all() as $pesan)<li>{{ $pesan }}</li>@endforeach</ul></div>
    @endif
    @yield('isi')
</main>

<footer class="foot">
    <div class="wrap foot-in">
        <div class="fcol big">
            <a class="brand" href="{{ route('beranda') }}"><span class="mark"><img src="{{ asset('img/logo.png') }}" alt="Logo BBPTUHPT" width="38"></span>BBPTUHPT Baturraden</a>
            <p>BBPTUHPT Baturraden menyediakan hijauan pakan, bibit ternak unggul, khususnya sapi perah dan kambing perah, untuk mendukung pengembangan peternakan berkualitas.</p>
        </div>
        <div class="fcol">
            <h4>Menu</h4>
            <a href="{{ route('beranda') }}">Beranda</a>
            <a href="{{ route('katalog') }}">Katalog</a>
            @auth<a href="{{ route('pesanan.index') }}">Riwayat Pesanan</a>@endauth
            @guest<a href="{{ route('bantuan') }}">Bantuan</a>@endguest @if (trim($__env->yieldContent('kelasHero')) === 'gerbang')<a href="{{ route('pesanan.index') }}">Riwayat Pesanan</a><a href="{{ route('masuk') }}">Masuk</a><a href="{{ route('masuk') }}#daftar">Daftar</a>@endif
            @auth<a href="{{ route('profil.edit') }}">Profil Saya</a>@endauth
        </div>
        <div class="fcol">
            <h4>Bantuan</h4>
            <span>Pengiriman</span>
            <span>Garansi</span>
            <span>Lokasi Kandang</span>
        </div>
        <div class="fcol">
            <h4>Kontak</h4>
            <span>0895-0511-1118</span>
            <span>Jl. Peternakan No. 1, Baturraden</span>
            <span>08.00–15.30</span>
        </div>
    </div>
    <div class="copy">© {{ date('Y') }} BBPTUHPT Baturraden</div>
</footer>
@auth
<div class="lo-ov" id="lo" hidden role="dialog" aria-modal="true" aria-labelledby="lot">
    <div class="lo-card">
        <div class="lo-ic">@include('partials.ikon', ['n' => 'keluar'])</div>
        <h3 id="lot">Keluar dari akun?</h3>
        <p>Kamu akan keluar dari akun {{ auth()->user()->nama_lengkap }}. Keranjang yang belum dipesan tetap tersimpan.</p>
        <form class="lo-row" method="POST" action="{{ route('keluar') }}">
            @csrf
            <button type="button" class="lo-no" id="lono">Batal</button>
            <button type="submit" class="lo-yes">Ya, Keluar</button>
        </form>
    </div>
</div>
<script>
(function () {
    var o = document.getElementById('lo'), b = document.getElementById('acb'), m = document.getElementById('amn');
    b.onclick = function (e) { e.stopPropagation(); m.hidden = !m.hidden; };
    document.addEventListener('click', function () { m.hidden = true; });
    document.querySelector('[data-logout]').onclick = function (e) { e.preventDefault(); o.hidden = false; };
    document.getElementById('lono').onclick = function () { o.hidden = true; };
    o.addEventListener('click', function (e) { if (e.target === o) o.hidden = true; });
})();
</script>
@endauth
@include('partials.konfirmasi')
</body>
</html>