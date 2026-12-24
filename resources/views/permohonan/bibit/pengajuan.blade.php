@extends('layouts.app')
@section('judul', 'Permohonan Bibit')
@section('isi')
    @include('permohonan.partials.gaya')
    @include('permohonan.partials.hero', ['judul' => 'Permohonan Bibit Ternak', 'teks' => 'Periksa kembali sebelum mengirim permohonan.'])
    @include('permohonan.partials.langkah', ['aktif' => 4])

    <div class="pm-grid">
    <form method="POST" action="{{ route('permohonan.bibit.store') }}" class="kartu">
        @csrf
        <h3>Periksa Ringkasan</h3>
        <dl class="pm-rinci">
            <dt>Pemohon</dt><dd>{{ $pengguna->nama_lengkap }} · {{ $pengguna->no_hp }}</dd>
            <dt>Alamat</dt><dd>{{ $pengguna->alamat }}</dd>
            <dt>Diminta</dt><dd>{{ $item?->nama_produk }} × {{ $isian['jumlah'] }} ekor</dd>
            <dt>Jenis kelamin / umur</dt><dd>{{ ucfirst($isian['jenis_kelamin']) }} {{ $isian['umur'] ?? '' }}</dd>
            <dt>Catatan</dt><dd>{{ $isian['catatan'] ?? '-' }}</dd>
            <dt>Berkas</dt><dd>{{ collect($isian['berkas'])->flatten(1)->pluck('asli')->join(', ') }}</dd>
        </dl>
        <p><label><input type="checkbox" name="benar" value="1" required> Data dan dokumen di atas sudah benar.</label></p>
        <a href="{{ route('permohonan.bibit.kelengkapan') }}">Kembali</a>
        <button class="tombol pm-penuh" type="submit">Kirim Permohonan</button>
    </form>
    @include('permohonan.partials.ringkasan')
    </div>
    @include('permohonan.partials.kaki')
@endsection