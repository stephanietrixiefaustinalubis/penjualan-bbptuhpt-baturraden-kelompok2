@extends('layouts.app')
@section('judul', 'Riwayat Pesanan')
@section('subjudul', 'Semua pesanan produk olahanmu.')
@section('isi')
@forelse ($items as $p)
    <div class="card item">
        <div class="info">
            <b class="nm">{{ $p->no_pesanan }}</b>
            <span class="sub">{{ $p->itemPesanan->map(fn ($i) => $i->produk->nama_produk.' ×'.$i->jumlah)->implode(', ') }}</span>
            <span class="price">Rp {{ number_format((float) $p->total, 0, ',', '.') }}</span>
        </div>
        <span class="badge">{{ $p->status }}</span>
        <a class="btn btn-o btn-s" href="{{ route('pesanan.show', $p) }}">Detail</a>
    </div>
@empty
    <div class="card" style="padding:24px"><p>Belum ada pesanan.</p></div>
@endforelse
{{ $items->links() }}
@endsection