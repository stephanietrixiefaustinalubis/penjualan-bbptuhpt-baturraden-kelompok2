@extends('layouts.app')
@section('judul', 'Form Permohonan Bibit')
@section('subjudul', 'Ajukan permohonan bibit sapi atau kambing perah dalam 4 langkah.')
@section('isi')
    @include('permohonan.partials.langkah', ['aktif' => 1])

    <form method="POST" action="{{ route('permohonan.bibit.syarat.simpan') }}" class="card form lebar">
        @csrf
        <h3>Syarat dan Ketentuan</h3>
        <ol class="syarat">
            <li>Surat permohonan / rekomendasi Dinas</li>
            <li>Foto KTP, nomor HP, dan alamat lengkap</li>
            <li>Foto kandang dan lahan pakan (HPT), maksimal 5 foto</li>
            <li>Surat keterangan perkumpulan / asosiasi peternak (bila ada)</li>
            <li>Jenis dan jumlah bibit yang diminta</li>
        </ol>
        <label class="agree"><input type="checkbox" name="setuju" value="1" required> <span> Saya menyetujui syarat permohonan bibit.</span></label>
        <div class="rowb">
            <a class="btn btn-o" href="{{ route('katalog') }}">Batal</a>
            <button class="btn btn-p" type="submit">Lanjut: Data Diri</button>
        </div>
    </form>
@endsection
