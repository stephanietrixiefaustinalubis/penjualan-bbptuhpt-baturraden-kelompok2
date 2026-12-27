@extends('layouts.admin')

@section('judul', 'Ringkasan')

@section('isi')
<div class="hd">
    <div>
        <h1 class="t">Dashboard</h1>
        <p>Hari ini, {{ $tanggal }}. Ini yang perlu kamu kerjakan.</p>
    </div>
</div>

<div class="grid g4" style="margin-bottom:16px">
    <a class="stat warn" href="{{ route('admin.pesanan.index') }}">
        <b>{{ $pesananPerluValidasi->count() }}</b>
        <span>Pesanan perlu divalidasi</span>
        <small>{{ $pesananPerluValidasi->take(3)->pluck('no_pesanan')->implode(', ') }}</small>
    </a>
    <a class="stat warn" href="{{ route('admin.transaksi.index') }}">
        <b>{{ $buktiBelumDiverifikasi->count() }}</b>
        <span>Bukti bayar belum diverifikasi</span>
        <small>{{ $buktiBelumDiverifikasi->take(3)->pluck('kode_transaksi')->implode(', ') }}</small>
    </a>
    <a class="stat" href="{{ route('admin.permohonan.index') }}">
        <b>{{ $permohonanAktif }}</b>
        <span>Permohonan bibit aktif</span>
        <small>{{ $perluSuratBalasan->count() }} perlu surat balasan</small>
    </a>
    <a class="stat" href="{{ route('admin.stok.index') }}">
        <b>{{ $stokMenipis->count() }}</b>
        <span>Stok menipis (≤ {{ $stokMaks }})</span>
        <small>{{ $stokMenipis->take(3)->pluck('nama_produk')->implode(', ') }}</small>
    </a>
</div>

<div class="grid g4" style="margin-bottom:20px">
    <a class="stat warn" href="{{ route('admin.chat.index') }}">
        <b>{{ $chatBelumDibalas }}</b>
        <span>Chat belum dibalas</span>
    </a>
    <a class="stat" href="{{ route('admin.transaksi.index') }}">
        <b>Rp {{ number_format($penjualanBulanIni, 0, ',', '.') }}</b>
        <span>Penjualan {{ $namaBulan }} (lunas)</span>
    </a>
    <a class="stat" href="{{ route('admin.pelanggan.index') }}">
        <b>{{ $pelangganTerdaftar }}</b>
        <span>Pelanggan terdaftar</span>
    </a>
    <a class="stat" href="{{ route('admin.produk.index') }}">
        <b>{{ $produkAktif }}</b>
        <span>Produk aktif</span>
    </a>
</div>

<div class="card">
    <div class="ch">
        <h2>Perlu tindakan</h2>
        <span class="pill wait">{{ $tugas->count() }} tugas</span>
    </div>
    <div class="tblw">
        <table class="tbl">
            <tbody>
                @forelse ($tugas as $t)
                    <tr>
                        <td><span class="pill wait">{{ $t['judul'] }}</span></td>
                        <td><b>{{ $t['detail'] }}</b></td>
                        <td class="nowrap">{{ $t['info'] }}</td>
                        <td class="r"><a class="b b-o b-s" href="{{ $t['url'] }}">Buka</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4">Tidak ada yang perlu ditindaklanjuti.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="ch">
        <h2>Transaksi terbaru</h2>
        <a class="b b-o b-s" href="{{ route('admin.transaksi.index') }}">Lihat semua</a>
    </div>
    <div class="tblw">
        <table class="tbl">
            <thead>
                <tr><th>Kode</th><th>Pelanggan</th><th class="r">Jumlah</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse ($transaksiTerbaru as $t)
                    <tr>
                        <td><b>{{ $t->kode_transaksi }}</b> <small>{{ $t->waktu }}</small></td>
                        <td>{{ $t->nama_lengkap ?? '-' }}</td>
                        <td class="r nowrap">Rp {{ number_format((float) $t->jumlah, 0, ',', '.') }}</td>
                        <td><span class="pill info">{{ $t->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="4">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
