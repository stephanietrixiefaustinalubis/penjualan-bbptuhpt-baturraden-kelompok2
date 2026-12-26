@php
    $isi = \App\Support\IsiProduk::untuk($p);
    $foto = $p->fotoProduk->first();
    $nama = isset($isi['nama_asli']) && $isi['nama_asli'] === $p->nama_produk ? $isi['nama'] : $p->nama_produk;
    $olahan = $p->cara_jual === 'pesan';
@endphp
<article class="card pcard">
    <a class="pimg {{ $foto ? '' : 'phold' }}" href="{{ route('produk.detail', $p) }}" aria-label="Foto {{ $nama }}"
       @if ($foto) style="background-image:url('{{ asset('storage/'.$foto->nama_file) }}')" @endif>
        <span class="badge light">{{ $isi['badge'] ?? $p->kategori->nama_kategori }}</span>
        @unless ($foto)<span>Belum ada foto</span>@endunless
    </a>
    <div class="pbody">
        <a class="pname" href="{{ route('produk.detail', $p) }}">{{ $nama }}</a>
        @unless ($olahan)<p class="pdesc">{{ $isi['pdesc'] ?? \Illuminate\Support\Str::limit($p->deskripsi, 90) }}</p>@endunless
        @if ($olahan && $p->varianHarga->isNotEmpty())
            <div class="price">Rp {{ number_format((float) $p->varianHarga->min(fn ($v) => $v->harga + $v->tambahan_harga), 0, ',', '.') }}<small>{{ \App\Support\IsiProduk::perSatuan($p) }}</small></div>
        @endif
        @if (! empty($isi['chips']))
            <div class="specs">@foreach ($isi['chips'] as $c)<span class="sp">{!! $c !!}</span>@endforeach</div>
        @endif
        <div class="stock"><i class="dot"></i>Stok {{ $p->stok }} {{ $p->satuan }}</div>
        <div class="prow">
            @if ($olahan)
                <a class="btn btn-o btn-s" href="{{ route('produk.detail', $p) }}">Detail</a>
                @auth
                    <a class="btn btn-p btn-s" href="{{ route('produk.detail', $p) }}" data-popup="pop-{{ $p->id_produk }}">Tambah</a>
                @else
                    <a class="btn btn-p btn-s" href="{{ route('masuk') }}">Tambah</a>
                @endauth
            @else
                <a class="btn btn-p btn-s" href="{{ route('produk.detail', $p) }}">Detail</a>
            @endif
        </div>
    </div>
</article>