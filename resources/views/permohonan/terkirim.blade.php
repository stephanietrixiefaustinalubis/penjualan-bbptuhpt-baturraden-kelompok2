@extends('layouts.app')
@section('judul', 'Permohonan Terkirim')
@section('subjudul', 'Terima kasih. Permohonanmu sudah kami terima.')
@section('isi')

<div class="card tengah">
    <div class="big-ok" style="font-size:36px">✓</div>
    <p>Nomor permohonan</p>
    <div class="code">{{ $item->no_permohonan }}</div>
    <p class="sub">{{ $item->ringkasan }}</p>
    <p class="sub">Surat balasan diterbitkan paling lambat {{ $item->batas_surat_balasan?->format('d-m-Y') }}.</p>
    <a class="btn btn-p" href="{{ route('permohonan.show', $item) }}">Lacak permohonan</a>
</div>
@endsection
