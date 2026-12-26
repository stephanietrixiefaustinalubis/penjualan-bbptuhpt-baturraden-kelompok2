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
            @else
                <a class="btn btn-ghost" href="{{ route('masuk') }}">Masuk / Daftar</a>
            @endauth
        </div>
    </div>
@endsection

@section('isi')
    <form class="card search" method="GET" action="{{ route('katalog') }}">
        <input class="input" type="search" name="cari" placeholder="Cari bibit sapi, kambing, atau hijauan pakan">
        <button class="btn btn-p" type="submit">Cari</button>
    </form>

    <div class="stats">
        @forelse ($kategori as $k)
            <div class="card stat">
                <div>
                    <div class="l">{{ $k->nama_kategori }}</div>
                    <div class="v">{{ number_format($k->total_stok, 0, ',', '.') }} <small>stok</small></div>
                </div>
            </div>
        @empty
            <div class="card stat">Data stok belum tersedia.</div>
        @endforelse

        @auth
            <a class="card stat" href="{{ route('pesanan.index') }}">
                <div>
                    <div class="l">Pesanan Aktif</div>
                    <div class="v">{{ $pesananAktif }} <small>pesanan</small></div>
                </div>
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
        <div class="cats" style="margin-top:22px">
            @forelse ($kategori as $k)
                <a class="cat" href="{{ route('katalog', ['kategori' => $k->id_kategori]) }}"
                   style="background-image:url('{{ asset('img/kategori-'.(($loop->index % 3) + 1).'.jpg') }}')">
                    <span class="badge light tag">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <div class="lab">
                        <h3>{{ $k->nama_kategori }}</h3>
                        <span>Lihat katalog →</span>
                    </div>
                </a>
            @empty
                <p class="sub">Kategori belum diisi.</p>
            @endforelse
        </div>
    </section>

    <div class="card trust">
        <div><p><b>Sehat &amp; bersurat</b><span>Dokumen kesehatan hewan</span></p></div>
        <div><p><b>Bisa dilihat langsung</b><span>Kunjungan kandang dengan janji</span></p></div>
        <div><p><b>Antar ke alamatmu</b><span>Wilayah pengiriman</span></p></div>
        <div><p><b>Konfirmasi Admin</b><span>Admin cek stok &amp; ongkir</span></p></div>
    </div>

    <section>
        <h2 class="h2">Profil BBPTUHPT Baturraden</h2>
        <p class="sub">Mengenal Lebih Dekat Balai Besar Pembibitan Ternak Unggul dan Hijauan Pakan Ternak Baturraden</p>
        <div class="card vidc" style="margin-top:22px">
            <div class="vid" style="background-image:url('{{ asset('img/video.jpg') }}')"></div>
            <p>BBPTUHPT Baturraden merupakan Unit Pelaksana Teknis Direktorat Jenderal Peternakan dan Kesehatan Hewan, Kementerian Pertanian. Institusi ini berfokus pada penyediaan bibit unggul sapi perah dan kambing perah di Indonesia.</p>
            <p>Dalam menjalankan tugasnya, BBPTUHPT Baturraden didukung oleh sumber daya manusia yang profesional dan disiplin. Komitmennya adalah menghasilkan bibit ternak dan hijauan pakan berkualitas, berdaya saing, serta berkelanjutan sesuai standar mutu.</p>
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
            @auth
                <h3>Butuh Informasi Lebih Lanjut?</h3>
                <p>Chat admin langsung di website. Tanya stok, kondisi hewan, atau ongkos kirim.</p>
            @else
                <h3>Belum punya akun?</h3>
                <p>Daftar untuk memesan, memantau status pesanan, dan chat dengan admin.</p>
            @endauth
        </div>
        @auth
            <a class="btn btn-wa" href="{{ route('chat.index') }}">Chat Admin</a>
        @else
            <a class="btn btn-wa" href="{{ route('masuk') }}">Masuk atau Daftar</a>
        @endauth
    </div>
@endsection
