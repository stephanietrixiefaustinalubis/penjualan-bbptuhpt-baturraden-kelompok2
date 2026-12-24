@extends('layouts.app')
@section('judul', 'Permohonan Bibit')
@section('isi')
    @include('permohonan.partials.gaya')
    @include('permohonan.partials.hero', ['judul' => 'Permohonan Bibit Ternak', 'teks' => 'Isi data pemohon dan jumlah yang diminta.'])
    @include('permohonan.partials.langkah', ['aktif' => 2])

    <div class="pm-grid">
    <form method="POST" action="{{ route('permohonan.bibit.data-diri.simpan') }}" class="kartu">
        @csrf
        <h3>Data Pemohon</h3>
        <div class="pm-dua">
        <div class="kolom">
            <label>Nama lengkap</label>
            <input value="{{ $pengguna->nama_lengkap }}" readonly>
        </div>
        <div class="kolom">
            <label for="no_hp">Nomor HP</label>
            <input id="no_hp" name="no_hp" value="{{ old('no_hp', $pengguna->no_hp) }}" required>
        </div>
        </div>
        <div class="kolom">
            <label for="alamat">Alamat lengkap</label>
            <textarea id="alamat" name="alamat" rows="3" required>{{ old('alamat', $pengguna->alamat) }}</textarea>
        </div>
        <div class="kolom">
            <label for="id_produk">Jenis bibit</label>
            <select id="id_produk" name="id_produk" required>
                @foreach ($produk as $p)
                    <option value="{{ $p->id_produk }}" @selected(old('id_produk', $isian['id_produk'] ?? null) == $p->id_produk)>{{ $p->nama_produk }}</option>
                @endforeach
            </select>
        </div>
        <div class="kolom">
            <label for="jumlah">Jumlah (ekor)</label>
            <input id="jumlah" type="number" name="jumlah" min="1" value="{{ old('jumlah', $isian['jumlah'] ?? 1) }}" required>
        </div>
        <div class="kolom">
            <label for="jenis_kelamin">Jenis kelamin</label>
            <select id="jenis_kelamin" name="jenis_kelamin">
                @foreach (['betina' => 'Betina', 'jantan' => 'Jantan'] as $nilai => $label)
                    <option value="{{ $nilai }}" @selected(old('jenis_kelamin', $isian['jenis_kelamin'] ?? '') === $nilai)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="kolom">
            <label for="umur">Umur (opsional)</label>
            <input id="umur" name="umur" value="{{ old('umur', $isian['umur'] ?? '') }}" placeholder="10-12 bulan">
        </div>
        <div class="kolom">
            <label for="catatan">Catatan (opsional)</label>
            <input id="catatan" name="catatan" value="{{ old('catatan', $isian['catatan'] ?? '') }}">
        </div>
        <button class="tombol pm-penuh" type="submit">Lanjut: Kelengkapan</button>
    </form>
    @include('permohonan.partials.ringkasan')
    </div>
    @include('permohonan.partials.kaki')
@endsection