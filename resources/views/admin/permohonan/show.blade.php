@extends('layouts.admin')
@section('judul', 'Detail Permohonan')
@section('isi')
    @include('permohonan.partials.gaya')
    @php
        $tahap = $item->status->berakhir() ? null : $item->tahap->value;
        $admin = auth()->user()->peran === 'admin';
    @endphp

    <h1>{{ $item->no_permohonan }}</h1>
    <p class="sub">{{ $item->tahap->label() }} · {{ $item->status->label() }} · <a href="{{ route('admin.permohonan.index') }}">Kembali</a></p>

    <div class="kartu">
        <dl class="pm-rinci">
            <dt>Pemohon</dt><dd>{{ $item->pengguna->nama_lengkap }} · {{ $item->pengguna->no_hp }}</dd>
            <dt>Alamat</dt><dd>{{ $item->pengguna->alamat }}</dd>
            <dt>Permintaan</dt><dd>{{ $item->ringkasan }} {{ $item->jenis_kelamin }} {{ $item->umur }}</dd>
            <dt>Catatan</dt><dd>{{ $item->catatan ?? '-' }}</dd>
            @if ($item->koordinasiTerakhir)
                <dt>Koordinasi terakhir</dt><dd>stok {{ $item->koordinasiTerakhir->stok_tersedia }} {{ $item->satuan }}</dd>
            @endif
            @if ($item->pembayaranTerakhir)
                <dt>Pembayaran</dt><dd>{{ $item->pembayaranTerakhir->metode }} · {{ $item->pembayaranTerakhir->status }}</dd>
            @endif
        </dl>
        <ul>
            @foreach ($item->berkasPermohonan as $b)
                <li><a href="{{ route('admin.permohonan.berkas', $b) }}">{{ basename($b->nama_file) }}</a></li>
            @endforeach
        </ul>
    </div>

    @if ($tahap === 'pengajuan' && $admin)
        <form method="POST" action="{{ route('admin.permohonan.surat-balasan', $item) }}" enctype="multipart/form-data" class="kartu">
            @csrf
            <h3>Surat balasan</h3>
            <div class="kolom"><label>Keputusan</label>
                <select name="keputusan"><option value="disetujui">Setujui</option><option value="ditolak">Tolak</option></select></div>
            <div class="kolom"><label>Alasan (wajib bila ditolak)</label><textarea name="alasan">{{ old('alasan') }}</textarea></div>
            <div class="kolom"><label>Tanggal terbit</label><input type="date" name="tanggal_terbit" value="{{ now()->toDateString() }}" required></div>
            <div class="kolom"><label>Berkas surat (PDF)</label><input type="file" name="berkas_surat" accept=".pdf"></div>
            <button class="tombol" type="submit">Terbitkan</button>
        </form>
    @elseif ($tahap === 'surat_balasan')
        <form method="POST" action="{{ route('admin.permohonan.koordinasi', $item) }}" class="kartu">
            @csrf
            <h3>Koordinasi petugas</h3>
            <div class="kolom"><label>Stok tersedia</label><input type="number" min="0" name="stok_tersedia" required></div>
            <div class="kolom"><label>Tanggal pengambilan</label><input type="date" name="tanggal_pengambilan" required></div>
            <div class="kolom"><label>Dihubungi pada</label><input type="datetime-local" name="waktu_dihubungi"></div>
            <div class="kolom"><label>Catatan</label><textarea name="catatan"></textarea></div>
            <button class="tombol" type="submit">Simpan</button>
        </form>
    @elseif ($tahap === 'koordinasi' && $admin)
        <form method="POST" action="{{ route('admin.permohonan.kontrak', $item) }}" enctype="multipart/form-data" class="kartu">
            @csrf
            <h3>Kontrak</h3>
            <div class="kolom"><label>Nilai kontrak (Rp)</label><input type="number" min="1" name="nilai_kontrak" required></div>
            <div class="kolom"><label>Berkas kontrak (PDF)</label><input type="file" name="berkas" accept=".pdf" required></div>
            <button class="tombol" type="submit">Unggah Kontrak</button>
        </form>
    @elseif ($tahap === 'kontrak')
        <div class="kartu">Menunggu pemohon menyetujui kontrak.</div>
    @elseif ($tahap === 'pembayaran' && $sudahBayar)
        <form method="POST" action="{{ route('admin.permohonan.serah-terima', $item) }}" class="kartu">
            @csrf
            <h3>Jadwal serah terima</h3>
            <div class="kolom"><label>Jadwal</label><input type="datetime-local" name="jadwal" required></div>
            <div class="kolom"><label>Lokasi</label><input name="lokasi" value="BBPTUHPT Baturraden" required></div>
            <div class="kolom"><label>Dokumen diserahkan</label><textarea name="dokumen_diterima"></textarea></div>
            <button class="tombol" type="submit">Jadwalkan</button>
        </form>
    @elseif ($tahap === 'pembayaran')
        <div class="kartu">Menunggu pembayaran. Bukti transfer diverifikasi di menu Transaksi.</div>
    @elseif ($tahap === 'serah_terima')
        <div class="kartu">Menunggu konfirmasi pemohon.</div>
    @elseif ($tahap)
        <div class="kartu">Menunggu keputusan admin.</div>
    @endif
@endsection