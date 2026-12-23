@extends('layouts.app')
@section('judul', 'Beranda')
@section('isi')

    @php
        // Link ke halaman modul lain jadi '#' kalau rutenya belum dibuat.
        $rute = fn (string $nama, array $param = []) => \Illuminate\Support\Facades\Route::has($nama) ? route($nama, $param) : '#';
    @endphp

    {{-- 1. Hero --}}
    <section>
        <p class="sub">Bibit Berkualitas</p>
        <h1>Solusi Cerdas Bibit Ternak &amp; Pakan Hijauan, Pesan Mudah dari Rumah</h1>
        <p>Ajukan permohonan bibit sapi, kambing, dan hijauan pakan sesuai SOP, atau pesan susu dan yogurt langsung di website.</p>
        <a class="tombol" href="{{ $rute('katalog') }}">Lihat Katalog</a>
        @auth
            <a href="{{ $rute('pesanan.index') }}">Cek Status Pesanan</a>
        @else
            <a href="{{ route('masuk') }}">Masuk / Daftar</a>
        @endauth
    </section>

    {{-- 2. Pencarian --}}
    <section>
        <form method="GET" action="{{ $rute('katalog') }}">
            <input type="search" name="q" placeholder="Cari bibit sapi, kambing, atau hijauan pakan">
            <button class="tombol" type="submit">Cari</button>
        </form>
        <p>
            Cari cepat:
            @foreach (['Bibit Sapi', 'Bibit Kambing', 'Hijauan Pakan', 'Produk olahan'] as $kata)
                <a href="{{ $rute('katalog', ['q' => $kata]) }}">{{ $kata }}</a>
            @endforeach
        </p>
    </section>

    {{-- 3. Ringkasan stok per kategori + pesanan aktif (khusus login) --}}
    <section>
        @forelse ($kategori as $k)
            <div class="kartu">
                <p class="sub">{{ $k->nama_kategori }}</p>
                <strong>{{ number_format($k->total_stok, 0, ',', '.') }}</strong> stok tersedia
            </div>
        @empty
            <div class="kartu">Data stok belum tersedia.</div>
        @endforelse

        @auth
            <div class="kartu">
                <p class="sub">Pesanan Aktif</p>
                <strong>{{ $pesananAktif }}</strong> pesanan
                <a href="{{ $rute('pesanan.index') }}">Lihat</a>
            </div>
        @endauth
    </section>

    {{-- 4. Pilih kategori --}}
    <section>
        <h2>Pilih Kategori</h2>
        <p class="sub">Mulai dari kebutuhan ternakmu. <a href="{{ $rute('katalog') }}">Lihat semua katalog →</a></p>
        @forelse ($kategori as $k)
            <div class="kartu">
                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                <strong>{{ $k->nama_kategori }}</strong>
                <a href="{{ $rute('katalog', ['kategori' => $k->id_kategori]) }}">Lihat katalog →</a>
            </div>
        @empty
            <div class="kartu">Kategori belum diisi.</div>
        @endforelse
    </section>

    {{-- 5. Keunggulan --}}
    <section>
        <div class="kartu"><strong>Sehat &amp; bersurat</strong> <p class="sub">Dokumen kesehatan hewan</p></div>
        <div class="kartu"><strong>Bisa dilihat langsung</strong> <p class="sub">Kunjungan kandang dengan janji</p></div>
        <div class="kartu"><strong>Antar ke alamatmu</strong> <p class="sub">Wilayah pengiriman</p></div>
        <div class="kartu"><strong>Konfirmasi Admin</strong> <p class="sub">Admin cek stok &amp; ongkir</p></div>
    </section>

    {{-- 6. Produk terbaru --}}
    <section>
        <h2>Produk Terbaru</h2>
        <p class="sub"><a href="{{ $rute('katalog') }}">Lihat semua →</a></p>
        @forelse ($produkTerbaru as $p)
            <div class="kartu">
                <strong>{{ $p->nama_produk }}</strong><br>
                @if ($p->harga_mulai)
                    Rp {{ number_format($p->harga_mulai, 0, ',', '.') }} /{{ $p->satuan }}<br>
                @else
                    Harga menyusul<br>
                @endif
                Stok {{ $p->stok }} {{ $p->satuan }}<br>
                <a href="{{ $rute('katalog.show', ['produk' => $p->id_produk]) }}">Detail →</a>
            </div>
        @empty
            <div class="kartu">Belum ada produk.</div>
        @endforelse
    </section>

    {{-- 7. Profil balai --}}
    <section class="kartu">
        <p class="sub">Profil BBPTUHPT Baturraden</p>
        <h2>Mengenal Lebih Dekat Balai Besar Pembibitan Ternak Unggul dan Hijauan Pakan Ternak Baturraden</h2>
        <p>BBPTUHPT Baturraden merupakan Unit Pelaksana Teknis Direktorat Jenderal Peternakan dan Kesehatan Hewan, Kementerian Pertanian. Institusi ini berfokus pada penyediaan bibit unggul sapi perah dan kambing perah di Indonesia.</p>
        <p>Dalam menjalankan tugasnya, BBPTUHPT Baturraden didukung oleh sumber daya manusia yang profesional dan disiplin. Komitmennya adalah menghasilkan bibit ternak dan hijauan pakan berkualitas, berdaya saing, serta berkelanjutan sesuai standar mutu.</p>
    </section>

    {{-- 8. Discover --}}
    <section>
        <h2>Discover BBPTUHPT Baturraden</h2>
        <div class="kartu">
            <p class="sub">ACCOMMODATION</p>
            <strong>Stay &amp; Experience</strong>
            <p>Nikmati kenyamanan beristirahat di homestay BBPTUHPT Baturraden dengan suasana lingkungan yang asri dan sejuk.</p>
        </div>
        <div class="kartu">
            <p class="sub">EDUCATIONAL TOUR</p>
            <strong>Explore Our Farm</strong>
            <p>Jelajahi kawasan peternakan BBPTUHPT Baturraden dan dapatkan pengalaman mengenal dunia peternakan secara langsung.</p>
        </div>
    </section>

    {{-- 9. Ajakan: chat (login) atau daftar (tamu) --}}
    <section class="kartu">
        @auth
            <h2>Butuh Informasi Lebih Lanjut?</h2>
            <p>Chat admin langsung di website. Tanya stok, kondisi hewan, atau ongkos kirim.</p>
            <a class="tombol" href="{{ $rute('chat.index') }}">Chat Admin</a>
        @else
            <h2>Belum punya akun?</h2>
            <p>Daftar untuk memesan, memantau status pesanan, dan chat dengan admin.</p>
            <a class="tombol" href="{{ route('masuk') }}">Masuk atau Daftar</a>
        @endauth
    </section>

@endsection