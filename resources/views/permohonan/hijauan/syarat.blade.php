@extends('layouts.app')
@section('judul', 'Permohonan Hijauan Pakan')
@section('isi')
    @include('permohonan.partials.gaya')
    @include('permohonan.partials.hero', ['judul' => 'Permohonan Hijauan Pakan', 'teks' => 'Baca syarat dan setujui sebelum mengisi data.'])
    @include('permohonan.partials.langkah', ['aktif' => 1])

    <div class="pm-grid">
    <form method="POST" action="{{ route('permohonan.hijauan.syarat.simpan') }}" class="kartu">
        @csrf
        <h3>Syarat dan Ketentuan</h3>
        <ol>
            <li>Surat permohonan / rekomendasi Dinas</li>
            <li>Foto KTP, nomor HP, dan alamat lengkap</li>
            <li>Foto kandang dan lahan pakan (HPT), maksimal 5 foto</li>
            <li>Surat keterangan perkumpulan / asosiasi peternak (bila ada)</li>
            <li>Jenis dan jumlah hijauan yang diminta</li>
        </ol>
        <p><label><input type="checkbox" name="setuju" value="1" required> Saya menyetujui syarat permohonan hijauan.</label></p>
        <button class="tombol pm-penuh" type="submit">Lanjut: Data Diri</button>
    </form>
    @include('permohonan.partials.ringkasan')
    </div>
    @include('permohonan.partials.kaki')
@endsection