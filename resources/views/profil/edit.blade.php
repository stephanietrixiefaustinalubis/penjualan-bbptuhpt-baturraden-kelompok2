@extends('layouts.app')
@section('judul', 'Profil Saya')
@section('subjudul', 'Ubah data dirimu dan alamat pengiriman. Datanya dipakai otomatis saat checkout dan permohonan.')
@section('isi')
<div class="row">
<form class="card form col-main" method="POST" action="{{ route('profil.update') }}">
    @csrf
    @method('PUT')

    <h3>Data diri</h3>
    <p class="sub">Dipakai untuk menghubungi kamu soal pesanan dan permohonan.</p>

    <div class="fld">
        <label for="nama_lengkap">Nama lengkap</label>
        <input class="input" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $item->nama_lengkap) }}" required>
        @error('nama_lengkap') <small>{{ $message }}</small> @enderror
    </div>

    <div class="fld">
        <label for="no_hp">No. HP</label>
        <input class="input" id="no_hp" type="tel" name="no_hp" value="{{ old('no_hp', $item->no_hp) }}" required>
        @error('no_hp') <small>{{ $message }}</small> @enderror
    </div>

    <div class="fld">
        <label for="email">Email</label>
        <input class="input" id="email" type="email" name="email" value="{{ old('email', $item->email) }}" required>
        @error('email') <small>{{ $message }}</small> @enderror
    </div>

    <div class="fld">
        <label for="kota_kabupaten">Kota / Kabupaten</label>
        <input class="input" id="kota_kabupaten" name="kota_kabupaten" value="{{ old('kota_kabupaten', $item->kota_kabupaten) }}" required>
        @error('kota_kabupaten') <small>{{ $message }}</small> @enderror
    </div>

    <h3>Alamat pengiriman</h3>
    <div class="fld">
        <label for="alamat">Alamat lengkap</label>
        <textarea class="input" id="alamat" name="alamat" rows="3">{{ old('alamat', $item->alamat) }}</textarea>
        @error('alamat') <small>{{ $message }}</small> @enderror
    </div>

    <h3>Ganti kata sandi (opsional)</h3>
    <p class="sub">Kosongkan kalau tidak ingin mengganti.</p>
    <div class="fld">
        <label for="kata_sandi">Kata sandi baru</label>
        <input class="input" id="kata_sandi" type="password" name="kata_sandi" autocomplete="new-password">
    </div>
    <div class="fld">
        <label for="kata_sandi_confirmation">Ulangi kata sandi baru</label>
        <input class="input" id="kata_sandi_confirmation" type="password" name="kata_sandi_confirmation" autocomplete="new-password">
    </div>

    <button class="btn btn-p" type="submit">Simpan Perubahan</button>
</form>
    <aside class="card col-side">
        <div class="who">
            <div class="av">{{ mb_strtoupper(mb_substr($item->nama_lengkap, 0, 1)) }}</div>
            <div><b>{{ $item->nama_lengkap }}</b><span>Terdaftar {{ $item->tanggal_daftar ? \Illuminate\Support\Carbon::parse($item->tanggal_daftar)->format('d M Y') : '-' }}</span></div>
        </div>
        <div class="note g">Akun ini dipakai untuk memesan produk, mengajukan permohonan bibit, dan melihat riwayat.</div>
        @if (\Illuminate\Support\Facades\Route::has('pesanan.index'))
            <a class="btn btn-p btn-s" href="{{ route('pesanan.index') }}">Lihat Riwayat Pesanan</a>
        @endif
        <form method="POST" action="{{ route('keluar') }}" style="margin:0"
              onsubmit="return confirm('Keluar dari akun? Keranjang yang belum dipesan tetap tersimpan.')">
            @csrf
            <button class="btn btn-del btn-s" type="submit">Keluar</button>
        </form>
    </aside>
</div>
@endsection
