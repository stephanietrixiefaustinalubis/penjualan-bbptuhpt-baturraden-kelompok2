@extends('layouts.app')
@section('judul', 'Konfirmasi Pesanan')
@section('subjudul', 'Status konfirmasi pesananmu dari admin: diproses, disetujui, atau ditolak.')
@section('isi')
@php
    $rp = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.');
    $status = $item->status;
    $disetujui = in_array($status, ['Disetujui', 'Dibayar', 'Disiapkan', 'Dikirim', 'Selesai'], true);
    $antar = $item->metode_pengiriman === 'ekspedisi';
    $lanjut = ['Dibayar' => 'Pembayaran diterima', 'Disiapkan' => 'Pesanan sedang disiapkan', 'Dikirim' => 'Pesanan sedang dikirim', 'Selesai' => 'Pesanan selesai'];
    $isi = $item->itemPesanan->map(fn ($i) => $i->produk->nama_produk.' ×'.$i->jumlah)->implode(', ');
@endphp

<div class="card tbl-card">
    <div class="chips"><a class="chip on" href="{{ route('pesanan.index') }}">Pesanan Produk Olahan</a></div>
    <div class="cur-head">
        <div>
            <div class="sub">Pesananmu · {{ $isi }}</div>
            <h2 class="h2" style="margin:0">{{ $item->no_pesanan }}</h2>
            <div class="sub">Total {{ $rp($item->total) }} · Status {{ $status }}</div>
        </div>
        <div class="btns">
            @if ($status === 'Disetujui')
                <a class="btn btn-p btn-s" href="{{ route('pembayaran.show', $item) }}">Lanjut ke Pembayaran</a>
            @elseif ($status === 'Ditolak')
                <a class="btn btn-p btn-s" href="{{ route('katalog') }}">Pesan Ulang</a>
            @elseif ($status === 'Diproses')
                <a class="btn btn-p btn-s" href="{{ route('pesanan.show', $item) }}">Lihat Status Terbaru</a>
            @endif
            <a class="btn btn-wa btn-s" href="{{ route('chat.index') }}">Chat Admin</a>
            @if ($bolehBatal)
                @include('pesanan.partials.batal')
            @endif
        </div>
    </div>

    @if ($status === 'Dibatalkan')
        <div class="note">Pesanan ini dibatalkan.</div>
    @else
        <div class="track">
            <div class="ts {{ $status === 'Diproses' ? 'cur' : 'done' }}">
                <span class="c">@if ($status === 'Diproses') <i></i> @else ✓ @endif</span><b>Diproses</b>
                @if ($status === 'Diproses')<small>Admin mengecek stok dan ongkir</small>@endif
            </div>
            <div class="ts {{ $disetujui ? 'cur' : '' }}">
                <span class="c">@if ($disetujui) <i></i> @endif</span><b>Disetujui</b>
                @if ($disetujui)<small>{{ $lanjut[$status] ?? 'Lanjutkan ke pembayaran' }}</small>@endif
            </div>
            <div class="ts {{ $status === 'Ditolak' ? 'cur bad' : '' }}">
                <span class="c">@if ($status === 'Ditolak') ✕ @endif</span><b>Ditolak</b>
            </div>
        </div>
    @endif
</div>

@if ($status === 'Ditolak')
    <div class="card form">
        <h3>Alasan penolakan</h3>
        <div class="note">{{ $item->alasan_penolakan }}</div>
    </div>
@elseif ($status !== 'Dibatalkan')
    <div class="card form">
        <h3>Pembayaran</h3>
        <p class="sub">{{ $disetujui ? 'Transfer atau COD.' : 'Tersedia setelah pesanan disetujui. Transfer atau COD.' }}</p>
        @php($tujuan = $status === 'Disetujui' ? route('pembayaran.show', $item) : null)
        <div class="opts {{ $disetujui ? '' : 'mati' }}">
            <a class="opt" @if ($tujuan) href="{{ $tujuan }}" @endif><span><b>Transfer</b><small>Transfer bank, lalu unggah bukti pembayaran</small></span></a>
            <a class="opt" @if ($tujuan) href="{{ $tujuan }}" @endif><span><b>COD (bayar tunai)</b><small>Tunai saat pick up atau saat pesanan diterima</small></span></a>
        </div>
    </div>

    <div class="card form">
        <h3>Pengiriman</h3>
        <p class="sub">Sesuai pilihanmu saat checkout.</p>
        <div class="opts {{ $disetujui ? '' : 'mati' }}">
            <div class="opt {{ $antar ? 'on' : '' }}"><span><b>Pesan antar</b><small>Dikirim ke alamatmu, ongkir dihitung admin</small></span></div>
            <div class="opt {{ $antar ? '' : 'on' }}"><span><b>Pickup / ambil di tempat</b><small>Ambil di BBPTUHPT Baturraden, 08.00–15.30</small></span></div>
        </div>
    </div>

    @if ($disetujui)
        <div class="card form">
            <h3>{{ $antar ? 'Pengiriman ke alamatmu' : 'Pick Up di BBPTUHPT Baturraden' }}</h3>
            <dl class="rinci">
                @if ($antar)
                    <dt>Alamat tujuan</dt><dd>{{ $item->alamat_kirim }}</dd>
                    @if ($item->ekspedisi)<dt>Kurir</dt><dd>{{ $item->ekspedisi->kurir }} {{ $item->ekspedisi->layanan }}</dd>@endif
                    <dt>Ongkos kirim</dt><dd>{{ $rp($item->ongkos_kirim) }}</dd>
                @else
                    <dt>Lokasi</dt><dd>Jl. Peternakan No. 1, Baturraden</dd>
                    <dt>Jam pengambilan</dt><dd>08.00–15.30 WIB</dd>
                    <dt>Yang dibawa</dt><dd>KTP asli dan nomor pesanan {{ $item->no_pesanan }}</dd>
                @endif
            </dl>
            @if ($item->no_resi)<p>No. resi: <b>{{ $item->no_resi }}</b></p>@endif
            @if ($item->no_antrean)<p>No. antrean: <b>{{ $item->no_antrean }}</b></p>@endif
            @if ($item->estimasi_tanggal)<p>Estimasi {{ $item->jenis_estimasi }}: {{ $item->estimasi_tanggal->format('d M Y') }}</p>@endif
        </div>
    @endif
@endif

<div class="card form">
    <h3>Isi pesanan</h3>
    @foreach ($item->itemPesanan as $i)
        <div class="sum"><span>{{ $i->produk->nama_produk }} {{ collect([$i->ukuran, $i->rasa])->filter()->implode(' · ') }} ×{{ $i->jumlah }}</span><b>{{ $rp($i->subtotal) }}</b></div>
    @endforeach
    @if ($item->ekspedisi)
        <div class="sum"><span>Ongkir {{ $item->ekspedisi->kurir }} {{ $item->ekspedisi->layanan }}</span><b>{{ $rp($item->ongkos_kirim) }}</b></div>
    @endif
    <div class="sum total"><span>Total</span><b>{{ $rp($item->total) }}</b></div>
</div>
@endsection
