@extends('layouts.admin')
@section('judul', $item->exists ? 'Ubah Pelanggan' : 'Tambah Pelanggan')
@section('isi')
<div class="hd">
    <div><h1 class="t">{{ $item->exists ? 'Ubah Pelanggan' : 'Tambah Pelanggan' }}</h1></div>
    <div><a class="b b-o" href="{{ route('admin.pelanggan.index') }}">&larr; Daftar</a></div>
</div>

<form method="POST" class="card" action="{{ $item->exists ? route('admin.pelanggan.perbarui', $item) : route('admin.pelanggan.store') }}">
    @csrf
    @if ($item->exists) @method('PUT') @endif

    <div class="fld"><label for="nama_lengkap">Nama lengkap</label>
        <input class="inp" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $item->nama_lengkap) }}" required maxlength="255"></div>
    <div class="fld"><label for="no_hp">No. HP</label>
        <input class="inp" id="no_hp" name="no_hp" value="{{ old('no_hp', $item->no_hp) }}" inputmode="numeric" required></div>
    <div class="fld"><label for="email">Email</label>
        <input class="inp" type="email" id="email" name="email" value="{{ old('email', $item->email) }}" required></div>
    <div class="fld"><label for="kota_kabupaten">Kota / kabupaten</label>
        <input class="inp" id="kota_kabupaten" name="kota_kabupaten" value="{{ old('kota_kabupaten', $item->kota_kabupaten) }}" required></div>
    <div class="fld"><label for="alamat">Alamat</label>
        <textarea class="inp" id="alamat" name="alamat" rows="2">{{ old('alamat', $item->alamat) }}</textarea></div>
    <div class="fld"><label for="kata_sandi">Kata sandi {{ $item->exists ? '(kosongkan kalau tidak diganti)' : '' }}</label>
        <input class="inp" type="password" id="kata_sandi" name="kata_sandi" autocomplete="new-password" minlength="8" @required(! $item->exists)></div>
    <div class="fld"><label for="kata_sandi_confirmation">Ulangi kata sandi</label>
        <input class="inp" type="password" id="kata_sandi_confirmation" name="kata_sandi_confirmation" autocomplete="new-password" @required(! $item->exists)></div>

    <button class="b b-p" type="submit">Simpan</button>
</form>
@endsection