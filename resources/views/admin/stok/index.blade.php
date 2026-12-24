@extends('layouts.admin')

@section('judul', 'Stok')

@section('isi')
<div class="hd"><div><h1 class="t">Histori &amp; Stok</h1><p>Perbarui stok dan lihat histori keluar-masuk.</p></div></div>

<div class="card">
    <div class="ch"><h2>Stok produk</h2><span class="pill wait">{{ $produk->where('stok', '<=', 8)->count() }} menipis</span></div>
    <div class="tblw">
        <table class="tbl">
            <thead><tr><th>Produk</th><th>Stok saat ini</th><th>Tambah / kurangi</th></tr></thead>
            <tbody>
                @foreach ($produk as $p)
                    <tr>
                        <td><b>{{ $p->nama_produk }}</b></td>
                        <td>{{ $p->stok }} {{ $p->satuan }} @if ($p->stok <= 8)<span class="pill wait">Menipis</span>@endif</td>
                        <td>
                            <form method="POST" action="{{ route('admin.stok.store') }}" style="display:flex;gap:8px;flex-wrap:wrap">
                                @csrf
                                <input type="hidden" name="id_produk" value="{{ $p->id_produk }}">
                                <select class="inp" name="aksi" style="width:auto">
                                    <option value="tambah">Barang masuk</option>
                                    <option value="kurang">Kurangi</option>
                                </select>
                                <input class="inp" type="number" name="jumlah" min="1" required style="width:100px" placeholder="Jumlah">
                                <input class="inp" name="keterangan" placeholder="Catatan (mis. hasil produksi)" style="width:220px">
                                <button class="b b-p b-s" type="submit">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="ch"><h2>Riwayat stok</h2></div>
    <div class="tblw">
        <table class="tbl">
            <thead><tr><th>Tanggal</th><th>Produk</th><th>Jenis</th><th>Jumlah</th><th>Referensi</th></tr></thead>
            <tbody>
                @forelse ($riwayat as $r)
                    <tr>
                        <td>{{ \Illuminate\Support\Carbon::parse($r->tanggal)->format('d M Y') }}</td>
                        <td>{{ $r->produk->nama_produk }}</td>
                        <td><span class="pill {{ $r->jenis === 'keluar' ? 'wait' : 'ok' }}">{{ ucfirst($r->jenis) }}</span></td>
                        <td>{{ $r->jumlah }}</td>
                        <td>{{ $r->referensi ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada riwayat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection