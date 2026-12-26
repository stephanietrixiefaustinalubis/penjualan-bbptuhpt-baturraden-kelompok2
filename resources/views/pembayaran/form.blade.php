@extends('layouts.app')
@section('judul', 'Pembayaran')
@section('subjudul', 'Pesanan '.$item->no_pesanan.' sudah disetujui admin.')
@section('isi')
@include('partials.tahapan', ['aktif' => 4])
@php($rp = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.'))
<div class="row">
    <form method="POST" action="{{ route('pembayaran.store', $item) }}" enctype="multipart/form-data" class="col-main card form">
        @csrf
        @if ($ditolak)<div class="note bad">Bukti sebelumnya ditolak: {{ $ditolak->keterangan }}</div>@endif
        @if ($item->batas_bayar)<div class="note">Bayar sebelum {{ $item->batas_bayar->format('d M Y, H.i') }}.</div>@endif
        <label class="opt"><input type="radio" name="metode" value="transfer" checked>
            <span><b>Transfer bank</b><small>Bank BCA</small></span></label>
        <div class="note g rek"><span>Nomor rekening Bank BCA<br><span class="code">123 456 7890</span><br>a.n. BBPTUHPT Baturraden</span></div>
        <label class="opt"><input type="radio" name="metode" value="cod">
            <span><b>COD</b><small>Tunai saat pesanan diambil atau diterima.</small></span></label>
        <div class="fld">
            <label for="file_bukti">Bukti transfer (JPG, PNG, atau PDF, maksimal 2 MB). Tidak perlu untuk COD.</label>
            <input class="input" type="file" id="file_bukti" name="file_bukti" accept=".jpg,.jpeg,.png,.pdf">
        </div>
        <button class="btn btn-p" type="submit">Kirim Pembayaran</button>
    </form>
    <aside class="card col-side">
        <h3 class="h2" style="font-size:20px">Rincian</h3>
        @foreach ($item->itemPesanan as $i)
            <div class="sum"><span>{{ $i->produk->nama_produk }} ×{{ $i->jumlah }}</span><b>{{ $rp($i->subtotal) }}</b></div>
        @endforeach
        <div class="sum"><span>Ongkos kirim</span><b>{{ $rp($item->ongkos_kirim) }}</b></div>
        <div class="sum total"><span>Total bayar</span><b>{{ $rp($item->total) }}</b></div>
    </aside>
</div>
@endsection