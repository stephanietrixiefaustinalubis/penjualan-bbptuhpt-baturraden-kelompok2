@extends('layouts.app')
@section('judul', 'Status Pesanan')
@section('subjudul', $item->no_pesanan)
@section('isi')
@php
    $rp = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.');
    $tahap = ['Diproses', 'Disetujui', 'Dibayar', 'Disiapkan', 'Dikirim', 'Selesai'];
    $posisi = array_search($item->status, $tahap, true);
@endphp
<div class="row">
    <div class="col-main" style="display:flex;flex-direction:column;gap:20px">
        <div class="card" style="padding:24px">
            <h3>Status: <span class="badge">{{ $item->status }}</span></h3>
            @if ($posisi === false)
                <div class="note bad">{{ $item->status === 'Ditolak' ? 'Ditolak: '.$item->alasan_penolakan : 'Pesanan ini dibatalkan.' }}</div>
            @else
                <div class="chips">
                    @foreach ($tahap as $n => $nama)
                        <span class="chip {{ $n <= $posisi ? 'on' : '' }}">{{ $nama }}</span>
                    @endforeach
                </div>
            @endif
            @if ($item->no_resi)<p>No. resi: <b>{{ $item->no_resi }}</b></p>@endif
            @if ($item->no_antrean)<p>No. antrean: <b>{{ $item->no_antrean }}</b></p>@endif
            @if ($item->estimasi_tanggal)<p>Estimasi {{ $item->jenis_estimasi }}: {{ $item->estimasi_tanggal->format('d M Y') }}</p>@endif
        </div>
        <div class="card" style="padding:24px">
            <h3>Isi pesanan</h3>
            @foreach ($item->itemPesanan as $i)
                <div class="sum"><span>{{ $i->produk->nama_produk }} {{ collect([$i->ukuran, $i->rasa])->filter()->implode(' · ') }} ×{{ $i->jumlah }}</span><b>{{ $rp($i->subtotal) }}</b></div>
            @endforeach
            @if ($item->ekspedisi)
                <div class="sum"><span>Ongkir {{ $item->ekspedisi->kurir }} {{ $item->ekspedisi->layanan }}</span><b>{{ $rp($item->ongkos_kirim) }}</b></div>
            @endif
            <div class="sum total"><span>Total</span><b>{{ $rp($item->total) }}</b></div>
        </div>
    </div>
    <aside class="card col-side">
        @if ($item->status === 'Disetujui')
            <a class="btn btn-p" href="{{ route('pembayaran.show', $item) }}">Lanjut ke Pembayaran</a>
        @endif
        <a class="btn btn-o" href="{{ route('chat.index') }}">Chat Admin</a>
        @if ($bolehBatal)
            @include('pesanan.partials.batal')
        @endif
    </aside>
</div>
@endsection