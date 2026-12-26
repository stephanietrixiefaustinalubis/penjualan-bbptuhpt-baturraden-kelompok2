@extends('layouts.app')
@section('judul', 'Form Permohonan Hijauan Pakan')
@section('subjudul', 'Ajukan permohonan hijauan pakan dalam 4 langkah.')
@section('isi')
    @include('permohonan.partials.langkah', ['aktif' => 2])

    <form method="POST" action="{{ route('permohonan.hijauan.data-diri.simpan') }}" class="card form lebar">
        @csrf
        <h3>Data Pemohon</h3>
        <div class="f2">
        <div class="fld">
            <label>Nama lengkap</label>
            <input class="input" value="{{ $pengguna->nama_lengkap }}" readonly>
        </div>
        <div class="fld">
            <label for="no_hp">Nomor HP</label>
            <input class="input" id="no_hp" name="no_hp" value="{{ old('no_hp', $pengguna->no_hp) }}" required>
        </div>
        </div>
        <div class="fld">
            <label for="alamat">Alamat lengkap</label>
            <textarea class="input" id="alamat" name="alamat" rows="3" required>{{ old('alamat', $pengguna->alamat) }}</textarea>
        </div>
        <div class="fld">
            <label for="id_produk">Jenis hijauan</label>
            <select class="input" id="id_produk" name="id_produk" required>
                @foreach ($produk as $p)
                    <option value="{{ $p->id_produk }}" @selected(old('id_produk', $isian['id_produk'] ?? null) == $p->id_produk)>{{ $p->nama_produk }} ({{ $p->satuan }})</option>
                @endforeach
            </select>
        </div>
        <div class="fld">
            <label for="jumlah">Jumlah (kg atau polibag, sesuai jenis)</label>
            <input class="input" id="jumlah" type="number" name="jumlah" min="1" value="{{ old('jumlah', $isian['jumlah'] ?? 1) }}" required>
        </div>
        <div class="fld">
            <label for="catatan">Catatan (opsional)</label>
            <input class="input" id="catatan" name="catatan" value="{{ old('catatan', $isian['catatan'] ?? '') }}">
        </div>
        <div class="rowb">
            <a class="btn btn-o" href="{{ route('katalog') }}">Batal</a>
            <button class="btn btn-p" type="submit">Lanjut: Kelengkapan</button>
        </div>
    </form>
@endsection
