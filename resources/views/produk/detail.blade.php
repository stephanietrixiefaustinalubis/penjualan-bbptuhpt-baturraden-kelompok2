@extends('layouts.app')

@section('judul', $item->nama_produk)
@section('subjudul', $item->kategori->nama_kategori)

@section('isi')
@php
    $foto = $item->fotoProduk->first();
    $varian = $item->varianHarga;
    $rp = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.');
@endphp
<div class="row">
    <div class="col-main" style="display:flex;flex-direction:column;gap:20px">
        <div class="card" style="padding:24px">
            @if ($foto)
                <img src="{{ asset('storage/'.$foto->nama_file) }}" alt="{{ $item->nama_produk }}" style="width:100%;border-radius:14px">
            @else
                <p class="sub">Foto belum tersedia.</p>
            @endif
            @if ($item->fotoProduk->count() > 1)
                <div style="display:flex;gap:10px;margin-top:10px;flex-wrap:wrap">
                    @foreach ($item->fotoProduk->skip(1) as $f)
                        <img src="{{ asset('storage/'.$f->nama_file) }}" alt="{{ $item->nama_produk }}" style="width:90px;height:70px;object-fit:cover;border-radius:10px">
                    @endforeach
                </div>
            @endif
        </div>

        <div class="card" style="padding:24px">
            <h3>Deskripsi</h3>
            <p>{{ $item->deskripsi ?? '-' }}</p>
            @if ($item->jenis_ras)<p><b>Ras:</b> {{ $item->jenis_ras }}</p>@endif
        </div>

        <div class="card" style="padding:24px">
            <h3>Harga</h3>
            @forelse ($varian as $v)
                <div class="sum">
                    <span>{{ collect([$v->ukuran, $v->rasa, $v->jenis_kelamin, $v->rentang_umur, $v->rentang_berat])->filter()->implode(' · ') ?: 'Harga dasar' }}</span>
                    <b>{{ $rp($v->harga + $v->tambahan_harga) }}</b>
                </div>
            @empty
                <p class="sub">Harga belum diatur.</p>
            @endforelse
        </div>
    </div>

    <aside class="card col-side">
        <div class="stock"><i class="dot"></i>Stok {{ $item->stok }} {{ $item->satuan }}</div>

        @if ($item->cara_jual === 'pesan')
            @guest
                <a class="btn btn-p" href="{{ route('masuk') }}">Masuk untuk memesan</a>
            @else
                @if (\Illuminate\Support\Facades\Route::has('keranjang.store') && $item->stok > 0 && $varian->isNotEmpty())
                    <form method="POST" action="{{ route('keranjang.store') }}" style="display:flex;flex-direction:column;gap:12px">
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
            @php($rute = $item->satuan === 'ekor' ? 'permohonan.bibit.syarat' : 'permohonan.hijauan.syarat')
            @guest
                <a class="btn btn-p" href="{{ route('masuk') }}">Masuk untuk mengajukan</a>
            @else
                @if (\Illuminate\Support\Facades\Route::has($rute))
                    <a class="btn btn-p" href="{{ route($rute, ['produk' => $item->id_produk]) }}">Ajukan Permohonan</a>
                @endif
            @endguest
        @endif

        @auth
            <a class="btn btn-o" href="{{ route('chat.index') }}">Chat Admin</a>
        @endauth
    </aside>
</div>
@endsection