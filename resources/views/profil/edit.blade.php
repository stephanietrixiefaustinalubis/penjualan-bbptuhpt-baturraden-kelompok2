@extends('layouts.app')

@section('judul', 'Profil Saya')

@section('isi')
<h1>Profil Saya</h1>
<p class="sub">Ubah data dirimu dan alamat pengiriman. Datanya dipakai otomatis saat checkout dan permohonan.</p>

<div class="kartu">
    <strong>{{ $item->nama_lengkap }}</strong>
    <p class="sub">Terdaftar {{ $item->tanggal_daftar ? \Illuminate\Support\Carbon::parse($item->tanggal_daftar)->format('d M Y') : '-' }}</p>
    <p class="sub">Akun ini dipakai untuk memesan produk, mengajukan permohonan bibit, dan melihat riwayat.</p>
    @if (\Illuminate\Support\Facades\Route::has('pesanan.index'))
        <p><a href="{{ route('pesanan.index') }}">Lihat Riwayat Pesanan</a></p>
    @endif
</div>

<form method="POST" action="{{ route('profil.update') }}">
    @csrf
    @method('PUT')

    <h2>Data diri</h2>
    <p class="sub">Dipakai untuk menghubungi kamu soal pesanan dan permohonan.</p>

    <div class="kolom">
        <label for="nama_lengkap">Nama lengkap</label>
        <input id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $item->nama_lengkap) }}" required>
        @error('nama_lengkap') <small>{{ $message }}</small> @enderror
    </div>

    <div class="kolom">
        <label for="no_hp">No. HP</label>
        <input id="no_hp" type="tel" name="no_hp" value="{{ old('no_hp', $item->no_hp) }}" required>
        @error('no_hp') <small>{{ $message }}</small> @enderror
    </div>

    <div class="kolom">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $item->email) }}" required>
        @error('email') <small>{{ $message }}</small> @enderror
    </div>

    <div class="kolom">
        <label for="kota_kabupaten">Kota / Kabupaten</label>
        <input id="kota_kabupaten" name="kota_kabupaten" value="{{ old('kota_kabupaten', $item->kota_kabupaten) }}" required>
        @error('kota_kabupaten') <small>{{ $message }}</small> @enderror
    </div>

    <h2>Alamat pengiriman</h2>
    <div class="kolom">
        <label for="alamat">Alamat lengkap</label>
        <textarea id="alamat" name="alamat" rows="3">{{ old('alamat', $item->alamat) }}</textarea>
        @error('alamat') <small>{{ $message }}</small> @enderror
    </div>

    <h2>Ganti kata sandi (opsional)</h2>
    <p class="sub">Kosongkan kalau tidak ingin mengganti.</p>
    <div class="kolom">
        <label for="kata_sandi">Kata sandi baru</label>
        <input id="kata_sandi" type="password" name="kata_sandi" autocomplete="new-password">
    </div>
    <div class="kolom">
        <label for="kata_sandi_confirmation">Ulangi kata sandi baru</label>
        <input id="kata_sandi_confirmation" type="password" name="kata_sandi_confirmation" autocomplete="new-password">
    </div>

    <button class="tombol" type="submit">Simpan Perubahan</button>
</form>

<form method="POST" action="{{ route('keluar') }}"
      onsubmit="return confirm('Keluar dari akun? Keranjang yang belum dipesan tetap tersimpan.')">
    @csrf
    <button type="submit">Keluar</button>
</form>
@endsection