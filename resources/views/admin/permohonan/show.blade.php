@extends('layouts.admin')

@section('judul', $item->no_permohonan)

@section('isi')
@php
    $tgl = fn ($d, $f = 'D, j M') => $d ? $d->locale('id')->translatedFormat($f) : '-';
    $admin = auth()->user()->peran === 'admin';
    $tahap = $item->status->berakhir() ? null : $item->tahap->value;
    $aktif = match ($item->tahap->value) {
        'pengajuan' => 1, 'surat_balasan' => 2, 'koordinasi', 'kontrak' => 3,
        'pembayaran' => 4, 'serah_terima' => 5, default => 6,
    };
    $berkas = $item->berkasPermohonan->groupBy(fn ($b) => \Illuminate\Support\Str::beforeLast(basename($b->nama_file), '-'));
    $daftar = [
        ['Surat Rekomendasi Dinas', 'surat_permohonan', 'Ditandatangani, mengetahui Dinas'],
        ['Surat Keterangan Perkumpulan / asosiasi / cluster', 'perkumpulan', 'Tidak wajib'],
        ['Foto open camera kandang dan pakan HPT', 'kandang', 'Foto langsung dari kamera'],
        ['Foto KTP', 'ktp', 'Harus terbaca jelas'],
        ['Nomor HP yang bisa dihubungi', null, $item->pengguna->no_hp],
        ['Alamat lengkap', null, $item->pengguna->alamat],
        ['Jenis dan jumlah yang diminta', null, $item->ringkasan],
    ];
    $lini = collect([
        [$item->tanggal_kirim, 'Permohonan masuk'],
        [$item->suratBalasanTerakhir?->tanggal_terbit, 'Surat balasan: '.$item->suratBalasanTerakhir?->keputusan],
        [$item->koordinasiTerakhir?->waktu_dihubungi, 'Koordinasi petugas'],
        [$item->kontrakTerakhir?->tanggal_tanda_tangan, 'Kontrak ditandatangani'],
        [$item->pembayaranTerakhir?->waktu_bayar, 'Pembayaran'],
        [$item->serahTerimaTerakhir?->tanggal_selesai, 'Serah terima selesai'],
    ])->filter(fn ($l) => $l[0]);
    $foto = $item->produk->fotoProduk->sortBy('urutan')->first();
@endphp

<div class="hd">
    <div><h1 class="t">{{ $item->no_permohonan }}</h1></div>
    <div><a class="b b-o" href="{{ route('admin.permohonan.index') }}">← Kembali ke daftar</a></div>
</div>

<div class="grid g32">
<div>
    <div class="steps">
        @foreach (['Berkas & surat balasan', 'Koordinasi', 'Kontrak & pembayaran', 'Pembayaran', 'Serah terima'] as $n => $nama)
            <button type="button" class="{{ $n + 1 < $aktif ? 'done' : ($n + 1 === $aktif ? 'on' : '') }}"><i>{{ $n + 1 }}</i> {{ $nama }}</button>
        @endforeach
    </div>

    @if ($tahap === 'pengajuan' && $admin)
        <form method="POST" action="{{ route('admin.permohonan.surat-balasan', $item) }}" enctype="multipart/form-data" class="card">
            @csrf
            <input type="hidden" name="tanggal_terbit" value="{{ now()->toDateString() }}">
            <div class="ch"><h2>1. Periksa berkas dan terbitkan surat balasan</h2><span class="pill wait">Batas {{ $tgl($item->batas_surat_balasan) }}</span></div>
            <p>Centang bila berkas lengkap dan sesuai. Surat balasan dari Kepala Balai paling lambat 5 hari kerja.</p>
            @foreach ($daftar as [$label, $kunci, $ket])
                <div class="note" style="margin-bottom:8px;align-items:center;background:#fff;border:1px solid #e3e1cf">
                    <b>{{ $loop->iteration }}</b>
                    <span style="flex:1"><b>{{ $label }}</b><br><small>{{ $ket }}</small></span>
                    @foreach ($berkas[$kunci] ?? [] as $b)
                        <a class="b b-o b-s" href="{{ route('admin.permohonan.berkas', $b) }}">Lihat</a>
                    @endforeach
                    <input type="checkbox" aria-label="Sudah diperiksa: {{ $label }}" @required($kunci !== 'perkumpulan')>
                </div>
            @endforeach
            <div class="fld"><label for="berkas_surat">Berkas surat balasan (PDF, opsional)</label><input class="inp" type="file" id="berkas_surat" name="berkas_surat" accept=".pdf"></div>
            <div class="fld"><label for="alasan">Alasan (wajib bila ditolak)</label><textarea class="inp" id="alasan" name="alasan" rows="2">{{ old('alasan') }}</textarea></div>
            <button class="b b-p" type="submit" name="keputusan" value="disetujui">Setujui &amp; Terbitkan Surat Balasan</button>
            <button class="b b-d" type="submit" name="keputusan" value="ditolak" formnovalidate>Tolak dengan Alasan</button>
        </form>
    @elseif ($tahap === 'surat_balasan')
        <form method="POST" action="{{ route('admin.permohonan.koordinasi', $item) }}" class="card">
            @csrf
            <div class="ch"><h2>2. Koordinasi petugas</h2></div>
            <p>Telepon pemohon di <b>{{ $item->pengguna->no_hp }}</b>, lalu catat hasilnya.</p>
            <div class="fld"><label for="stok_tersedia">Stok tersedia ({{ $item->satuan }})</label><input class="inp" type="number" min="0" id="stok_tersedia" name="stok_tersedia" value="{{ old('stok_tersedia', $item->produk->stok) }}" required></div>
            <div class="fld"><label for="tanggal_pengambilan">Waktu pengambilan</label><input class="inp" type="date" id="tanggal_pengambilan" name="tanggal_pengambilan" required></div>
            <div class="fld"><label for="waktu_dihubungi">Dihubungi pada</label><input class="inp" type="datetime-local" id="waktu_dihubungi" name="waktu_dihubungi" value="{{ now()->format('Y-m-d\TH:i') }}"></div>
            <div class="fld"><label for="catatan">Catatan percakapan</label><textarea class="inp" id="catatan" name="catatan" rows="2"></textarea></div>
            <button class="b b-p" type="submit">Simpan Koordinasi</button>
        </form>
    @elseif ($tahap === 'koordinasi' && $admin)
        <form method="POST" action="{{ route('admin.permohonan.kontrak', $item) }}" enctype="multipart/form-data" class="card">
            @csrf
            <div class="ch"><h2>3. Kontrak kerja sama</h2></div>
            <div class="fld"><label for="nilai_kontrak">Nilai kontrak (Rp)</label><input class="inp" type="number" min="1" id="nilai_kontrak" name="nilai_kontrak" required></div>
            <div class="fld"><label for="berkas">Berkas kontrak (PDF)</label><input class="inp" type="file" id="berkas" name="berkas" accept=".pdf" required></div>
            <button class="b b-p" type="submit">Unggah Kontrak</button>
        </form>
    @elseif ($tahap === 'kontrak')
        <div class="card"><div class="ch"><h2>3. Kontrak &amp; pembayaran</h2></div><p>Menunggu pemohon menyetujui kontrak.</p></div>
    @elseif ($tahap === 'pembayaran' && ! $sudahBayar)
        <div class="card"><div class="ch"><h2>4. Pembayaran</h2></div><p>Menunggu pembayaran. Bukti transfer diverifikasi di menu Transaksi.</p>
            <a class="b b-o" href="{{ route('admin.transaksi.index') }}">Buka Transaksi</a></div>
    @elseif ($tahap === 'pembayaran')
        <form method="POST" action="{{ route('admin.permohonan.serah-terima', $item) }}" class="card">
            @csrf
            <div class="ch"><h2>5. Jadwalkan serah terima</h2></div>
            <div class="fld"><label for="jadwal">Jadwal</label><input class="inp" type="datetime-local" id="jadwal" name="jadwal" required></div>
            <div class="fld"><label for="lokasi">Lokasi</label><input class="inp" id="lokasi" name="lokasi" value="BBPTUHPT Baturraden" required></div>
            <div class="fld"><label for="dokumen_diterima">Dokumen diserahkan</label><textarea class="inp" id="dokumen_diterima" name="dokumen_diterima" rows="2"></textarea></div>
            <button class="b b-p" type="submit">Jadwalkan</button>
        </form>
    @elseif ($tahap === 'serah_terima')
        <div class="card"><div class="ch"><h2>5. Serah terima</h2></div><p>Dijadwalkan {{ $tgl($item->serahTerimaTerakhir?->jadwal, 'l, j M Y · H.i') }}. Menunggu konfirmasi pemohon.</p></div>
    @elseif ($tahap)
        <div class="card"><p>Menunggu keputusan admin.</p></div>
    @else
        <div class="card"><div class="ch"><h2>Permohonan {{ \Illuminate\Support\Str::lower($item->status->label()) }}</h2></div>
            <p>{{ $item->suratBalasanTerakhir?->alasan }}</p></div>
    @endif

    @if ($item->berkasPermohonan->isNotEmpty() && ! ($tahap === 'pengajuan' && $admin))
        <div class="card"><div class="ch"><h2>Berkas</h2></div>
            <ul class="daftar-berkas">
                @foreach ($item->berkasPermohonan as $b)
                    <li><a href="{{ route('admin.permohonan.berkas', $b) }}">{{ basename($b->nama_file) }}</a></li>
                @endforeach
            </ul>
        </div>
    @endif
</div>

<div>
    <div class="card">
        <div class="ch"><h2>Pemohon</h2></div>
        <div class="kv">
            <span>Nama</span><b>{{ $item->pengguna->nama_lengkap }}</b>
            <span>No. HP</span><b>{{ $item->pengguna->no_hp }}</b>
            <span>Alamat</span><b>{{ $item->pengguna->alamat }}</b>
        </div>
        <p><a class="b b-o b-s" href="{{ route('admin.chat.index') }}">Chat</a>
        @if ($admin)<a class="b b-o b-s" href="{{ route('admin.pelanggan.show', $item->pengguna) }}">Profil</a>@endif</p>
    </div>
    <div class="card">
        <div class="ch"><h2>Ringkasan permohonan</h2></div>
        <div class="row" style="gap:12px;margin-bottom:12px">
            @if ($foto)<span class="thumb" style="background-image:url('{{ asset('storage/'.$foto->nama_file) }}')"></span>@endif
            <div><b>{{ $item->ringkasan }}</b><br><small>{{ collect([$item->jenis_kelamin, $item->umur])->filter()->implode(' · ') }}</small></div>
        </div>
        <div class="kv">
            <span>Dikirim</span><b>{{ $tgl($item->tanggal_kirim, 'D, j M · H.i') }}</b>
            <span>Stok balai</span><b>{{ $item->produk->stok }} {{ $item->satuan }}</b>
            <span>Status</span><b><span class="pill wait">{{ $item->status->label() }}</span></b>
            @if ($item->pembayaranTerakhir)<span>Pembayaran</span><b>{{ $item->pembayaranTerakhir->metode }} · {{ $item->pembayaranTerakhir->status }}</b>@endif
            @if ($item->catatan)<span>Catatan</span><b>{{ $item->catatan }}</b>@endif
        </div>
    </div>
    <div class="card">
        <div class="ch"><h2>Linimasa</h2></div>
        @foreach ($lini as [$kapan, $apa])
            <p>{{ $tgl($kapan) }} · {{ $apa }}</p>
        @endforeach
    </div>
</div>
</div>
@if ($admin && in_array($item->status->value, ['dibatalkan', 'ditolak'], true))
    <form method="POST" action="{{ route('admin.permohonan.destroy', $item) }}" onsubmit="return confirm('Hapus permohonan ini beserta berkasnya? Tidak bisa dikembalikan.')">
        @csrf
        @method('DELETE')
        <button class="b b-d" type="submit">Hapus permohonan</button>
    </form>
@endif
@endsection