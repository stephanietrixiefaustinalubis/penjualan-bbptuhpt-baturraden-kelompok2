@extends('layouts.app')
@section('judul', 'Riwayat Pesanan')
@section('subjudul', 'Semua pesanan produk olahanmu.')
@section('isi')

<div class="card tbl-card">
    @forelse ($items as $p)
        @php($warna = in_array($p->status, ['Selesai', 'Dibayar']) ? 'ok' : (in_array($p->status, ['Ditolak', 'Dibatalkan']) ? 'bad' : 'wait'))
        <div class="rw">
            <span class="ic">📦</span>
            <div class="bd">
                <div class="tp"><b>{{ $p->no_pesanan }}</b><span>·</span><span>Pesanan produk olahan</span></div>
                <div class="nm">{{ $p->itemPesanan->map(fn ($i) => $i->produk->nama_produk.' ×'.$i->jumlah)->implode(', ') }}</div>
            </div>
            <div class="rt">
                <span class="tot">Rp {{ number_format((float) $p->total, 0, ',', '.') }}</span>
                <span class="st-chip {{ $warna }}">{{ $p->status }}</span>
                <a class="btn btn-p btn-s" href="{{ route('pesanan.show', $p) }}">Lihat Status</a>
            </div>
        </div>
    @empty
        <p class="sub">Belum ada pesanan.</p>
    @endforelse
    {{ $items->links('partials.halaman') }}
</div>
@endsection
