@extends('layouts.admin')

@section('judul', 'Kategori')

@section('isi')
<div class="hd"><div><h1 class="t">Kategori</h1><p>Pengelompokan produk di katalog.</p></div></div>

{{-- Form tambah: dikirim ke method store --}}
<form method="POST" action="{{ route('admin.kategori.store') }}" class="card bar">
    @csrf {{-- token keamanan, wajib di form POST --}}
    <input class="inp" style="max-width:340px" name="nama_kategori" placeholder="Nama kategori baru" required>
    <button class="b b-p" type="submit">Tambah</button>
</form>

<div class="card">
    <div class="tblw">
        <table class="tbl">
            <thead><tr><th>Nama kategori</th><th>Jumlah produk</th><th></th></tr></thead>
            <tbody>
                {{-- ulangi tiap kategori --}}
                @forelse ($items as $k)
                    <tr>
                        <td>
                            {{-- Form ubah: method update --}}
                            <form method="POST" action="{{ route('admin.kategori.update', $k) }}" style="display:flex;gap:8px">
                                @csrf
                                @method('PUT') {{-- HTML cuma kenal GET/POST --}}
                                <input class="inp" name="nama_kategori" value="{{ $k->nama_kategori }}" required>
                                <button class="b b-o b-s" type="submit">Simpan</button>
                            </form>
                        </td>
                        <td>{{ $k->produk_count }}</td>
                        <td class="r">
                            {{-- Form hapus: method destroy, konfirmasi dulu --}}
                            <form method="POST" action="{{ route('admin.kategori.destroy', $k) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="b b-d b-s" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection