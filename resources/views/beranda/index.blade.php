@extends('layouts.app')
@section('judul', 'Beranda')
@section('kelasHero', 'beranda')

@section('hero')
    <div class="home-copy">
        <span class="eyebrow">Bibit Berkualitas Solusi Cerdas</span>
        <h1>Bibit Ternak &amp; Pakan Hijauan, Pesan Mudah dari Rumah</h1>
        <p>Ajukan permohonan bibit sapi, kambing, dan hijauan pakan sesuai SOP, atau pesan susu dan yogurt langsung di website.</p>
        <div class="cta">
            <a class="btn btn-light" href="{{ route('katalog') }}">Lihat Katalog</a>
            @auth
                <a class="btn btn-ghost" href="{{ route('pesanan.index') }}">Cek Status Pesanan</a>
            @endauth
        </div>
    </div>
@endsection

@section('isi')
    @php
        $teks = [
            'Bibit Sapi' => ['Sapi Perah', 'Bibit sapi perah Friesian Holstein.'],
            'Bibit Kambing' => ['Kambing Perah', 'Bibit kambing perah untuk produksi susu.'],
            'Hijauan Pakan' => ['Hijauan Pakan', 'Hijauan pakan segar berkualitas.'],
        ];
        $ternak = $kategori->reject(fn ($k) => $k->olahan)->values();

        $kartuKategori = $ternak->concat($kategori->filter(fn ($k) => $k->olahan)->take(1));
    @endphp

    <div class="blok-cari">
        <form class="card search" method="GET" action="{{ route('katalog') }}">
            <label class="field">@include('partials.ikon', ['n' => 'cari'])<input type="search" name="cari" placeholder="Cari bibit sapi, kambing, atau hijauan pakan" aria-label="Cari produk"></label>
            <button class="btn btn-p" type="submit">Cari</button>
        </form>
        <div class="quick">Cari cepat:
            @foreach ($kategori as $k)
                <a class="chip" href="{{ route('katalog', ['kategori' => $k->id_kategori]) }}">{{ $k->olahan ? 'Produk olahan' : $k->nama_kategori }}</a>
            @endforeach
        </div>
    </div>

    <div class="stats @guest tiga @else empat @endguest">
        @forelse ($ternak as $k)
            <div class="card stat">
                <div class="ico {{ $loop->iteration === 2 ? 'b' : '' }}">@include('partials.ikon', ['n' => $k->satuan === 'ekor' ? 'kotak' : 'daun'])</div>
                <div><div class="l">{{ $k->nama_kategori }}</div><div class="v">{{ number_format($k->total_stok, 0, ',', '.') }} <small>{{ $k->satuan }}</small></div></div>
            </div>
        @empty
            <div class="card stat">Data stok belum tersedia.</div>
        @endforelse

        @auth
            <a class="card stat" href="{{ route('pesanan.index') }}">
                <div class="ico b">@include('partials.ikon', ['n' => 'truk_s'])</div>
                <div><div class="l">Pesanan Aktif</div><div class="v">{{ $pesananAktif }} <small>pesanan</small></div></div>
            </a>
        @endauth
    </div>

    <section>
        <div class="sec-head">
            <div>
                <h2 class="h2">Pilih Kategori</h2>
                <p class="sub">Mulai dari kebutuhan ternakmu.</p>
            </div>
            <a class="more" href="{{ route('katalog') }}">Lihat semua katalog →</a>
        </div>
        <div class="cats" style="margin-top:22px; grid-template-columns:repeat(4, minmax(0, 1fr))">
            @forelse ($kartuKategori as $k)
                @php
                    [$judulKartu, $ketKartu] = $k->olahan
                        ? ['Produk Olahan', 'Susu dan yogurt segar.']
                        : ($teks[$k->nama_kategori] ?? [$k->nama_kategori, '']);
                @endphp
                <a class="cat" href="{{ route('katalog', ['kategori' => $k->id_kategori]) }}"
                   style="background-image:url('{{ asset('img/kategori-'.$loop->iteration.'.jpg') }}')">
                    <span class="badge light tag">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <div class="lab">
                        <h3>{{ $judulKartu }}</h3>
                        <p>{{ $ketKartu }}</p>
                        <span>Lihat katalog →</span>
                    </div>
                </a>
            @empty
                <p class="sub">Kategori belum diisi.</p>
            @endforelse
        </div>
    </section>

    <div class="card trust">
        @foreach ([['sehat', 'Sehat & bersurat', 'Dokumen kesehatan hewan'], ['surat', 'Bisa dilihat langsung', 'Kunjungan kandang by janji'], ['mata', 'Antar ke alamatmu', 'Wilayah pengiriman'], ['truk', 'Konfirmasi Admin', 'Admin cek stok & ongkir']] as [$ikon, $judul, $ket])
            <div><span class="ico {{ $loop->even ? 'b' : '' }}">@include('partials.ikon', ['n' => $ikon])</span><p><b>{{ $judul }}</b><span>{{ $ket }}</span></p></div>
        @endforeach
    </div>

    <section>
        <h2 class="h2">Profil BBPTUHPT Baturraden 2026</h2>
        <p class="sub">Mengenal Lebih Dekat Balai Besar Pembibitan Ternak Unggul dan Hijauan Pakan Ternak Baturraden</p>
        <div class="prof" style="grid-template-columns:1fr">
            <div class="card vidc">
                <div class="vid" role="img" aria-label="Kawanan sapi perah di padang rumput" style="height:420px; background-image:url('{{ asset('img/profil.jpg') }}')"></div>
                <p>BBPTUHPT Baturraden adalah Balai Besar Pembibitan Ternak Unggul dan HPT yang merupakan salah satu Unit Pelaksana Teknis Direktorat Jenderal Peternakan dan Kesehatan Hewan, Kementerian Pertanian. Institusi ini berfokus pada penyediaan bibit unggul sapi perah dan kambing perah di Indonesia. Dalam menjalankan tugasnya, BBPTUHPT Baturraden didukung oleh sumber daya manusia yang profesional dan disiplin. Komitmennya adalah menghasilkan bibit ternak dan hijauan pakan berkualitas, berdaya saing, serta berkelanjutan sesuai standar mutu.</p>
            </div>
        </div>
    </section>

    <section>
        <h2 class="h2">Discover BBPTUHPT Baturraden</h2>
        <div class="disc">
            <div class="dc" style="background-image:linear-gradient(0deg,rgba(15,24,10,.55),rgba(15,24,10,.55)),url('{{ asset('img/jelajah-1.jpg') }}')">
                <span class="badge tagb">ACCOMMODATION</span>
                <h3>Stay &amp; Experience</h3>
                <p>Nikmati kenyamanan beristirahat di homestay BBPTUHPT Baturraden dengan suasana lingkungan yang asri dan sejuk.</p>
            </div>
            <div class="dc" style="background-image:linear-gradient(0deg,rgba(15,24,10,.55),rgba(15,24,10,.55)),url('{{ asset('img/jelajah-2.jpg') }}')">
                <span class="badge tagb">EDUCATIONAL TOUR</span>
                <h3>Explore Our Farm</h3>
                <p>Jelajahi kawasan peternakan BBPTUHPT Baturraden dan dapatkan pengalaman mengenal dunia peternakan secara langsung.</p>
            </div>
        </div>
    </section>

    <div class="banner" style="background-image:linear-gradient(90deg,rgba(15,24,10,.88) 0,rgba(31,45,19,.62) 55%,rgba(31,45,19,.15) 100%),url('{{ asset('img/banner.jpg') }}')">
        <div>
            <h3>Butuh Informasi Lebih Lanjut?</h3>
            @auth
                <p>Chat admin langsung di website. Tanya stok, kondisi hewan, atau ongkos kirim.</p>
            @else
                <p>Masuk atau daftar dulu untuk chat admin langsung di website. Tanya stok, kondisi hewan, atau ongkos kirim.</p>
            @endauth
        </div>
        @auth
            <a class="btn btn-wa" href="{{ route('chat.index') }}">Chat Admin</a>
        @else
            <a class="btn btn-wa" href="{{ route('masuk') }}">Masuk untuk Chat Admin</a>
        @endauth
    </div>
@endsection