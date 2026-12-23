@extends('layouts.admin')

@section('judul', 'Varian Harga')

@section('isi')
<div class="hd"><div><h1 class="t">Daftar Harga</h1><p>Harga olahan dipakai langsung di keranjang. Harga bibit dan hijauan dipakai sebagai acuan nilai kontrak.</p></div></div>

@if ($errors->any())
    <div class="card" style="padding:14px;margin-bottom:14px">
        <ul style="margin:0;padding-left:18px">
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif

@foreach ($produk as $p)
    <div class="card">
        <div class="ch"><h2>{{ $p->nama_produk }}</h2></div>
        <div class="tblw">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Ukuran</th><th>Rasa</th><th>Kelamin</th><th>Umur</th><th>Berat</th>
                        <th>Harga</th><th>Tambahan</th><th>Harga akhir</th><th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($p->varianHarga as $v)
                        {{-- Input ditaruh di sel tabel, lalu dihubungkan ke form lewat atribut form="..." --}}
                        <tr>
                            <td><input class="inp" form="v{{ $v->id_varian }}" name="ukuran" value="{{ $v->ukuran }}"></td>
                            <td><input class="inp" form="v{{ $v->id_varian }}" name="rasa" value="{{ $v->rasa }}"></td>
                            <td>
                                <select class="inp" form="v{{ $v->id_varian }}" name="jenis_kelamin">
                                    <option value="">-</option>
                                    <option value="betina" @selected($v->jenis_kelamin === 'betina')>Betina</option>
                                    <option value="jantan" @selected($v->jenis_kelamin === 'jantan')>Jantan</option>
                                </select>
                            </td>
                            <td><input class="inp" form="v{{ $v->id_varian }}" name="rentang_umur" value="{{ $v->rentang_umur }}"></td>
                            <td><input class="inp" form="v{{ $v->id_varian }}" name="rentang_berat" value="{{ $v->rentang_berat }}"></td>
                            <td><input class="inp" form="v{{ $v->id_varian }}" type="number" name="harga" min="0" style="min-width:120px" value="{{ (int) $v->harga }}" required></td>
                            <td><input class="inp" form="v{{ $v->id_varian }}" type="number" name="tambahan_harga" min="0" value="{{ (int) $v->tambahan_harga }}"></td>
                            <td class="nowrap">Rp {{ number_format((float) $v->harga_akhir, 0, ',', '.') }}</td>
                            <td class="r nowrap">
                                <form id="v{{ $v->id_varian }}" method="POST" action="{{ route('admin.harga.update', $v) }}" style="display:inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="id_produk" value="{{ $p->id_produk }}">
                                    <button class="b b-o b-s" type="submit">Simpan</button>
                                </form>
                                <form method="POST" action="{{ route('admin.harga.destroy', $v) }}" style="display:inline" onsubmit="return confirm('Hapus varian ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="b b-d b-s" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9">Belum ada varian harga.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <form method="POST" action="{{ route('admin.harga.store') }}" class="bar" style="margin-top:12px;flex-wrap:wrap">
            @csrf
            <input type="hidden" name="id_produk" value="{{ $p->id_produk }}">
            <input class="inp" name="ukuran" placeholder="Ukuran" style="width:110px">
            <input class="inp" name="rasa" placeholder="Rasa" style="width:110px">
            <select class="inp" name="jenis_kelamin" style="width:auto">
                <option value="">-</option>
                <option value="betina">Betina</option>
                <option value="jantan">Jantan</option>
            </select>
            <input class="inp" name="rentang_umur" placeholder="Umur" style="width:110px">
            <input class="inp" name="rentang_berat" placeholder="Berat" style="width:110px">
            <input class="inp" type="number" name="harga" placeholder="Harga" min="0" required style="width:130px">
            <input class="inp" type="number" name="tambahan_harga" placeholder="Tambahan" min="0" style="width:110px">
            <button class="b b-p b-s" type="submit">Tambah varian</button>
        </form>
    </div>
@endforeach
@endsection