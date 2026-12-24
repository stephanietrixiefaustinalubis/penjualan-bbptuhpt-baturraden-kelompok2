@extends('layouts.admin')

@section('judul', 'Detail Pelanggan')

@section('isi')
<p class="sub"><a href="{{ route('admin.pelanggan.index') }}">&larr; Daftar</a></p>
<h1>{{ $item->nama_lengkap }}</h1>


<div class="kartu">
    <p><strong>{{ $jumlah['pesanan'] }}</strong> Pesanan</p>
    <p><strong>{{ $jumlah['permohonan'] }}</strong> Permohonan bibit</p>
    <p><strong>Rp {{ number_format($totalLunas, 0, ',', '.') }}</strong> Total lunas</p>
</div>

<div class="kartu">
    <p>Pelanggan sejak {{ $terdaftar }}</p>
    <p>No. HP / WA: {{ $item->no_hp }}</p>
    <p>Email: {{ $item->email ?? '-' }}</p>
    <p>Kota / kabupaten: {{ $item->kota_kabupaten ?? '-' }}</p>
    <p>Alamat: {{ $item->alamat ?? '-' }}</p>
    <p>Status akun: <strong>{{ ucfirst($item->status_akun) }}</strong></p>
    @if ($idPercakapan)
        <p><a href="{{ route('admin.chat.show', $idPercakapan) }}">Chat pelanggan</a></p>
    @endif
</div>

<div style="display:flex; gap:10px">
    <form method="POST" action="{{ route('admin.pelanggan.update', $item) }}">
        @csrf
        @method('PATCH')
        <input type="hidden" name="status_akun" value="{{ $item->status_akun === 'aktif' ? 'nonaktif' : 'aktif' }}">
        <button class="tombol" type="submit">
            {{ $item->status_akun === 'aktif' ? 'Nonaktifkan akun' : 'Aktifkan akun' }}
        </button>
    </form>

    <form method="POST" action="{{ route('admin.pelanggan.destroy', $item) }}"
          onsubmit="return confirm('Hapus pelanggan ini? Kalau sudah punya riwayat, akunnya hanya dinonaktifkan.')">
        @csrf
        @method('DELETE')
        <button class="tombol" type="submit">Hapus pelanggan</button>
    </form>
</div>

<h2>Riwayat pesanan &amp; permohonan</h2>
<p>
    <a href="{{ route('admin.pelanggan.show', $item) }}">Semua ({{ $jumlah['semua'] }})</a> |
    <a href="{{ route('admin.pelanggan.show', [$item, 'tampil' => 'pesanan']) }}">Pesanan ({{ $jumlah['pesanan'] }})</a> |
    <a href="{{ route('admin.pelanggan.show', [$item, 'tampil' => 'permohonan']) }}">Permohonan ({{ $jumlah['permohonan'] }})</a>
</p>

<table>
    <thead>
        <tr><th>Kode</th><th>Isi</th><th>Tanggal</th><th>Nilai</th><th>Status</th><th></th></tr>
    </thead>
    <tbody>
        @forelse ($riwayat as $baris)
            <tr>
                <td>{{ $baris['kode'] }} <small>{{ $baris['jenis'] }}</small></td>
                <td>{{ $baris['isi'] }}</td>
                <td>{{ $baris['tanggal'] }}</td>
                <td>{{ $baris['nilai'] !== null ? 'Rp '.number_format((float) $baris['nilai'], 0, ',', '.') : '-' }}</td>
                <td>{{ $baris['status'] }}</td>
                <td><a href="{{ $baris['url'] }}">Buka</a></td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada pesanan atau permohonan.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection