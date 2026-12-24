@extends('layouts.admin')
@section('judul', 'Ekspedisi')
@section('isi')
<div class="hd"><div><h1 class="t">Layanan Ekspedisi</h1><p>Kurir, estimasi, dan biaya kirim yang bisa dipilih untuk pesanan.</p></div></div>

<form method="POST" action="{{ route('admin.ekspedisi.store') }}" class="card bar" style="flex-wrap:wrap">
    @csrf
    <input class="inp" name="kurir" placeholder="Kurir" required style="width:160px">
    <input class="inp" name="layanan" placeholder="Layanan" required style="width:160px">
    <input class="inp" name="estimasi" placeholder="Estimasi" style="width:140px">
    <input class="inp" type="number" name="biaya" placeholder="Biaya (Rp)" min="0" required style="width:140px">
    <label class="ck"><input type="checkbox" name="status_aktif" value="1" checked> Aktif</label>
    <button class="b b-p" type="submit">Tambah</button>
</form>

<div class="card"><div class="tblw"><table class="tbl">
    <thead><tr><th>Kurir</th><th>Layanan</th><th>Estimasi</th><th>Biaya</th><th>Aktif</th><th></th></tr></thead>
    <tbody>
    @forelse ($items as $e)
        <tr>
            <td><input class="inp" form="e{{ $e->id_ekspedisi }}" name="kurir" value="{{ $e->kurir }}" required></td>
            <td><input class="inp" form="e{{ $e->id_ekspedisi }}" name="layanan" value="{{ $e->layanan }}" required></td>
            <td><input class="inp" form="e{{ $e->id_ekspedisi }}" name="estimasi" value="{{ $e->estimasi }}"></td>
            <td><input class="inp" form="e{{ $e->id_ekspedisi }}" type="number" name="biaya" min="0" value="{{ (int) $e->biaya }}" required></td>
            <td><input type="checkbox" form="e{{ $e->id_ekspedisi }}" name="status_aktif" value="1" @checked($e->status_aktif)></td>
            <td class="r nowrap">
                <form id="e{{ $e->id_ekspedisi }}" method="POST" action="{{ route('admin.ekspedisi.update', $e) }}" style="display:inline">
                    @csrf @method('PUT')
                    <button class="b b-o b-s" type="submit">Simpan</button>
                </form>
                <form method="POST" action="{{ route('admin.ekspedisi.destroy', $e) }}" style="display:inline" onsubmit="return confirm('Hapus layanan ini?')">
                    @csrf @method('DELETE')
                    <button class="b b-d b-s" type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6">Belum ada layanan.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
@endsection