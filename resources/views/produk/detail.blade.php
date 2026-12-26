@extends('layouts.app')

@section('judul', $item->nama_produk)

@php
    $foto = $item->fotoProduk->first();
    $varian = $item->varianHarga;
    $rp = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.');
    $label = fn ($v) => collect([$v->ukuran, $v->rasa, $v->jenis_kelamin, $v->rentang_umur, $v->rentang_berat])->filter()->implode(' · ') ?: 'Harga dasar';
    $termurah = $varian->isNotEmpty() ? $varian->map(fn ($v) => $v->harga + $v->tambahan_harga)->min() : null;
    $pesan = $item->cara_jual === 'pesan';
    $bisaPesan = $pesan && \Illuminate\Support\Facades\Route::has('keranjang.store') && $item->stok > 0 && $varian->isNotEmpty();
    $rute = $item->satuan === 'ekor' ? 'permohonan.bibit.syarat' : 'permohonan.hijauan.syarat';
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
                <b>{{ $item->nama_produk }}</b>
            </div>
            <span class="pd-eyebrow" style="margin-top:14px">{{ $item->kategori->nama_kategori }}</span>
            <h1>{{ $item->nama_produk }}</h1>
            <p class="pd-sub">{{ collect([$item->jenis_ras, 'BBPTUHPT Baturraden'])->filter()->implode(' · ') }}</p>
            @if ($pesan)
                <span class="pd-lab">HARGA</span>
                <div class="pd-price">{{ $termurah !== null ? $rp($termurah) : 'Menyusul' }}<small>/{{ $item->satuan }}</small></div>
            @else
                <span class="pd-lab">CARA MEMBELI</span>
                <div class="pd-how">Lewat permohonan resmi,<br>bukan keranjang</div>
            @endif
            <div class="pd-acts"><a class="btn btn-khaki" href="#beli">{{ $pesan ? 'Tambah Keranjang' : 'Ajukan Permohonan' }}</a></div>
        </div>
    </div>
@endsection

@section('isi')
<div class="card strip">
    <div class="cell"><small>Stok</small><b>{{ $item->stok }} {{ $item->satuan }}</b></div>
    <div class="cell"><small>Satuan</small><b>{{ $item->satuan }}</b></div>
    <div class="cell"><small>Cara beli</small><b>{{ $pesan ? 'Keranjang' : 'Permohonan' }}</b></div>
    <div class="cell"><small>Lokasi</small><b>Baturraden</b></div>
    <div class="cell"><small>Harga mulai</small><b>{{ $termurah !== null ? $rp($termurah) : '-' }}</b></div>
</div>

<div class="tabs">
    <a class="tab on" href="#ringkasan">Ringkasan</a>
    <a class="tab" href="#harga">Harga</a>
    <a class="tab" href="#foto">Foto <i>{{ $item->fotoProduk->count() }}</i></a>
</div>

<div class="row">
    <div class="col-main">
        <section class="card pd-card" id="ringkasan">
            <div class="hd"><h3>Deskripsi</h3><span class="tag">Ringkasan</span></div>
            <p>{{ $item->deskripsi ?? '-' }}</p>
            @if ($item->jenis_ras)<p><b>Ras:</b> {{ $item->jenis_ras }}</p>@endif
        </section>

        <section class="card pd-card" id="harga">
            <div class="hd"><h3>Harga</h3><span class="tag">Per {{ $item->satuan }}</span></div>
            @if ($varian->isNotEmpty())
                <table class="tbl ptbl">
                    <thead><tr><th>Pilihan</th><th>Harga</th></tr></thead>
                    <tbody>
                        @foreach ($varian as $v)
                            <tr><td>{{ $label($v) }}</td><td>{{ $rp($v->harga + $v->tambahan_harga) }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>Harga belum diatur.</p>
            @endif
        </section>

        <section class="card pd-card" id="foto">
            <div class="hd"><h3>Foto</h3><span class="tag">{{ $item->fotoProduk->count() }} foto</span></div>
            @if ($foto)
                <div class="g8">
                    @foreach ($item->fotoProduk as $f)
                        <a href="{{ asset('storage/'.$f->nama_file) }}" target="_blank" rel="noopener"><img src="{{ asset('storage/'.$f->nama_file) }}" alt="{{ $item->nama_produk }}"></a>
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
                <div class="p">{{ $termurah !== null ? $rp($termurah) : 'Menyusul' }}<small>/{{ $item->satuan }}</small></div>
                <div class="sub" style="font-size:13px;margin:0">Belum termasuk ongkos kirim.</div>
                @guest
                    <a class="btn btn-p" href="{{ route('masuk') }}">Masuk untuk memesan</a>
                @else
                    @if ($bisaPesan)
                        <form method="POST" action="{{ route('keranjang.store') }}" style="display:flex;flex-direction:column;gap:12px;margin:0">
                            @csrf
                            <input type="hidden" name="id_produk" value="{{ $item->id_produk }}">
                            <div class="fld">
                                <label for="varian">Varian</label>
                                {{-- Satu pilihan mengisi dua field tersembunyi: ukuran dan rasa. --}}
                                <select id="varian" class="input">
                                    @foreach ($varian as $v)
                                        <option data-ukuran="{{ $v->ukuran }}" data-rasa="{{ $v->rasa }}">
                                            {{ collect([$v->ukuran, $v->rasa])->filter()->implode(' · ') ?: 'Standar' }} - {{ $rp($v->harga + $v->tambahan_harga) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <input type="hidden" name="ukuran" id="ukuran" value="{{ $varian->first()->ukuran }}">
                            <input type="hidden" name="rasa" id="rasa" value="{{ $varian->first()->rasa }}">
                            <div class="fld">
                                <label for="jumlah">Jumlah</label>
                                <input id="jumlah" class="input" type="number" name="jumlah" value="1" min="1" max="{{ $item->stok }}">
                            </div>
                            <button type="submit" class="btn btn-p">Tambah Keranjang</button>
                        </form>
                        <script>
                            document.getElementById('varian').addEventListener('change', function () {
                                var o = this.options[this.selectedIndex];
                                document.getElementById('ukuran').value = o.dataset.ukuran;
                                document.getElementById('rasa').value = o.dataset.rasa;
                            });
                        </script>
                    @else
                        <p class="sub">Belum bisa dipesan saat ini.</p>
                    @endif
                @endguest
            @else
                <span class="lab">PERMOHONAN</span>
                <div class="sub" style="font-size:13px;margin:0">Harga pasti tercantum di kontrak setelah permohonan disetujui.</div>
                @guest
                    <a class="btn btn-p" href="{{ route('masuk') }}">Masuk untuk mengajukan</a>
                @else
                    @if (\Illuminate\Support\Facades\Route::has($rute))
                        <a class="btn btn-p" href="{{ route($rute, ['produk' => $item->id_produk]) }}">Ajukan Permohonan</a>
                    @endif
                @endguest
            @endif
            @auth
                <a class="btn btn-wa" href="{{ route('chat.index') }}">Chat Admin</a>
            @endauth
        </div>

        <div class="card kv">
            <h3>Info Utama</h3>
            <div><span>Kategori</span><b>{{ $item->kategori->nama_kategori }}</b></div>
            @if ($item->jenis_ras)<div><span>Jenis/ras</span><b>{{ $item->jenis_ras }}</b></div>@endif
            <div><span>Stok</span><b>{{ $item->stok }} {{ $item->satuan }}</b></div>
            <div><span>Lokasi</span><b>Baturraden</b></div>
        </div>
    </aside>
</div>
@endsection
