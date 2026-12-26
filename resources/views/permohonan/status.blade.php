@extends('layouts.app')
@section('judul', 'Lacak Permohonan Anda')
@section('subjudul', 'Pantau tahap permohonan dari pengajuan sampai serah terima.')
@section('isi')
    @php
        $surat = $item->suratBalasanTerakhir;
        $koordinasi = $item->koordinasiTerakhir;
        $kontrak = $item->kontrakTerakhir;
        $serah = $item->serahTerimaTerakhir;
        $bayar = $item->pembayaranTerakhir;
        $tahap = $item->tahap->value;
        $berjalan = ! $item->status->berakhir();
        $rp = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.');
    @endphp

    <div class="card tbl-card">
        <div class="cur-head">
            <div>
                <div class="sub">Permintaan: {{ $item->ringkasan }}</div>
                <h2 class="h2" style="margin:0">{{ $item->no_permohonan }}</h2>
                <div class="sub">Status: {{ $item->status->label() }}</div>
            </div>
            <div class="btns"><a class="btn btn-wa btn-s" href="{{ route('chat.index') }}">Chat Admin</a></div>
        </div>
        <div class="track">
            @foreach (\App\Enums\TahapPermohonan::cases() as $t)
                @php($kelas = $t->urutan() < $item->tahap->urutan() ? 'done' : ($t->urutan() === $item->tahap->urutan() ? 'cur' : ''))
                <div class="ts {{ $kelas }}"><span class="c">@if ($kelas === 'done') ✓ @elseif ($kelas === 'cur') <i></i> @endif</span><b>{{ $t->label() }}</b></div>
            @endforeach
        </div>
    </div>

    <div class="card form">
        @if ($surat)
            <p>Surat balasan: <strong>{{ ucfirst($surat->keputusan) }}</strong> {{ $surat->alasan }}</p>
            @if ($surat->nama_file)<a href="{{ route('permohonan.unduh', [$item, 'surat']) }}">Unduh surat balasan</a>@endif
        @else
            <p>Menunggu surat balasan, paling lambat {{ $item->batas_surat_balasan?->format('d-m-Y') }}.</p>
        @endif
        @if ($koordinasi)<p>Pengambilan: {{ $koordinasi->tanggal_pengambilan?->format('d-m-Y') }}</p>@endif
        @if ($serah)<p>Serah terima: {{ $serah->jadwal?->format('d-m-Y H.i') }} di {{ $serah->lokasi }}</p>@endif
    </div>

    @if ($kontrak)
        <div class="card form">
            <h3>Kontrak · {{ $rp($kontrak->nilai_kontrak) }}</h3>
            <p><a href="{{ route('permohonan.unduh', [$item, 'kontrak']) }}">Unduh kontrak</a></p>
            @if ($berjalan && $tahap === 'kontrak')
                <form method="POST" action="{{ route('permohonan.kontrak', $item) }}">
                    @csrf
                    <button class="btn btn-p" type="submit">Saya Setuju Kontrak Ini</button>
                </form>
            @endif
        </div>
    @endif

    @if ($bayar)
        <div class="card form">Pembayaran {{ strtoupper($bayar->metode) }}: <strong>{{ $bayar->status }}</strong></div>
    @endif

    @if ($berjalan && $tahap === 'pembayaran' && (! $bayar || $bayar->status === 'ditolak'))
        <form method="POST" action="{{ route('permohonan.bayar', $item) }}" enctype="multipart/form-data" class="card form">
            @csrf
            <h3>Pembayaran {{ $rp($kontrak?->nilai_kontrak) }}</h3>
            <div class="opts"><label class="opt"><input type="radio" name="metode" value="transfer" checked><span><b>Transfer bank</b></span></label><label class="opt"><input type="radio" name="metode" value="cod"><span><b>COD</b><small>Bayar tunai</small></span></label></div>
            <div class="fld">
                <label for="file_bukti">Bukti transfer (kosongkan bila COD)</label>
                <input id="file_bukti" type="file" name="file_bukti" accept=".jpg,.jpeg,.png,.pdf">
            </div>
            <button class="btn btn-p" type="submit">Kirim Pembayaran</button>
        </form>
    @endif

    @if ($berjalan && $tahap === 'serah_terima')
        <form method="POST" action="{{ route('permohonan.serah-terima', $item) }}" class="card form">
            @csrf
            <button class="btn btn-p" type="submit">Konfirmasi Sudah Diterima</button>
        </form>
    @endif

    @if ($item->status === \App\Enums\StatusPermohonan::Ditolak)
        <form method="POST" action="{{ route('permohonan.ajukan-ulang', $item) }}">
            @csrf
            <button class="btn btn-p" type="submit">Ajukan Ulang</button>
        </form>
    @endif


    @if ($item->bisaDibatalkan())
        <form method="POST" action="{{ route('permohonan.batal', $item) }}" onsubmit="return confirm('Batalkan permohonan ini?')" style="align-self:center">
            @csrf
            <button class="btn btn-del" type="submit">Batalkan Permohonan</button>
        </form>
    @endif
@endsection
