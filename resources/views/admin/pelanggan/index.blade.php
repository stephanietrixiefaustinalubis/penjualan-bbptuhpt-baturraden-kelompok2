@extends('layouts.admin')
@section('judul', 'Data Pelanggan')

@section('isi')
<div class="hd">
    <div>
        <h1 class="t">Data Pelanggan</h1>
        <p>Pelanggan yang sudah mendaftar di website.</p>
    </div>
    <div>
        <a class="b b-p" href="{{ route('admin.pelanggan.create') }}">+ Tambah pelanggan</a>
    </div>
</div>

<div class="card">
    <form method="GET" action="{{ route('admin.pelanggan.index') }}" class="bar">
        <input class="inp" style="max-width:340px" name="cari" value="{{ $cari }}" placeholder="Cari nama, email, No. HP, atau kota">
        <button class="b b-p" type="submit">Cari</button>
    </form>

    <div class="tblw">
        <table class="tbl">
            <thead>
                <tr>
                    <th>Pelanggan</th>
                    <th>No. HP</th>
                    <th>Kota / kabupaten</th>
                    <th>Terdaftar</th>
                    <th>Riwayat</th>
                    <th>Total lunas</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td><b>{{ $item->nama_lengkap }}</b></td>
                        <td class="nowrap">{{ $item->no_hp }}</td>
                        <td>{{ $item->kota_kabupaten ?? '-' }}</td>
                        <td class="nowrap">
                            {{ $item->tanggal_daftar ? \Illuminate\Support\Carbon::parse($item->tanggal_daftar)->format('d M Y') : '-' }}
                        </td>
                        <td>
                            {{ $jumlahPesanan->get($item->id_pengguna, 0) }} pesanan<br>
                            {{ $jumlahPermohonan->get($item->id_pengguna, 0) }} permohonan
                        </td>
                        <td class="nowrap">
                            <b>Rp {{ number_format((float) $totalLunas->get($item->id_pengguna, 0), 0, ',', '.') }}</b>
                        </td>
                        <td>
                            <span class="pill {{ $item->status_akun === 'aktif' ? 'ok' : 'mute' }}">
                                {{ ucfirst($item->status_akun) }}
                            </span>
                        </td>
                        <td class="r">
                            <a class="b b-o b-s" href="{{ route('admin.pelanggan.show', $item) }}">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">Pelanggan tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $items->links('partials.halaman') }}
</div>
@endsection