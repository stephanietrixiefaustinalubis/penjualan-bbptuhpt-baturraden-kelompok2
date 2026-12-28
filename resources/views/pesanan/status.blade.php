@extends('layouts.app')

@php
    $rp = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.');
    $status = $item->status;
    $antar = $item->metode_pengiriman === 'ekspedisi';
    $disetujui = in_array($status, ['Disetujui', 'Dibayar', 'Disiapkan', 'Dikirim', 'Selesai'], true);
    $bisaPilih = $status === 'Disetujui' && ! $bayar;
    $daftar = $item->itemPesanan->map(fn ($i) => $i->produk->nama_produk.' ×'.$i->jumlah)->implode(', ');
    $namaBayar = $bayar ? ($bayar->metode === 'cod' ? 'COD' : 'Transfer') : null;
    $namaKirim = $antar ? 'Pesan antar' : 'Pickup di tempat';
    $baruKonfirmasi = session('konfirmasi') && $bayar;

    $ket = match ($status) {
        'Diproses' => 'Admin sedang memeriksa pesanan dan ketersediaan produk.',
        'Disetujui' => 'Pesanan telah disetujui admin.',
        'Dibayar' => 'Pembayaran telah dikonfirmasi.',
        'Disiapkan' => $antar
            ? 'Produk sedang disiapkan untuk dikirim.'
            : 'Produk sedang disiapkan untuk diambil.',
        'Dikirim' => 'Pesanan sedang dalam perjalanan menuju alamat tujuan.',
        'Selesai' => $antar
            ? 'Pesanan telah selesai diterima.'
            : 'Pesanan telah selesai diambil.',
        'Ditolak' => 'Pesanan tidak dapat diproses oleh admin.',
        'Dibatalkan' => 'Pesanan telah dibatalkan.',
        default => 'Status pesanan sedang diperbarui.',
    };
@endphp

@section('judul', $baruKonfirmasi ? 'Pesanan Selesai' : 'Konfirmasi Pesanan')
@section('subjudul', $baruKonfirmasi ? 'Pilihanmu sudah dikonfirmasi.' : 'Status konfirmasi pesananmu dari admin: diproses, disetujui, atau ditolak.')

@section('isi')
@if ($baruKonfirmasi)
    <div class="card tbl-card" style="text-align:center">
        <h2 class="h2" style="font-size:22px;margin:0 0 6px">Terima kasih, pesanan #{{ $item->no_pesanan }} selesai</h2>
        <p class="sec-sub">{{ $daftar }} · Total {{ $rp($item->total) }}</p>
        <p class="sec-sub">Pembayaran: {{ $namaBayar }} · Pengiriman: {{ $namaKirim }}</p>
        <div class="btns">
            <a class="btn btn-p" href="{{ route('beranda') }}">Kembali ke Beranda</a>
            <a class="btn btn-o" href="{{ route('katalog') }}">Pesan Lagi</a>
        </div>
    </div>
@else
    <div class="card tbl-card">
        <div class="chips" style="margin-bottom:18px">
            <a class="chip on" href="{{ route('pesanan.show', $item) }}">Pesanan Produk Olahan</a>
            <a class="chip" href="{{ $permohonan ? route('permohonan.show', $permohonan) : route('katalog') }}">Permohonan Bibit &amp; Hijauan</a>
        </div>

        <div class="cur-head">
            <div>
                <div class="sub" style="font-size:13px;margin:0">Pesananmu · {{ $daftar }}</div>
                <div style="font-size:26px;font-weight:800;color:#1F2D13">#{{ $item->no_pesanan }}</div>
                <div class="sub" style="font-size:13px;margin:4px 0 0">
                    {{ $status === 'Dibatalkan' ? 'Pesanan dibatalkan. Stok dikembalikan dan admin sudah diberi tahu.' : 'Total '.$rp($item->total).' · '.$ket }}
                </div>
                @if ($item->estimasi_tanggal && ! in_array($status, ['Selesai', 'Ditolak', 'Dibatalkan'], true))
                    <div style="font-size:14px;font-weight:700;color:#1F2D13;margin-top:6px">
                        {{ $antar ? 'Estimasi tiba' : 'Estimasi siap diambil' }}: {{ $item->estimasi_tanggal->translatedFormat('d M Y') }}
                    </div>
                @endif
            </div>

            <div class="flexrow">
                @if ($status === 'Diproses')
                    <a class="btn btn-p btn-s" href="{{ route('pesanan.show', $item) }}">Lihat Status Terbaru</a>
                @elseif ($bisaPilih)
                    <a class="btn btn-p btn-s" href="{{ route('pembayaran.show', $item) }}">Lanjut ke Pembayaran</a>
                @elseif ($status === 'Ditolak')
                    <a class="btn btn-p btn-s" href="{{ route('katalog') }}">Pesan Ulang</a>
                @elseif ($status === 'Dibatalkan')
                    <span class="st-chip bad" style="font-size:14px;padding:8px 16px">Dibatalkan</span>
                @elseif ($bayar && $bayar->metode === 'transfer')
                    <a class="btn btn-p btn-s" href="{{ route('pembayaran.show', $item) }}">Lihat Pembayaran</a>
                @endif

                <a class="btn btn-wa btn-s" href="{{ route('chat.index') }}">Chat Admin</a>

                @if ($status === 'Dibatalkan')
                    <a class="btn btn-p btn-s" href="{{ route('katalog') }}">Pesan Lagi</a>
                @endif

                @if ($bolehBatal && ! $bisaPilih)
                    @include('pesanan.partials.batal')
                @endif
            </div>
        </div>

        @if ($status !== 'Dibatalkan')
            @php
                $tahapan = [
                    'Diproses',
                    'Disetujui',
                    'Disiapkan',
                ];

                if ($bayar && $bayar->metode === 'transfer') {
                    array_splice($tahapan, 2, 0, ['Dibayar']);
                }

                if ($antar) {
                    $tahapan[] = 'Dikirim';
                }

                $tahapan[] = 'Selesai';

                $urutanStatus = array_search($status, $tahapan, true);
                $ditolak = $status === 'Ditolak';
            @endphp

            <ol class="track" style="grid-template-columns:repeat({{ count($tahapan) }},1fr)">
                @foreach ($tahapan as $index => $tahap)
                    @php
                        $selesai = $urutanStatus !== false && $index < $urutanStatus;
                        $aktif = $urutanStatus !== false && $index === $urutanStatus;
                    @endphp

                    <li class="ts {{ $selesai ? 'done' : ($aktif ? 'cur' : '') }}">
                        <span class="c">
                            @if ($selesai)
                                @include('partials.ikon', ['n' => 'centang'])
                            @elseif ($aktif)
                                <i></i>
                            @endif
                        </span>

                        <b>{{ $tahap }}</b>

                        <small>
                            @if ($aktif)
                                {{ $ket }}
                            @elseif ($selesai)
                                Tahap selesai
                            @endif
                        </small>
                    </li>
                @endforeach
            </ol>

            @if ($ditolak)
                <p class="alr">{{ $ket }}</p>
            @endif
        @endif
    </div>

    @if ($status === 'Ditolak')
        <div class="card tbl-card">
            <h2 class="h2" style="font-size:22px;margin:0 0 10px">Alasan penolakan</h2>
            <div class="alr">{{ $item->alasan_penolakan }} Stok pesanan ini sudah dikembalikan.</div>
        </div>
    @elseif ($status !== 'Dibatalkan')
        <form method="POST" action="{{ route('pesanan.konfirmasi', $item) }}" id="pilihan" style="display:contents">
            @csrf

            @php
                $bagian = [
                    ['Pembayaran', 'Pembayaran', 'Transfer atau COD.', 'Pilih cara bayar.', 'metode', $bayar?->metode, [
                        'transfer' => ['Transfer', 'Transfer bank, lalu unggah bukti pembayaran'],
                        'cod' => ['COD (bayar tunai)', 'Tunai saat pick up atau saat pesanan diterima'],
                    ]],
                    ['Pengiriman', 'Pengiriman opsi', 'Pesan antar atau ambil di tempat.', 'Pilih cara menerima pesanan.', 'metode_pengiriman', ($disetujui && ! $bisaPilih) ? $item->metode_pengiriman : null, [
                        'ekspedisi' => ['Pesan antar', 'Dikirim ke alamatmu, ongkir dihitung admin'],
                        'ambil_sendiri' => ['Pickup / ambil di tempat', 'Ambil di BBPTUHPT Baturraden, 08.00 – 15.30'],
                    ]],
                ];
            @endphp

            @foreach ($bagian as [$judulKunci, $judulBuka, $subKunci, $subBuka, $nama, $terpilih, $opsi])
                <div class="card tbl-card {{ $disetujui ? '' : 'lockwrap' }}">
                    <h2 class="h2" style="font-size:22px;margin:0 0 6px">{{ $disetujui ? $judulBuka : $judulKunci }}</h2>

                    @unless ($disetujui)
                        <p class="lockn">Tersedia setelah pesanan disetujui.</p>
                    @endunless

                    <p class="sec-sub">{{ ! $disetujui ? $subKunci : ($bisaPilih ? $subBuka : 'Metode yang kamu pilih.') }}</p>

                    <div class="{{ $disetujui ? '' : 'lock' }}">
                        <div class="opts">
                            @foreach ($opsi as $nilai => [$label, $ket2])
                                <label class="opt {{ $terpilih === $nilai ? 'sel' : '' }}">
                                    <input
                                        type="radio"
                                        name="{{ $nama }}"
                                        value="{{ $nilai }}"
                                        @checked($terpilih === $nilai)
                                        @disabled(! $bisaPilih)
                                        required
                                    >
                                    <span>
                                        <b>{{ $label }}</b>
                                        <small>{{ $ket2 }}</small>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach

            @if ($disetujui)
                <div class="card tbl-card" data-info="ekspedisi" @if ($bisaPilih || ! $antar) hidden @endif>
                    <h2 class="h2" style="font-size:22px;margin:0 0 6px">Pengiriman ke alamatmu</h2>
                    <div class="tbl-wrap">
                        <table class="tbl">
                            <tbody>
                                <tr>
                                    <td><b>Alamat tujuan</b></td>
                                    <td>{{ $item->alamat_kirim ?: auth()->user()->alamat }}</td>
                                </tr>
                                <tr>
                                    <td><b>Estimasi tiba</b></td>
                                    <td>{{ $item->estimasi_tanggal?->translatedFormat('d M Y') ?? $item->ekspedisi?->estimasi ?? 'Diberi tahu admin' }}</td>
                                </tr>
                                <tr>
                                    <td><b>Ongkos kirim</b></td>
                                    <td>{{ (float) $item->ongkos_kirim > 0 ? $rp($item->ongkos_kirim) : 'Dihitung admin' }}</td>
                                </tr>
                                @if ($item->no_resi)
                                    <tr>
                                        <td><b>No. resi</b></td>
                                        <td>{{ $item->no_resi }}</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card tbl-card" data-info="ambil_sendiri" @if ($bisaPilih || $antar) hidden @endif>
                    <h2 class="h2" style="font-size:22px;margin:0 0 6px">Pick Up di BBPTUHPT Baturraden</h2>
                    <div class="tbl-wrap">
                        <table class="tbl">
                            <tbody>
                                <tr>
                                    <td><b>Lokasi</b></td>
                                    <td>Jl. Peternakan No. 1, Baturraden</td>
                                </tr>
                                <tr>
                                    <td><b>Estimasi siap diambil</b></td>
                                    <td>{{ $item->estimasi_tanggal?->translatedFormat('D, d M Y') ?? 'Diberi tahu admin' }}</td>
                                </tr>
                                <tr>
                                    <td><b>Jam pengambilan</b></td>
                                    <td>08.00 – 15.30 WIB, hari kerja</td>
                                </tr>
                                <tr>
                                    <td><b>Yang dibawa</b></td>
                                    <td>KTP asli dan nomor pesanan #{{ $item->no_pesanan }}</td>
                                </tr>
                                @if ($item->no_antrean)
                                    <tr>
                                        <td><b>No. antrean</b></td>
                                        <td>{{ $item->no_antrean }}</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            @if ($bisaPilih)
                <div class="card tbl-card">
                    <p class="sec-sub" style="text-align:center">Sudah pilih cara bayar dan pengiriman? Klik tombol di bawah.</p>
                    <button type="submit" class="btn btn-p" style="width:100%;border:0;cursor:pointer;font-family:inherit">Konfirmasi Pesanan</button>
                </div>

                <script>
                    document.getElementById('pilihan').addEventListener('change', function (e) {
                        var f = this;

                        f.querySelectorAll('.opt input').forEach(function (r) {
                            r.closest('.opt').classList.toggle('sel', r.checked);
                        });

                        if (e.target.name === 'metode_pengiriman') {
                            f.querySelectorAll('[data-info]').forEach(function (c) {
                                c.hidden = c.dataset.info !== e.target.value;
                            });
                        }
                    });
                </script>
            @endif
        </form>
    @endif
@endif
@endsection