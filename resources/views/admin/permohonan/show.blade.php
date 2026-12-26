@extends('layouts.admin')
@section('judul', 'Detail Permohonan')
@section('isi')
    @php
        $tahap = $item->status->berakhir() ? null : $item->tahap->value;
        $admin = auth()->user()->peran === 'admin';
    @endphp

    <div class="hd"><div><h1 class="t">{{ $item->no_permohonan }}</h1><p>{{ $item->tahap->label() }} · <span class="pill info">{{ $item->status->label() }}</span></p></div><div><a class="b b-o" href="{{ route('admin.permohonan.index') }}">Kembali ke daftar</a></div></div>

    <div class="card">
        <dl class="rinci">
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
        <ul class="daftar-berkas">
            @foreach ($item->berkasPermohonan as $b)
                <li><a href="{{ route('admin.permohonan.berkas', $b) }}">{{ basename($b->nama_file) }}</a></li>
            @endforeach
        </ul>
    </div>

    @if ($tahap === 'pengajuan' && $admin)
        <form method="POST" action="{{ route('admin.permohonan.surat-balasan', $item) }}" enctype="multipart/form-data" class="card">
            @csrf
            <div class="ch"><h2>Surat balasan</h2></div>
            <div class="fld"><label>Keputusan</label>
                <select class="inp" name="keputusan"><option value="disetujui">Setujui</option><option value="ditolak">Tolak</option></select></div>
            <div class="fld"><label>Alasan (wajib bila ditolak)</label><textarea class="inp" name="alasan">{{ old('alasan') }}</textarea></div>
            <div class="fld"><label>Tanggal terbit</label><input class="inp" type="date" name="tanggal_terbit" value="{{ now()->toDateString() }}" required></div>
            <div class="fld"><label>Berkas surat (PDF)</label><input type="file" name="berkas_surat" accept=".pdf"></div>
            <button class="b b-p" type="submit">Terbitkan</button>
        </form>
    @elseif ($tahap === 'surat_balasan')
        <form method="POST" action="{{ route('admin.permohonan.koordinasi', $item) }}" class="card">
            @csrf
            <div class="ch"><h2>Koordinasi petugas</h2></div>
            <div class="fld"><label>Stok tersedia</label><input class="inp" type="number" min="0" name="stok_tersedia" required></div>
            <div class="fld"><label>Tanggal pengambilan</label><input class="inp" type="date" name="tanggal_pengambilan" required></div>
            <div class="fld"><label>Dihubungi pada</label><input class="inp" type="datetime-local" name="waktu_dihubungi"></div>
            <div class="fld"><label>Catatan</label><textarea class="inp" name="catatan"></textarea></div>
            <button class="b b-p" type="submit">Simpan</button>
        </form>
    @elseif ($tahap === 'koordinasi' && $admin)
        <form method="POST" action="{{ route('admin.permohonan.kontrak', $item) }}" enctype="multipart/form-data" class="card">
            @csrf
            <div class="ch"><h2>Kontrak</h2></div>
            <div class="fld"><label>Nilai kontrak (Rp)</label><input class="inp" type="number" min="1" name="nilai_kontrak" required></div>
            <div class="fld"><label>Berkas kontrak (PDF)</label><input type="file" name="berkas" accept=".pdf" required></div>
            <button class="b b-p" type="submit">Unggah Kontrak</button>
        </form>
    @elseif ($tahap === 'kontrak')
        <div class="card">Menunggu pemohon menyetujui kontrak.</div>
    @elseif ($tahap === 'pembayaran' && $sudahBayar)
        <form method="POST" action="{{ route('admin.permohonan.serah-terima', $item) }}" class="card">
            @csrf
            <div class="ch"><h2>Jadwal serah terima</h2></div>
            <div class="fld"><label>Jadwal</label><input class="inp" type="datetime-local" name="jadwal" required></div>
            <div class="fld"><label>Lokasi</label><input class="inp" name="lokasi" value="BBPTUHPT Baturraden" required></div>
            <div class="fld"><label>Dokumen diserahkan</label><textarea class="inp" name="dokumen_diterima"></textarea></div>
            <button class="b b-p" type="submit">Jadwalkan</button>
        </form>
    @elseif ($tahap === 'pembayaran')
        <div class="card">Menunggu pembayaran. Bukti transfer diverifikasi di menu Transaksi.</div>
    @elseif ($tahap === 'serah_terima')
        <div class="card">Menunggu konfirmasi pemohon.</div>
    @elseif ($tahap)
        <div class="card">Menunggu keputusan admin.</div>
    @endif
@endsection