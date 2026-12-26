@extends('layouts.app')
@section('judul', 'Form Permohonan Bibit')
@section('subjudul', 'Ajukan permohonan bibit sapi atau kambing perah dalam 4 langkah.')
@section('isi')
    @include('permohonan.partials.langkah', ['aktif' => 3])

    <form method="POST" action="{{ route('permohonan.bibit.kelengkapan.simpan') }}" enctype="multipart/form-data" class="card form lebar">
        @csrf
        <h3>Kelengkapan Berkas</h3>
        <div class="fld berkas">
            <label for="surat_permohonan">Surat permohonan / rekomendasi Dinas (PDF/JPG/PNG, maks. 4 MB)</label>
            <input id="surat_permohonan" type="file" name="surat_permohonan" accept=".pdf,.jpg,.jpeg,.png">
            @isset($berkas['surat_permohonan'])<small>Sudah diunggah: {{ collect($berkas['surat_permohonan'])->pluck('asli')->join(', ') }}</small>@endisset
        </div>
        <div class="fld berkas">
            <label for="ktp">Foto KTP (maks. 2 MB)</label>
            <input id="ktp" type="file" name="ktp" accept=".pdf,.jpg,.jpeg,.png">
            @isset($berkas['ktp'])<small>Sudah diunggah: {{ collect($berkas['ktp'])->pluck('asli')->join(', ') }}</small>@endisset
        </div>
        <div class="fld berkas">
            <label for="kandang">Foto kandang dan lahan pakan (maks. 5 foto, 2 MB per foto)</label>
            <input id="kandang" type="file" name="kandang[]" accept=".jpg,.jpeg,.png" multiple>
            @isset($berkas['kandang'])<small>Sudah diunggah: {{ collect($berkas['kandang'])->pluck('asli')->join(', ') }}</small>@endisset
        </div>
        <div class="fld berkas">
            <label for="perkumpulan">Surat keterangan perkumpulan (bila ada)</label>
            <input id="perkumpulan" type="file" name="perkumpulan" accept=".pdf,.jpg,.jpeg,.png">
            @isset($berkas['perkumpulan'])<small>Sudah diunggah: {{ collect($berkas['perkumpulan'])->pluck('asli')->join(', ') }}</small>@endisset
        </div>
        <div class="rowb">
            <a class="btn btn-o" href="{{ route('permohonan.bibit.data-diri') }}">Kembali</a>
            <button class="btn btn-p" type="submit">Lanjut: Pengajuan</button>
        </div>
    </form>
@endsection
