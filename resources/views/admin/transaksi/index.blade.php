@extends('layouts.admin')

@section('judul', 'Transaksi')

@section('isi')
<div class="hd"><div><h1 class="t">Transaksi</h1><p>Pembayaran pesanan dan permohonan.</p></div></div>

<div class="grid g3">
    <div class="card stat"><b>{{ $menunggu }}</b><span>Menunggu</span></div>
    <div class="card stat"><b>Rp {{ number_format((float) $lunas, 0, ',', '.') }}</b><span>Total lunas</span></div>
</div>

<div class="card">
    <form method="GET" class="bar">
        <select class="inp" name="status" style="max-width:220px">
            <option value="">Semua</option>
            @foreach (['menunggu', 'lunas', 'ditolak'] as $s)<option value="{{ $s }}" @selected($status === $s)>{{ ucfirst($s) }}</option>@endforeach
        </select>
        <button class="b b-p" type="submit">Saring</button>
    </form>
    <div class="tblw"><table class="tbl">
        <thead><tr><th>Kode</th><th>Referensi</th><th>Pelanggan</th><th>Metode</th><th>Jumlah</th><th>Status</th><th></th></tr></thead>
        <tbody>
            @forelse ($items as $b)
                <tr>
                    <td>{{ $b->kode_transaksi }}</td>
                    <td>{{ $b->jenis === 'pesanan' ? $b->pesanan?->no_pesanan : 'Permohonan #'.$b->id_permohonan }}</td>
                    <td>{{ $b->pengguna->nama_lengkap }}</td>
                    <td>{{ strtoupper($b->metode) }} @if ($b->file_bukti)<a href="{{ route('admin.transaksi.bukti', $b) }}">Lihat bukti</a>@endif</td>
                    <td class="nowrap">Rp {{ number_format((float) $b->jumlah, 0, ',', '.') }}</td>
                    <td><span class="pill {{ ['menunggu' => 'wait', 'lunas' => 'ok', 'ditolak' => 'bad'][$b->status] }}">{{ ucfirst($b->status) }}</span></td>
                    <td class="r">
                        @if ($b->status === 'menunggu')
                            <form method="POST" action="{{ route('admin.transaksi.verifikasi', $b) }}" style="display:inline">
                                @csrf<button class="b b-p b-s" type="submit">Verifikasi</button>
                            </form>
                            <form method="POST" action="{{ route('admin.transaksi.tolak', $b) }}" style="display:flex;gap:6px;margin-top:6px">
                                @csrf<input class="inp" name="alasan" placeholder="Alasan ditolak" required>
                                <button class="b b-d b-s" type="submit">Tolak</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">Belum ada transaksi.</td></tr>
            @endforelse
        </tbody>
    </table></div>
    {{ $items->links('partials.halaman') }}
</div>
@endsection