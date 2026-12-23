@extends('layouts.admin')

@section('judul', 'Data Pelanggan')

@section('isi')
<h1>Data Pelanggan</h1>
<p class="sub">Pelanggan yang sudah mendaftar di website.</p>


<form method="GET" action="{{ route('admin.pelanggan.index') }}" class="kolom">
    <input name="cari" value="{{ $cari }}" placeholder="Cari nama, email, No. HP, atau kota">
    <button class="tombol" type="submit">Cari</button>
</form>

<table>
    <thead>
        <tr>
            <th>Pelanggan</th>
            <th>No. HP</th>
            <th>Kota / kabupaten</th>
            <th>Terdaftar</th>
            <th>Pesanan</th>
            <th>Permohonan</th>
            <th>Total lunas</th>
            <th>Status</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @forelse ($items as $item)
            <tr>
                <td>{{ $item->nama_lengkap }}</td>
                <td>{{ $item->no_hp }}</td>
                <td>{{ $item->kota_kabupaten ?? '-' }}</td>
                <td>{{ $item->tanggal_daftar ? \Illuminate\Support\Carbon::parse($item->tanggal_daftar)->format('d M Y') : '-' }}</td>
                <td>{{ $jumlahPesanan->get($item->id_pengguna, 0) }}</td>
                <td>{{ $jumlahPermohonan->get($item->id_pengguna, 0) }}</td>
                <td>Rp {{ number_format((float) $totalLunas->get($item->id_pengguna, 0), 0, ',', '.') }}</td>
                <td>{{ ucfirst($item->status_akun) }}</td>
                <td><a href="{{ route('admin.pelanggan.show', $item) }}">Detail</a></td>
            </tr>
        @empty
            <tr><td colspan="9">Pelanggan tidak ditemukan.</td></tr>
        @endforelse
    </tbody>
</table>

{{ $items->links() }}
@endsection