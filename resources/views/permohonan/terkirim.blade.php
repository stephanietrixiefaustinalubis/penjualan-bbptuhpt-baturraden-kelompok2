@extends('layouts.app')
@section('judul', 'Permohonan Terkirim')
@section('subjudul', 'Permohonan '.($item->isBibit() ? 'bibit' : 'hijauan').'mu sudah masuk dan sedang diperiksa.')
@section('isi')
<ol class="stepper card">
    @foreach (['Permohonan', 'Surat balasan', 'Koordinasi', 'Kontrak & pembayaran', 'Serah terima'] as $n => $nama)
        @php($kelas = $n === 0 ? 'done' : ($n === 1 ? 'cur' : ''))
        @if ($n)<li class="sline {{ $n === 1 ? 'fill' : '' }}" aria-hidden="true"></li>@endif
        <li class="st {{ $kelas }}"><span class="sd {{ $kelas }}">@if ($n === 0) @include('partials.ikon', ['n' => 'centang']) @else {{ $n + 1 }} @endif</span><span class="sl">{{ $nama }}</span></li>
    @endforeach
</ol>
<div class="card ok" style="margin-top:20px">
    <div class="big-ok">@include('partials.ikon', ['n' => 'ok'])</div>
    <h2 class="h2" style="margin:0;font-size:28px">Permohonan berhasil dikirim</h2>
    <div style="font-size:18px;font-weight:800;color:#384929">#{{ $item->no_permohonan }}</div>
    <p class="sub" style="margin:0;max-width:460px">Kepala Balai akan mengirim surat balasan paling lambat 5 hari kerja{{ $item->batas_surat_balasan ? ', yaitu '.$item->batas_surat_balasan->locale('id')->translatedFormat('l, j M Y') : '' }}. Hasilnya disetujui, atau ditolak dengan alasan. Kamu belum perlu membayar apa pun.</p>
    <div style="display:flex;gap:12px;margin-top:8px"><a class="btn btn-p" href="{{ route('permohonan.show', $item) }}">Lihat Status Permohonan</a><a class="btn btn-o" href="{{ route('katalog') }}">Kembali ke Katalog</a></div>
</div>
@endsection