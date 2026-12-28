@extends('layouts.app')
@section('judul', 'Ubah Permohonan')
@section('subjudul', 'Bisa diubah selama permohonan belum diproses.')
@section('isi')
<div class="kolom-form">
<form method="POST" action="{{ route('permohonan.update', $item) }}" class="card form" style="gap:18px">
    @csrf
    @method('PUT')
    <p class="mini2">#{{ $item->no_permohonan }} · {{ $item->produk->nama_produk }}</p>
    <div class="fld"><label for="jumlah">Jumlah ({{ $item->satuan }})</label>
        <input class="input" type="number" id="jumlah" name="jumlah" min="1" max="100000" value="{{ old('jumlah', $item->jumlah) }}" required></div>
    <div class="fld"><label for="catatan">Catatan untuk admin (opsional)</label>
        <textarea class="input" id="catatan" name="catatan" rows="3" maxlength="500">{{ old('catatan', $item->catatan) }}</textarea></div>
    <div class="nav2"><a class="btn btn-o" href="{{ route('permohonan.show', $item) }}">Kembali</a><button class="btn btn-p" type="submit">Simpan</button></div>
</form>
</div>
@endsection