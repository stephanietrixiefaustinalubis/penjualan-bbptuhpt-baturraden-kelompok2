@extends('layouts.app')
@section('judul', 'Riwayat Pesanan')
@section('subjudul', 'Semua pesanan produk olahan serta permohonan bibit dan hijauan milikmu, dari yang terbaru.')
@section('isi')

<div class="card tbl-card">
    <div class="chips" style="margin-bottom:6px">
        <a class="chip {{ $jenis ? '' : 'on' }}" href="{{ route('pesanan.index') }}">Semua <small>({{ $jumlah['pesanan'] + $jumlah['permohonan'] }})</small></a>
        <a class="chip {{ $jenis === 'pesanan' ? 'on' : '' }}" href="{{ route('pesanan.index', ['jenis' => 'pesanan']) }}">Pesanan Produk Olahan <small>({{ $jumlah['pesanan'] }})</small></a>
        <a class="chip {{ $jenis === 'permohonan' ? 'on' : '' }}" href="{{ route('pesanan.index', ['jenis' => 'permohonan']) }}">Permohonan Bibit &amp; Hijauan <small>({{ $jumlah['permohonan'] }})</small></a>
    </div>
    @forelse ($items as $p)
        @if ($p instanceof \App\Models\Pesanan)
            @php
                $warna = $p->status === 'Selesai' || $p->status === 'Dibayar' ? 'ok' : (in_array($p->status, ['Ditolak', 'Dibatalkan']) ? 'bad' : 'wait');
                $catatan = match ($p->status) {
                    'Diproses' => 'Admin mengecek stok dan ongkir',
                    'Disetujui' => 'Pilih pembayaran dan pengiriman',
                    'Ditolak' => $p->alasan_penolakan,
                    default => $p->metode_pengiriman === 'ambil_sendiri' ? 'Diambil sendiri di BBPTUHPT' : 'Dikirim ke alamatmu',
                };
                $selesai = in_array($p->status, ['Selesai', 'Dibatalkan', 'Ditolak']);
            @endphp
            <div class="rw ord">
                <span class="ic">@include('partials.ikon', ['n' => 'rw_ord'])</span>
                <div class="bd">
                    <div class="tp"><b>#{{ $p->no_pesanan }}</b><span>·</span><span>Pesanan produk olahan</span>@if ($p->tanggal_pesan)<span>·</span><span>{{ $p->tanggal_pesan->translatedFormat('j M Y') }}</span>@endif</div>
                    <div class="nm">{{ $p->itemPesanan->map(fn ($i) => $i->produk->nama_produk.' ×'.$i->jumlah)->implode(', ') }}</div>
                    <div class="nt">{{ $catatan }}</div>
                </div>
                <div class="rt">
                    <span class="tot">Rp {{ number_format((float) $p->total, 0, ',', '.') }}</span>
                    <span class="st-chip {{ $warna }}">{{ $p->status }}</span>
                    @if ($selesai)
                        <a class="btn btn-o btn-s" href="{{ route('katalog') }}">Pesan Lagi</a>
                    @else
                        <a class="btn btn-p btn-s" href="{{ route('pesanan.show', $p) }}">Lihat Status</a>
                    @endif
                </div>
            </div>
        @else
            @php
                $s = $p->status->value;
                $warna = $s === 'selesai' ? 'ok' : (in_array($s, ['ditolak', 'dibatalkan']) ? 'bad' : 'wait');
                $label = $s === 'diproses' ? 'Menunggu surat balasan' : $p->status->label();
                $catatan = $s === 'diproses' && $p->batas_surat_balasan ? 'Surat balasan paling lambat '.$p->batas_surat_balasan->translatedFormat('D, j M') : 'Permohonan '.strtolower($p->status->label());
            @endphp
            <div class="rw pmh">
                <span class="ic">@include('partials.ikon', ['n' => 'rw_pmh'])</span>
                <div class="bd">
                    <div class="tp"><b>#{{ $p->no_permohonan }}</b><span>·</span><span>Permohonan {{ $p->jenis }}</span>@if ($p->tanggal_kirim)<span>·</span><span>{{ $p->tanggal_kirim->translatedFormat('j M Y') }}</span>@endif</div>
                    <div class="nm">{{ $p->ringkasan }}</div>
                    <div class="nt">{{ $catatan }}</div>
                </div>
                <div class="rt">
                    <span class="st-chip {{ $warna }}">{{ $label }}</span>
                    <a class="btn {{ in_array($s, ['diproses', 'disetujui']) ? 'btn-p' : 'btn-o' }} btn-s" href="{{ route('permohonan.show', $p) }}">{{ ['ditolak' => 'Ajukan Ulang', 'selesai' => 'Ajukan Lagi'][$s] ?? 'Lihat Status' }}</a>
                </div>
            </div>
        @endif
    @empty
        <p class="sub">Belum ada pesanan.</p>
    @endforelse
    {{ $items->links('partials.halaman') }}
</div>
@endsection