@extends('layouts.app')
@section('judul', 'Status Permohonan')
@section('isi')
    @include('permohonan.partials.gaya')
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

    @include('permohonan.partials.hero', ['judul' => 'Lacak Permohonan Anda', 'teks' => 'Pantau tahap permohonan dari pengajuan sampai serah terima.'])

    <ol class="pm-stepper">
        @foreach (\App\Enums\TahapPermohonan::cases() as $t)
            <li class="{{ $t->urutan() <= $item->tahap->urutan() ? 'aktif' : '' }}"><b>{{ $t->urutan() < $item->tahap->urutan() ? '✓' : $loop->iteration }}</b> {{ $t->label() }}</li>
        @endforeach
    </ol>

    <div class="pm-grid">
    <div>
    <div class="kartu">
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
        <div class="kartu">
            <h3>Kontrak · {{ $rp($kontrak->nilai_kontrak) }}</h3>
            <p><a href="{{ route('permohonan.unduh', [$item, 'kontrak']) }}">Unduh kontrak</a></p>
            @if ($berjalan && $tahap === 'kontrak')
                <form method="POST" action="{{ route('permohonan.kontrak', $item) }}">
                    @csrf
                    <button class="tombol" type="submit">Saya Setuju Kontrak Ini</button>
                </form>
            @endif
        </div>
    @endif

    @if ($bayar)
        <div class="kartu">Pembayaran {{ strtoupper($bayar->metode) }}: <strong>{{ $bayar->status }}</strong></div>
    @endif

    @if ($berjalan && $tahap === 'pembayaran' && (! $bayar || $bayar->status === 'ditolak'))
        <form method="POST" action="{{ route('permohonan.bayar', $item) }}" enctype="multipart/form-data" class="kartu">
            @csrf
            <h3>Pembayaran {{ $rp($kontrak?->nilai_kontrak) }}</h3>
            <p><label><input type="radio" name="metode" value="transfer" checked> Transfer bank</label>
               <label><input type="radio" name="metode" value="cod"> COD</label></p>
            <div class="kolom">
                <label for="file_bukti">Bukti transfer (kosongkan bila COD)</label>
                <input id="file_bukti" type="file" name="file_bukti" accept=".jpg,.jpeg,.png,.pdf">
            </div>
            <button class="tombol" type="submit">Kirim Pembayaran</button>
        </form>
    @endif

    @if ($berjalan && $tahap === 'serah_terima')
        <form method="POST" action="{{ route('permohonan.serah-terima', $item) }}" class="kartu">
            @csrf
            <button class="tombol" type="submit">Konfirmasi Sudah Diterima</button>
        </form>
    @endif

    @if ($item->status === \App\Enums\StatusPermohonan::Ditolak)
        <form method="POST" action="{{ route('permohonan.ajukan-ulang', $item) }}">
            @csrf
            <button class="tombol pm-penuh" type="submit">Ajukan Ulang</button>
        </form>
    @endif

    </div>
    <aside class="kartu">
        <h3>{{ $item->no_permohonan }}</h3>
        <dl class="pm-rinci">
            <dt>Permintaan</dt><dd>{{ $item->ringkasan }}</dd>
            <dt>Status</dt><dd>{{ $item->status->label() }}</dd>
        </dl>
        <p><a class="tombol pm-penuh" style="background:var(--pm-coklat);color:#fff" href="{{ route('chat.index') }}">Chat Admin</a></p>

    @if ($item->bisaDibatalkan())
        <form method="POST" action="{{ route('permohonan.batal', $item) }}" onsubmit="return confirm('Batalkan permohonan ini?')">
            @csrf
            <button class="tombol pm-batal pm-penuh" type="submit">Batalkan Permohonan</button>
        </form>
    @endif
    </aside>
    </div>
    @include('permohonan.partials.kaki')
@endsection