@extends('layouts.app')
@section('judul', 'Status Permohonan')
@section('subjudul', 'Pantau permohonan '.($item->isBibit() ? 'bibit sapi dan kambing' : 'hijauan pakan').' sesuai SOP BBPTUHPT Baturraden.')
@section('isi')
@php
    $surat = $item->suratBalasanTerakhir;
    $koordinasi = $item->koordinasiTerakhir;
    $kontrak = $item->kontrakTerakhir;
    $serah = $item->serahTerimaTerakhir;
    $bayar = $item->pembayaranTerakhir;
    $tahap = $item->tahap->value;
    $status = $item->status->value;
    $berjalan = ! $item->status->berakhir();
    $ditolak = $status === 'ditolak';
    $rp = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.');
    $tgl = fn ($d, $f = 'D, j M') => $d ? \Carbon\Carbon::parse($d)->locale('id')->translatedFormat($f) : null;
    $panjang = fn ($d) => $tgl($d, 'l, j M Y');
    $bibit = $item->isBibit();
    $nama = $item->produk->nama_produk;
    $hp = $item->pengguna->no_hp;
    $lunas = $bayar?->status === 'lunas';

    // Posisi kotak (0-4). 5 berarti semua tahap selesai.
    $posisi = match ($tahap) {
        'koordinasi' => 2,
        'kontrak', 'pembayaran' => 3,
        'serah_terima' => 4,
        'selesai' => 5,
        default => $surat ? 2 : 1,
    };
    if ($ditolak) { $posisi = 1; }

    $baris = match (true) {
        $ditolak => 'Ditolak · lihat alasannya di bawah',
        $status === 'dibatalkan' => 'Permohonan dibatalkan',
        $tahap === 'selesai' => 'Serah terima selesai',
        $tahap === 'serah_terima' => ($lunas ? 'Lunas · ' : '').'siap serah terima '.$item->jenis,
        $tahap === 'pembayaran' => 'Kontrak ditandatangani · lakukan pembayaran',
        $tahap === 'kontrak' => 'Tanda tangani kontrak, lalu bayar lewat Transfer atau COD',
        (bool) $surat => 'Disetujui · menunggu telepon dari petugas',
        default => 'Menunggu surat balasan dari Kepala Balai',
    };
    $kotak = [
        ['Permohonan dikirim', $tgl($item->tanggal_kirim, 'D, j M · H.i')],
        [$ditolak ? 'Ditolak' : 'Surat balasan', $surat
            ? ($ditolak ? $tgl($surat->tanggal_terbit) : 'Disetujui · '.$tgl($surat->tanggal_terbit))
            : ($item->batas_surat_balasan ? 'Paling lambat '.$tgl($item->batas_surat_balasan) : '')],
        ['Koordinasi petugas', $koordinasi ? 'Stok tersedia · '.$tgl($koordinasi->waktu_dihubungi) : ($posisi === 2 ? 'Maks. 5 hari kerja' : '')],
        ['Kontrak & pembayaran', $lunas ? 'Lunas' : ($tahap === 'kontrak' ? 'Tanda tangani kontrak' : ($tahap === 'pembayaran' ? 'Menunggu pembayaran' : ''))],
        ['Serah terima', $serah?->jadwal ? $tgl($serah->jadwal, 'D, j M · H.i') : $tgl($koordinasi?->tanggal_pengambilan)],
    ];
@endphp

<div class="card tbl-card">
    <div class="chips" style="margin-bottom:18px">
        <a class="chip" href="{{ route('pesanan.index', ['jenis' => 'pesanan']) }}">Pesanan Produk Olahan</a>
        <a class="chip on" href="{{ route('permohonan.show', $item) }}">Permohonan Bibit &amp; Hijauan</a>
    </div>
    <div class="cur-head">
        <div>
            <div class="sub" style="font-size:13px;margin:0">Permohonan {{ $item->jenis }} · {{ $item->ringkasan }}</div>
            <div style="font-size:26px;font-weight:800;color:#1F2D13">#{{ $item->no_permohonan }}</div>
            <div class="sub" style="font-size:13px;margin:4px 0 0">{{ $baris }}</div>
        </div>
        <div class="flexrow">
            @if ($berjalan && in_array($tahap, ['pengajuan', 'surat_balasan', 'koordinasi']))
                <a class="btn btn-p btn-s" href="{{ route('permohonan.show', $item) }}">Lihat Status Terbaru</a>
            @endif
            <a class="btn btn-wa btn-s" href="{{ route('chat.index') }}">Chat Admin</a>
        </div>
    </div>
    <ol class="track">
        @foreach ($kotak as $n => [$label, $ket])
            @php($kelas = $ditolak && $n === 1 ? 'bad' : ($n < $posisi ? 'done' : ($n === $posisi && $berjalan ? 'cur' : '')))
            <li class="ts {{ $kelas }}">
                <span class="c">@if ($kelas === 'done') @include('partials.ikon', ['n' => 'centang']) @elseif ($kelas === 'cur') <i></i> @elseif ($kelas === 'bad') @include('partials.ikon', ['n' => 'silang']) @endif</span>
                <b>{{ $label }}</b><small>{{ $kelas ? $ket : ($n === 4 ? $ket : '') }}</small>
            </li>
        @endforeach
    </ol>
</div>

@if ($status === 'selesai')
    <div class="card tbl-card">
        <div style="text-align:center;padding:24px 0 8px;display:flex;flex-direction:column;gap:12px;align-items:center">
            <div class="big-ok">@include('partials.ikon', ['n' => 'ok_besar'])</div>
            <h2 class="h2" style="margin:6px 0 0;font-size:26px">Serah terima selesai</h2>
            <div style="font-weight:800;color:#384929">#{{ $item->no_permohonan }} · {{ $item->ringkasan }}</div>
            <p class="sub" style="margin:0;max-width:460px">{{ $bibit ? 'Bibit' : 'Hijauan' }} dan dokumennya sudah kamu terima. Terima kasih!</p>
            <div class="btns" style="width:100%;max-width:520px;margin-top:8px"><a class="btn btn-p" href="{{ route('beranda') }}">Kembali ke Beranda</a><a class="btn btn-o" href="{{ route('katalog') }}">Lihat Katalog</a></div>
        </div>
    </div>
@endif

@if (! $surat && $berjalan && ! $ditolak)
    <div class="card tbl-card">
        <h2 class="h2" style="font-size:22px;margin:0 0 6px">Menunggu surat balasan</h2>
        <p class="sec-sub">Berkasmu sedang diperiksa.</p>
        <div class="tbl-wrap"><table class="tbl"><tbody>
            <tr><td><b>Dikirim</b></td><td>{{ $tgl($item->tanggal_kirim, 'l, j M Y · H.i') ?? '-' }} WIB</td></tr>
            <tr><td><b>Surat balasan paling lambat</b></td><td>{{ $panjang($item->batas_surat_balasan) ?? '-' }} (5 hari kerja)</td></tr>
            <tr><td><b>Hasilnya</b></td><td>Disetujui, atau ditolak dengan alasan</td></tr>
        </tbody></table></div>
        <div class="note g" style="margin-top:14px"><span>Kamu belum perlu membayar apa pun. Surat balasan akan muncul di halaman ini.</span></div>
    </div>
@endif

@if ($ditolak || ($surat && in_array($tahap, ['pengajuan', 'surat_balasan', 'koordinasi'])))
    <div class="card tbl-card">
        <h2 class="h2" style="font-size:22px;margin:0 0 6px">Surat balasan: {{ $ditolak ? 'ditolak' : 'disetujui' }}</h2>
        @if ($ditolak)
            <div class="alr" style="margin-top:10px">{{ $surat?->alasan ?? 'Permohonan ditolak. Hubungi admin untuk alasannya.' }}</div>
        @else
            <p class="sec-sub">Kepala Balai menyetujui permohonanmu pada {{ $panjang($surat->tanggal_terbit) }}.</p>
        @endif
        @if ($surat?->nama_file)
            <div class="filerow"><span class="fic">PDF</span><div><b>Surat-Balasan-{{ $item->no_permohonan }}.pdf</b><small>{{ $ditolak ? 'Berisi alasan penolakan' : 'Dari Kepala BBPTUHPT Baturraden' }}</small></div><a class="btn btn-o btn-s" href="{{ route('permohonan.unduh', [$item, 'surat']) }}">Unduh</a></div>
        @endif
        @if ($ditolak)
            <form method="POST" action="{{ route('permohonan.ajukan-ulang', $item) }}" class="btns" style="margin-top:18px">
                @csrf
                <button class="btn btn-p" type="submit">Ajukan Ulang</button>
                <a class="btn btn-o" href="{{ route('katalog') }}">Kembali ke Katalog</a>
            </form>
        @endif
    </div>
@endif

@if ($berjalan && $surat && ! $koordinasi)
    <div class="card tbl-card">
        <h2 class="h2" style="font-size:22px;margin:0 0 6px">Berikutnya: koordinasi petugas</h2>
        <p class="sec-sub">Petugas akan menelepon <b>{{ $hp }}</b> paling lambat 5 hari kerja untuk memberi info:</p>
        <ul class="lst"><li>Ketersediaan stok {{ $item->jenis }}</li><li>Waktu pengambilan {{ $item->jenis }}</li></ul>
        <div class="note g" style="margin-top:14px"><span>Pastikan nomormu aktif. Belum ada pembayaran di tahap ini.</span></div>
    </div>
@endif

@if ($koordinasi && in_array($tahap, ['koordinasi', 'kontrak']) && $berjalan)
    <div class="card tbl-card">
        <h2 class="h2" style="font-size:22px;margin:0 0 6px">Hasil koordinasi petugas</h2>
        <div class="tbl-wrap"><table class="tbl"><tbody>
            <tr><td><b>Dihubungi</b></td><td>{{ $panjang($koordinasi->waktu_dihubungi) ?? '-' }}, lewat telepon</td></tr>
            <tr><td><b>Stok</b></td><td>Tersedia · {{ $koordinasi->stok_tersedia }} {{ $item->satuan }} {{ $nama }}</td></tr>
            <tr><td><b>Waktu pengambilan</b></td><td>{{ $panjang($koordinasi->tanggal_pengambilan) ?? '-' }}</td></tr>
            <tr><td><b>Lokasi</b></td><td>BBPTUHPT Baturraden, Jl. Peternakan No. 1</td></tr>
        </tbody></table></div>
    </div>
@endif

@if ($kontrak && $berjalan && in_array($tahap, ['kontrak', 'pembayaran']))
    <div class="card tbl-card">
        <h2 class="h2" style="font-size:22px;margin:0 0 6px">Kontrak kerja sama</h2>
        <p class="sec-sub">Baca kontraknya, lalu tanda tangani. Pilihan pembayaran muncul setelah kontrak ditandatangani.</p>
        <div class="filerow"><span class="fic">PDF</span><div><b>Kontrak-Kerja-Sama-{{ $item->no_permohonan }}.pdf</b><small>Nilai kontrak {{ $rp($kontrak->nilai_kontrak) }} · {{ $nama }} {{ $item->jumlah }} {{ $item->satuan }}</small></div><a class="btn btn-o btn-s" href="{{ route('permohonan.unduh', [$item, 'kontrak']) }}">Unduh</a></div>
        @if ($tahap === 'kontrak')
            <form method="POST" action="{{ route('permohonan.kontrak', $item) }}">
                @csrf
                <label class="agree"><input type="checkbox" required onchange="document.getElementById('sign').disabled = !this.checked"><span>Saya sudah membaca dan menyetujui isi kontrak kerja sama.</span></label>
                <button type="submit" class="btn btn-p" id="sign" disabled style="width:100%" aria-label="Saya Setuju Kontrak Ini" title="Saya Setuju Kontrak Ini">Tanda Tangani Kontrak</button>
            </form>
        @else
            <div class="okbox">✓ Kontrak ditandatangani{{ $kontrak->tanggal_tanda_tangan ? ' · '.$panjang($kontrak->tanggal_tanda_tangan) : '' }}</div>
        @endif
    </div>
@endif

@if ($berjalan && $tahap === 'pembayaran')
    <div class="card tbl-card">
        <h2 class="h2" style="font-size:22px;margin:0 0 6px">Pembayaran</h2>
        <p class="sec-sub">Pilih Transfer atau COD. Nominal sesuai kontrak.</p>
        @if ($bayar && $bayar->status !== 'ditolak')
            <div class="note g"><span>{{ $bayar->metode === 'cod' ? 'COD dipilih: admin menandai lunas saat uang diterima.' : 'Bukti transfer terkirim, menunggu verifikasi admin.' }}</span></div>
        @else
            <div data-untuk="transfer"><div class="rek show"><small>Transfer bank BCA</small><b class="code">123 456 7890</b><span>a.n. BBPTUHPT Baturraden · Nominal {{ $rp($kontrak?->nilai_kontrak) }}</span><div style="margin-top:10px"><button type="button" class="btn btn-o btn-s" onclick="navigator.clipboard&&navigator.clipboard.writeText('1234567890');this.textContent='Nomor disalin'">Salin nomor</button></div></div></div>
            <form method="POST" action="{{ route('permohonan.bayar', $item) }}" enctype="multipart/form-data">
                @csrf
                <h3 style="margin:18px 0 10px;font-size:16px">Pilih cara bayar</h3>
                <div class="ways">
                    <label><input type="radio" name="metode" value="transfer" checked><b>Transfer</b><small>Transfer ke rekening, lalu unggah bukti (JPG, PNG, PDF, maks. 2 MB)</small></label>
                    <label><input type="radio" name="metode" value="cod"><b>COD</b><small>Bayar tunai saat serah terima di balai, tanpa bukti</small></label>
                </div>
                <div class="fld" data-untuk="transfer" style="margin-bottom:14px"><label for="file_bukti">Bukti transfer</label><input class="input" id="file_bukti" type="file" name="file_bukti" accept=".jpg,.jpeg,.png,.pdf"></div>
                <div class="note g"><span>Transfer: admin memverifikasi bukti. COD: admin menandai lunas saat uang diterima.</span></div>
                <button class="btn btn-p" type="submit" style="margin-top:16px;width:100%">Kirim Pembayaran</button>
            </form>
            <script>
                document.querySelectorAll('input[name="metode"]').forEach(function (r) {
                    r.addEventListener('change', function () {
                        var cod = this.value === 'cod';
                        document.querySelectorAll('[data-untuk="transfer"]').forEach(function (el) { el.style.display = cod ? 'none' : ''; });
                    });
                });
            </script>
        @endif
    </div>
@endif

@if (in_array($tahap, ['serah_terima', 'selesai']) && $bayar)
    <div class="card tbl-card">
        <h2 class="h2" style="font-size:22px;margin:0 0 6px">Pembayaran <span class="badge sage" style="vertical-align:middle;margin-left:6px">{{ $lunas ? 'Lunas' : ucfirst($bayar->status) }}</span></h2>
        <div class="tbl-wrap"><table class="tbl"><tbody>
            <tr><td><b>Cara bayar</b></td><td>{{ $bayar->metode === 'cod' ? 'COD' : 'Transfer BCA' }}</td></tr>
            <tr><td><b>Nominal</b></td><td>{{ $rp($bayar->jumlah) }}</td></tr>
            <tr><td><b>Dibayar</b></td><td>{{ $panjang($bayar->waktu_bayar) ?? '-' }}</td></tr>
        </tbody></table></div>
    </div>
@endif

@if ($berjalan && $tahap === 'serah_terima')
    <div class="card tbl-card">
        <h2 class="h2" style="font-size:22px;margin:0 0 6px">Serah terima {{ $item->jenis }}</h2>
        <p class="sec-sub">Datang sesuai jadwal. Petugas menyerahkan {{ $item->jenis }} beserta dokumennya.</p>
        <div class="tbl-wrap"><table class="tbl"><tbody>
            <tr><td><b>Jadwal</b></td><td>{{ $serah?->jadwal ? $tgl($serah->jadwal, 'l, j M Y · H.i').' WIB' : 'Diberi tahu petugas' }}</td></tr>
            <tr><td><b>Lokasi</b></td><td>{{ $serah?->lokasi ?? 'BBPTUHPT Baturraden, Jl. Peternakan No. 1' }}</td></tr>
            <tr><td><b>Yang dibawa</b></td><td>KTP asli, kontrak kerja sama, dan bukti transfer (bila transfer) atau uang COD</td></tr>
            <tr><td><b>Dokumen yang kamu terima</b></td><td>{{ $bibit ? 'Surat keterangan kesehatan hewan, catatan silsilah, dan berita acara serah terima' : 'Berita acara serah terima' }}</td></tr>
            <tr><td><b>Kendaraan angkut</b></td><td>Disiapkan pembeli.</td></tr>
        </tbody></table></div>
        <p class="sec-sub" style="text-align:center;margin:20px 0 12px">Sudah menerima {{ $item->jenis }} dan dokumennya? Klik tombol di bawah.</p>
        <form method="POST" action="{{ route('permohonan.serah-terima', $item) }}">
            @csrf
            <button type="submit" class="btn btn-p" style="width:100%">{{ $bibit ? 'Bibit' : 'Hijauan' }} Sudah Saya Terima</button>
        </form>
    </div>
@endif

<div class="card tbl-card">
    <h2 class="h2" style="font-size:22px;margin:0 0 6px">Ringkasan permohonan</h2>
    <div class="tbl-wrap"><table class="tbl"><tbody>
        <tr><td><b>Jenis {{ $item->jenis }}</b></td><td>{{ $nama }}{{ $bibit && $item->produk->jenis_ras && $item->produk->jenis_ras !== $nama ? ' ('.$item->produk->jenis_ras.')' : '' }}</td></tr>
        <tr><td><b>Jumlah</b></td><td>{{ collect([$item->jumlah.' '.$item->satuan, $item->jenis_kelamin, $item->umur ? 'umur '.$item->umur : null])->filter()->implode(' · ') }}</td></tr>
        <tr><td><b>Pemohon</b></td><td>{{ $item->pengguna->nama_lengkap }} · {{ $hp }}</td></tr>
        <tr><td><b>Berkas</b></td><td>Persyaratan wajib lengkap</td></tr>
        @if ($item->catatan)<tr><td><b>Catatan</b></td><td>{{ $item->catatan }}</td></tr>@endif
    </tbody></table></div>
</div>

@if ($tahap === 'pengajuan' && $status === 'diproses')
    <a class="btn btn-o" href="{{ route('permohonan.edit', $item) }}" style="align-self:center">Ubah Permohonan</a>
@endif

@if ($item->bisaDibatalkan())
    <form method="POST" action="{{ route('permohonan.batal', $item) }}" onsubmit="return confirm('Batalkan permohonan ini?')" style="align-self:center">
        @csrf
        <button class="btn btn-del" type="submit">Batalkan Permohonan</button>
    </form>
@endif
@endsection