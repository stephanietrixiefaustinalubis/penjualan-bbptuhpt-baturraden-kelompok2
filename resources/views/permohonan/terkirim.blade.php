@extends('layouts.app')
@section('judul', 'Permohonan Terkirim')
@section('isi')
    @include('permohonan.partials.gaya')
    @include('permohonan.partials.hero', ['judul' => 'Permohonan Terkirim', 'teks' => 'Terima kasih. Permohonanmu sudah kami terima.'])
    <div class="kartu pm-tengah">
        <div class="pm-centang">✓</div>
        <p>Nomor permohonan <strong>{{ $item->no_permohonan }}</strong> ({{ $item->ringkasan }}).</p>
        <p>Surat balasan diterbitkan paling lambat {{ $item->batas_surat_balasan?->format('d-m-Y') }}.</p>
        <a class="tombol pm-penuh" style="background:var(--pm-tua);color:#fff" href="{{ route('permohonan.show', $item) }}">Lacak permohonan</a>
    </div>
    @include('permohonan.partials.kaki')
@endsection