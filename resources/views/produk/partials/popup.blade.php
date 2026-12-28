{{-- Popup "pilih varian" (wireframe 02-katalog-pilih). --}}
@php
    $foto = $p->fotoProduk->first();
    $min = \App\Support\IsiProduk::minimal($p);
    $daftar = $p->varianHarga->map(fn ($v) => ['u' => $v->ukuran ?? '', 'r' => $v->rasa ?? '', 'h' => (float) ($v->harga + $v->tambahan_harga)])->values();
@endphp
<div class="ov" id="pop-{{ $p->id_produk }}" data-varian='@json($daftar)' data-min="{{ $min }}" data-satuan="{{ $p->satuan }}">
    <form class="sheet" method="POST" action="{{ route('keranjang.store') }}" role="dialog" aria-label="Pilih varian {{ $p->nama_produk }}">
        @csrf
        <input type="hidden" name="id_produk" value="{{ $p->id_produk }}">
        <input type="hidden" name="ukuran">
        <input type="hidden" name="rasa">
        <input type="hidden" name="jumlah" value="{{ $min }}">
        <div class="sh-top">
            <div class="th" @if ($foto) style="background-image:url('{{ asset('storage/'.$foto->nama_file) }}')" @endif></div>
            <div>
                <div class="pr"><span data-harga></span><small>/{{ $p->satuan }}</small></div>
                <div class="st">Stok: {{ $p->stok }} {{ $p->satuan }}</div>
                <span class="tag">{{ $p->nama_produk }}</span>
            </div>
            <button type="button" class="x" data-tutup aria-label="Tutup">×</button>
        </div>
        @foreach (['u' => 'Ukuran '.$p->satuan, 'r' => 'Rasa'] as $kunci => $judul)
            @php($pilihan = $daftar->pluck($kunci)->filter()->unique()->values())
            @if ($pilihan->isNotEmpty())
                <div class="sh-sec">
                    <h4>{{ $judul }}<span></span></h4>
                    <div class="vc-row">
                        @foreach ($pilihan as $i => $nilai)
                            <button type="button" class="vc {{ $i ? '' : 'on' }}" data-g="{{ $kunci }}" data-v="{{ $nilai }}">{{ $nilai }}</button>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
        <div class="sh-sec">
            <div class="sh-qty">
                <h4 style="margin:0">Jumlah</h4>
                <div class="q"><button type="button" data-kurang aria-label="Kurangi">−</button><span data-qn>{{ $min }}</span><button type="button" data-tambah aria-label="Tambah">+</button></div>
            </div>
            @if ($min > 1)<p class="sh-note">Minimal order {{ $min }} {{ $p->satuan }}.</p>@endif
        </div>
        <div class="sh-sum" data-ringkas></div>
        <div class="sh-act">
            <a class="wa" href="{{ route('chat.index') }}">Chat Admin</a>
            <button class="go" type="submit">Masukkan Keranjang</button>
        </div>
    </form>
</div>