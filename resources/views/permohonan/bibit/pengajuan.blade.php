@extends('layouts.app')
@section('judul', 'Form Permohonan Bibit')
@section('subjudul', 'Ajukan permohonan bibit sapi atau kambing perah dalam 4 langkah.')
@section('isi')
    @include('permohonan.partials.langkah', ['aktif' => 4])

    <form method="POST" action="{{ route('permohonan.bibit.store') }}" class="card form lebar">
        @csrf
        <h3>Periksa Ringkasan</h3>
        <dl class="rinci">
            <dt>Pemohon</dt><dd>{{ $pengguna->nama_lengkap }} · {{ $pengguna->no_hp }}</dd>
            <dt>Alamat</dt><dd>{{ $pengguna->alamat }}</dd>
            <dt>Diminta</dt><dd>{{ $item?->nama_produk }} × {{ $isian['jumlah'] }} ekor</dd>
            <dt>Jenis kelamin / umur</dt><dd>{{ ucfirst($isian['jenis_kelamin']) }} {{ $isian['umur'] ?? '' }}</dd>
            <dt>Catatan</dt><dd>{{ $isian['catatan'] ?? '-' }}</dd>
            <dt>Berkas</dt><dd>{{ collect($isian['berkas'])->flatten(1)->pluck('asli')->join(', ') }}</dd>
        </dl>
        <label class="agree"><input type="checkbox" name="benar" value="1" required> <span> Data dan dokumen di atas sudah benar.</span></label>
        <div class="rowb">
            <a class="btn btn-o" href="{{ route('permohonan.bibit.kelengkapan') }}">Kembali</a>
            <button class="btn btn-p" type="submit">Kirim Permohonan</button>
        </div>
    </form>
@endsection
