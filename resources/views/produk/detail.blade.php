@extends('layouts.app')

@section('judul', $item->nama_produk)

@php
    $isi = \App\Support\IsiProduk::untuk($item);
    $foto = $item->fotoProduk->first();
    $galeri = $item->fotoProduk->where('urutan', '>', 0)->values();
    $galeri = $galeri->isEmpty() ? $item->fotoProduk : $galeri;
    $varian = $item->varianHarga;
    $rp = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.');
    $harga = fn ($v) => $v->harga + $v->tambahan_harga;
    $termurah = $varian->isNotEmpty() ? $varian->map($harga)->min() : null;
    $per = \App\Support\IsiProduk::perSatuan($item);
    $pesan = $item->cara_jual === 'pesan';
    $bisaPesan = $pesan && $item->stok > 0 && $varian->isNotEmpty();
    $ternak = $item->satuan === 'ekor';
    $rute = $ternak ? 'permohonan.bibit.syarat' : 'permohonan.hijauan.syarat';
    $tautAjukan = auth()->check() ? route($rute, ['produk' => $item->id_produk]) : route('masuk');
    $tautChat = auth()->check() ? route('chat.index') : route('masuk');
    $stok = $item->stok.' '.$item->satuan;

    // Stok dan harga selalu dari database; sisanya teks tetap dari wireframe.
    $segar = fn (array $baris) => match ($baris[0]) {
        'Stok' => [$baris[0], $stok],
        'Harga' => [$baris[0], $termurah !== null ? $rp($termurah).$per : '-'],
        default => $baris,
    };
    $strip = array_map($segar, $isi['strip'] ?? ($pesan && ! $isi ? [['Stok', ''], ['Lokasi', 'Baturraden'], ['Harga', '']] : []));
    $kv = array_map($segar, $isi['kv'] ?? [['Kategori', $item->kategori->nama_kategori], ['Stok', ''], ['Lokasi', 'Baturraden']]);
    $tabs = $isi['tabs'] ?? [['ringkasan', 'Ringkasan'], ['foto', 'Foto'], ['penjual', 'Penjual']];
@endphp

@section('hero')
    @if ($foto)
        <style>header.utama.hero { --foto: url('{{ asset('storage/'.$foto->nama_file) }}'); }</style>
    @endif
    <div class="pd-grid">
        <div class="pd-copy">
            <div class="crumb">
                <a href="{{ route('beranda') }}">Beranda</a><span>/</span>
                <a href="{{ route('katalog') }}">Katalog</a><span>/</span>
                <a href="{{ route('katalog', ['kategori' => $item->id_kategori]) }}">{{ $item->kategori->nama_kategori }}</a><span>/</span>
                <b>{{ $item->nama_produk }}</b>
            </div>
            <span class="pd-eyebrow" style="margin-top:14px">{{ $item->kategori->nama_kategori }}</span>
            <h1>{{ $item->nama_produk }}</h1>
            <p class="pd-sub">{{ $isi['sub'] ?? collect([$item->jenis_ras, 'BBPTUHPT Baturraden'])->filter()->implode(' · ') }}</p>
            @if ($pesan)
                <span class="pd-lab">HARGA</span>
                <div class="pd-price">{{ $termurah !== null ? $rp($termurah) : 'Menyusul' }}<small>{{ $per }}</small></div>
            @else
                <span class="pd-lab">CARA MEMBELI</span>
                <div class="pd-how">Lewat permohonan resmi,<br>bukan keranjang</div>
            @endif
            <div class="pd-acts">
                @if ($pesan)
                    <a class="btn btn-khaki" href="{{ auth()->check() ? '#beli' : route('masuk') }}" @auth data-popup="pop-{{ $item->id_produk }}" @endauth>@include('partials.ikon', ['n' => 'keranjang'])Tambah Keranjang</a>
                @else
                    <a class="btn btn-khaki" href="{{ $tautAjukan }}">@include('partials.ikon', ['n' => 'ajukan'])Ajukan Permohonan</a>
                @endif
                <a class="iconbtn wa" href="{{ $tautChat }}" aria-label="Chat admin">@include('partials.ikon', ['n' => 'chat'])</a>
                <button type="button" class="iconbtn" id="simpan" data-id="{{ $item->id_produk }}" aria-label="Simpan" aria-pressed="false">@include('partials.ikon', ['n' => 'simpan'])</button>
                <button type="button" class="iconbtn" id="bagikan" aria-label="Bagikan">@include('partials.ikon', ['n' => 'bagikan'])</button>
            </div>
        </div>
    </div>
@endsection

@section('kelasMain', $strip ? '' : 'tanpa-strip')

@section('isi')
@if ($strip)
    <div class="card strip" style="grid-template-columns:repeat({{ count($strip) }},minmax(0,1fr))">
        @foreach ($strip as [$label, $nilai])
            <div class="cell"><small>{{ $label }}</small><b>{{ $nilai }}</b></div>
        @endforeach
    </div>
@endif

<div class="tabs">
    @foreach ($tabs as [$id, $label])
        <a class="tab {{ $loop->first ? 'on' : '' }}" href="#{{ $id }}">{{ $label }} @if ($id === 'foto')<i>{{ $galeri->count() }}</i>@endif</a>
    @endforeach
</div>

<div class="row">
    <div class="col-main">
        <section class="card pd-card" id="ringkasan">
            <div class="hd"><h3>Deskripsi</h3><span class="tag">Ringkasan</span></div>
            <p>{{ $item->deskripsi ?? '-' }}</p>
            @if (! empty($isi['checks']))
                <div class="checks">
                    @foreach ($isi['checks'] as $c)<div><i>@include('partials.ikon', ['n' => 'cek'])</i>{{ $c }}</div>@endforeach
                </div>
            @endif
            @if (! $pesan && $varian->isNotEmpty())
                @php
                    $pakaiUmur = $varian->contains(fn ($v) => $v->rentang_umur);
                    $pakaiJk = $varian->contains(fn ($v) => $v->jenis_kelamin);
                    $akhiran = $ternak ? '' : '/'.$item->satuan;
                @endphp
                <div class="pinfo">
                    <div class="pinfo-hd"><b>Info harga</b><span class="tag">Tambahan</span></div>
                    <p>{{ $isi['info']['intro'] ?? 'Harga pasti tercantum di kontrak kerja sama setelah permohonan disetujui.' }}</p>
                    <table class="ptbl">
                        @if ($pakaiUmur && $pakaiJk)
                            <thead><tr><th>Umur</th><th>Betina</th><th>Jantan</th></tr></thead>
                            <tbody>
                                @foreach ($varian->groupBy('rentang_umur') as $umur => $grup)
                                    <tr><td>{{ $umur }}</td>
                                        @foreach (['betina', 'jantan'] as $jk)
                                            @php($v = $grup->first(fn ($x) => strtolower($x->jenis_kelamin ?? '') === $jk))
                                            <td>{{ $v ? $rp($harga($v)) : '-' }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        @else
                            <thead><tr><th>{{ $pakaiUmur ? 'Umur' : 'Bentuk' }}</th><th>{{ $pakaiUmur ? 'Betina & jantan' : 'Harga' }}</th></tr></thead>
                            <tbody>
                                @foreach ($varian as $v)
                                    <tr><td>{{ $v->rentang_umur ?: ($v->ukuran ?: 'Harga dasar') }}</td><td>{{ $rp($harga($v)).$akhiran }}</td></tr>
                                @endforeach
                            </tbody>
                        @endif
                    </table>
                    @if (! empty($isi['info']['note']))<small>{{ $isi['info']['note'] }}</small>@endif
                </div>
            @endif
        </section>

        {{-- Teks statis dari wireframe (Rasa / Definisi & Jenis / Panen & Penyimpanan / Alur). --}}
        {!! $isi['bagian'] ?? '' !!}

        <section class="card pd-card" id="foto">
            <div class="hd"><h3>Foto</h3><span class="tag">{{ $galeri->count() }} foto</span></div>
            @if ($galeri->isNotEmpty())
                <div class="g8">
                    @foreach ($galeri as $f)
                        <div class="{{ $loop->first ? 'on' : '' }}" role="button" tabindex="0" aria-label="Foto {{ $loop->iteration }}" data-foto="{{ asset('storage/'.$f->nama_file) }}" style="background-image:url('{{ asset('storage/'.$f->nama_file) }}');background-position:center"></div>
                    @endforeach
                </div>
            @else
                <p>Foto belum tersedia.</p>
            @endif
        </section>
    </div>

    <aside class="side">
        <div class="card pricecard" id="beli">
            @if ($pesan)
                <span class="lab">HARGA</span>
                <div class="p">{{ $termurah !== null ? $rp($termurah) : 'Menyusul' }}<small>{{ $per }}</small></div>
                <div class="sub" style="font-size:13px;margin:0">Belum termasuk ongkos kirim.</div>
                @guest
                    <a class="btn btn-p" href="{{ route('masuk') }}">Masuk untuk memesan</a>
                @else
                    @if ($bisaPesan)
                        <div class="qrow"><b>Jumlah</b><div class="qty"><a href="#beli" data-side="-1" aria-label="Kurangi">−</a><span id="sq">{{ \App\Support\IsiProduk::minimal($item) }}</span><a href="#beli" data-side="1" aria-label="Tambah">+</a></div></div>
                        <a class="btn btn-p" href="#beli" data-popup="pop-{{ $item->id_produk }}">@include('partials.ikon', ['n' => 'keranjang'])Tambah Keranjang</a>
                    @else
                        <p class="sub">Belum bisa dipesan saat ini.</p>
                    @endif
                @endguest
            @else
                <span class="lab">CARA MEMBELI</span>
                <div class="p" style="font-size:24px">Lewat permohonan</div>
                <div class="sub" style="font-size:13px;margin:0;line-height:1.5">Isi form dan unggah persyaratan. Surat balasan paling lambat 5 hari kerja. Info harga ada di bagian Deskripsi.</div>
                <a class="btn btn-p" href="{{ $tautAjukan }}">@include('partials.ikon', ['n' => 'ajukan'])Ajukan Permohonan</a>
            @endif
            @if ($pesan || $ternak)
                <a class="btn btn-wa" href="{{ $tautChat }}">@include('partials.ikon', ['n' => 'chat'])Chat Admin</a>
            @endif
        </div>

        <div class="card seller" id="penjual">
            <h3>Penjual</h3>
            <div class="who"><div class="av">AT</div><div><b>BBPTUHPT</b><span>Admin · balas lewat Chat</span></div></div>
            <div class="sub" style="font-size:13px;margin:0"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px;margin-right:4px"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>07.30 – 16.00 WIB</div>            <a class="btn btn-o btn-s" href="{{ $tautChat }}">@include('partials.ikon', ['n' => 'chat'])Chat Admin</a>
        </div>

        <div class="card kv">
            <h3>Info Utama</h3>
            @foreach ($kv as [$label, $nilai])
                <div><span>{{ $label }}</span><b>{{ $nilai }}</b></div>
            @endforeach
        </div>
    </aside>
</div>

@if ($lainnya->isNotEmpty())
    <section>
        <div class="rel-hd">
            <div><h2 class="h2" style="font-size:24px">Produk Lainnya</h2><p class="sub">Mungkin kamu juga cari.</p></div>
            <a class="more" href="{{ route('katalog') }}">Lihat semua katalog @include('partials.ikon', ['n' => 'panah'])</a>
        </div>
        <div class="pgrid" style="margin-top:20px">
            @foreach ($lainnya as $p)@include('produk.partials.kartu')@endforeach
        </div>
    </section>
@endif

@auth
    @if ($bisaPesan) @include('produk.partials.popup', ['p' => $item]) @endif
    @foreach ($lainnya as $p)
        @if ($p->cara_jual === 'pesan') @include('produk.partials.popup') @endif
    @endforeach
    @include('produk.partials.popup_js')
@endauth

<script>
(function () {
    // Tombol jumlah di kartu harga ikut mengubah jumlah di popup.
    document.querySelectorAll('[data-side]').forEach(function (a) {
        a.onclick = function (e) {
            e.preventDefault();
            var b = document.querySelector('#pop-{{ $item->id_produk }} ' + (a.dataset.side > 0 ? '[data-tambah]' : '[data-kurang]'));
            b.click();
            document.getElementById('sq').textContent = document.querySelector('#pop-{{ $item->id_produk }} [data-qn]').textContent;
        };
    });
    // Klik foto kecil: ganti foto latar di bagian atas.
    document.querySelectorAll('.g8 > [data-foto]').forEach(function (d) {
        d.onclick = function () {
            document.querySelectorAll('.g8 > div').forEach(function (x) { x.classList.remove('on'); });
            d.classList.add('on');
            document.querySelector('header.utama').style.setProperty('--foto', "url('" + d.dataset.foto + "')");
        };
    });
    var simpan = document.getElementById('simpan'), kunci = 'simpan-' + simpan.dataset.id;
    function tanda(v) { simpan.setAttribute('aria-pressed', v); simpan.style.background = v ? '#A8321F' : ''; }
    try { tanda(localStorage.getItem(kunci) === '1'); } catch (e) {}
    simpan.onclick = function () {
        var v = simpan.getAttribute('aria-pressed') !== 'true';
        tanda(v);
        try { localStorage.setItem(kunci, v ? '1' : '0'); } catch (e) {}
    };
    document.getElementById('bagikan').onclick = function () {
        if (navigator.share) { navigator.share({ title: document.title, url: location.href }).catch(function () {}); }
        else if (navigator.clipboard) { navigator.clipboard.writeText(location.href).then(function () { alert('Tautan produk disalin.'); }); }
    };
})();
</script>
@endsection