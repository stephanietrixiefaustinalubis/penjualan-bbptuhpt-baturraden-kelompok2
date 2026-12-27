@extends('layouts.admin')

@section('judul', 'Pesanan')

@section('isi')
<div class="hd"><div><h1 class="t">Pesanan Produk Olahan</h1><p>Validasi stok dan ongkos kirim, lalu perbarui status.</p></div></div>

<div class="card">
    <form method="GET" class="bar">
        <select class="inp" name="status" style="max-width:220px">
            <option value="">Semua status</option>
            @foreach (['Diproses', 'Disetujui', 'Dibayar', 'Disiapkan', 'Dikirim', 'Selesai', 'Ditolak', 'Dibatalkan'] as $s)
                <option @selected($status === $s)>{{ $s }}</option>
            @endforeach
        </select>
        <button class="b b-p" type="submit">Saring</button>
    </form>
    <div class="tblw">
        <table class="tbl">
            <thead><tr><th>No. pesanan</th><th>Pelanggan</th><th>Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($items as $p)
                    <tr>
                        <td><b>{{ $p->no_pesanan }}</b></td>
                        <td>{{ $p->pengguna->nama_lengkap }}</td>
                        <td>Rp {{ number_format((float) $p->total, 0, ',', '.') }}</td>
                        <td><span class="pill info">{{ $p->status }}</span></td>
                        <td class="r"><a class="b b-o b-s" href="{{ route('admin.pesanan.show', $p) }}">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $items->links('partials.halaman') }}
</div>
@endsection