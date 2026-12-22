@extends('layouts.admin')

@section('judul', 'Ringkasan')

@section('isi')
<h1>Dashboard</h1>
<p class="sub">Hari ini, {{ $tanggal }}. Ini yang perlu kamu kerjakan.</p>

<div style="display:grid; grid-template-columns:repeat(4, 1fr); gap:12px; margin-bottom:20px">
    <div class="kartu">
        <strong>{{ $pesananPerluValidasi->count() }}</strong> Pesanan perlu divalidasi
        <br><small>{{ $pesananPerluValidasi->take(3)->pluck('no_pesanan')->implode(', ') }}</small>
    </div>
    <div class="kartu">
        <strong>{{ $buktiBelumDiverifikasi->count() }}</strong> Bukti bayar belum diverifikasi
        <br><small>{{ $buktiBelumDiverifikasi->take(3)->pluck('kode_transaksi')->implode(', ') }}</small>
    </div>
    <div class="kartu">
        <strong>{{ $permohonanAktif }}</strong> Permohonan bibit aktif
        <br><small>{{ $perluSuratBalasan->count() }} perlu surat balasan</small>
    </div>
    <div class="kartu">
        <strong>{{ $stokMenipis->count() }}</strong> Stok menipis (≤ {{ $stokMaks }})
        <br><small>{{ $stokMenipis->take(3)->pluck('nama_produk')->implode(', ') }}</small>
    </div>
    <div class="kartu">
        <strong>{{ $chatBelumDibalas }}</strong> Chat belum dibalas
    </div>
    <div class="kartu">
        <strong>Rp {{ number_format($penjualanBulanIni, 0, ',', '.') }}</strong> Penjualan {{ $namaBulan }} (lunas)
    </div>
    <div class="kartu">
        <strong>{{ $pelangganTerdaftar }}</strong> Pelanggan terdaftar
    </div>
    <div class="kartu">
        <strong>{{ $produkAktif }}</strong> Produk aktif
    </div>
</div>

<h2>Perlu tindakan <small>({{ $tugas->count() }} tugas)</small></h2>
<table>
    <tbody>
        @forelse ($tugas as $t)
            <tr>
                <td><strong>{{ $t['judul'] }}</strong></td>
                <td>{{ $t['detail'] }}</td>
                <td>{{ $t['info'] }}</td>
                <td><a href="{{ $t['url'] }}">Buka</a></td>
            </tr>
        @empty
            <tr><td colspan="4">Tidak ada yang perlu ditindaklanjuti.</td></tr>
        @endforelse
    </tbody>
</table>

<h2>Transaksi terbaru <a href="{{ route('admin.transaksi.index') }}"><small>Lihat semua</small></a></h2>
<table>
    <thead>
        <tr><th>Kode</th><th>Pelanggan</th><th>Jumlah</th><th>Status</th></tr>
    </thead>
    <tbody>
        @forelse ($transaksiTerbaru as $t)
            <tr>
                <td>{{ $t->kode_transaksi }} <small>{{ $t->waktu }}</small></td>
                <td>{{ $t->nama_lengkap ?? '-' }}</td>
                <td>Rp {{ number_format((float) $t->jumlah, 0, ',', '.') }}</td>
                <td>{{ $t->status }}</td>
            </tr>
        @empty
            <tr><td colspan="4">Belum ada transaksi.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection