
@extends('layouts.admin')

@section('judul', $item->no_pesanan)

@section('isi')
@php
    $rp = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.');

    $keteranganStatus = match ($item->status) {
        'Diproses' => 'Pesanan sedang menunggu pemeriksaan dan validasi admin.',
        'Disetujui' => 'Pesanan telah disetujui dan menunggu proses selanjutnya.',
        'Dibayar' => 'Pembayaran transfer telah dikonfirmasi.',
        'Disiapkan' => $item->metode_pengiriman === 'ekspedisi'
            ? 'Produk sedang disiapkan untuk dikirim kepada pelanggan.'
            : 'Produk sedang disiapkan untuk diambil pelanggan.',
        'Dikirim' => 'Pesanan sedang dalam perjalanan menuju alamat pelanggan.',
        'Selesai' => 'Pesanan telah selesai diterima atau diambil pelanggan.',
        'Ditolak' => 'Pesanan ditolak oleh admin.',
        'Dibatalkan' => 'Pesanan telah dibatalkan.',
        default => 'Status pesanan sedang diperbarui.',
    };
@endphp

<div class="hd">
    <div>
        <h1 class="t">{{ $item->no_pesanan }}</h1>
        <p>Status: <span class="pill info">{{ $item->status }}</span></p>
        <p>{{ $keteranganStatus }}</p>
    </div>
    <div>
        <a class="b b-o" href="{{ route('admin.pesanan.index') }}">Kembali ke daftar</a>
    </div>
</div>

<div class="grid g32">
    <div>
        <div class="card">
            <div class="ch"><h2>Pelanggan</h2></div>
            <div class="kv">
                <span>Nama</span><b>{{ $item->nama_penerima }}</b>
                <span>No. HP</span><b>{{ $item->no_hp }}</b>
                <span>Pengiriman</span><b>{{ $item->metode_pengiriman === 'ekspedisi' ? 'Antar ke alamat' : 'Ambil sendiri' }}</b>
                <span>Alamat</span><b>{{ $item->alamat_kirim ?? '-' }}</b>
                <span>Catatan</span><b>{{ $item->catatan ?? '-' }}</b>
            </div>
        </div>

        <div class="card">
            <div class="ch"><h2>Isi pesanan</h2></div>
            <div class="tblw">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($item->itemPesanan as $i)
                            <tr>
                                <td>
                                    {{ $i->produk->nama_produk }}
                                    {{ collect([$i->ukuran, $i->rasa])->filter()->implode(' · ') }}
                                </td>
                                <td>{{ $rp($i->harga_satuan) }}</td>
                                <td>{{ $i->jumlah }}</td>
                                <td>{{ $rp($i->subtotal) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="r">
                Ongkos kirim {{ $rp($item->ongkos_kirim) }} ·
                <b>Total {{ $rp($item->total) }}</b>
            </p>
        </div>
    </div>

    <div>
        @if ($item->status === 'Diproses')
            <form method="POST" action="{{ route('admin.pesanan.setujui', $item) }}" class="card">
                @csrf
                <div class="ch"><h2>Validasi</h2></div>

                @if ($item->metode_pengiriman === 'ekspedisi')
                    <div class="fld">
                        <label for="id_ekspedisi">Ekspedisi</label>
                        <select class="inp" id="id_ekspedisi" name="id_ekspedisi" required>
                            <option value="">Pilih layanan</option>
                            @foreach ($ekspedisi as $e)
                                <option value="{{ $e->id_ekspedisi }}">
                                    {{ $e->kurir }} {{ $e->layanan }} - {{ $rp($e->biaya) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <button class="b b-p" type="submit">Validasi Pesanan</button>
            </form>

            <form method="POST" action="{{ route('admin.pesanan.tolak', $item) }}" class="card">
                @csrf
                <div class="fld">
                    <label for="alasan_penolakan">Alasan penolakan (dikirim ke pelanggan)</label>
                    <textarea class="inp" id="alasan_penolakan" name="alasan_penolakan" rows="3" required></textarea>
                </div>
                <button class="b b-d" type="submit">Tolak &amp; Kembalikan Stok</button>
            </form>
        @endif

        @if ($item->status === 'Disetujui' && ! $lanjutan)
            <div class="card">
                <div class="ch"><h2>Status &amp; antrean</h2></div>
                <p>Menunggu pelanggan memilih COD, atau pembayaran transfernya diverifikasi di menu Transaksi.</p>
            </div>
        @endif

        @if ($lanjutan)
            <form method="POST" action="{{ route('admin.pesanan.pengiriman', $item) }}" class="card">
                @csrf
                <div class="ch"><h2>Status &amp; antrean</h2></div>

                <div class="fld">
                    <label for="status">Status</label>
                    <select class="inp" id="status" name="status">
                        @foreach ($lanjutan as $s)
                            <option @selected($item->status === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>

                @if ($item->metode_pengiriman === 'ekspedisi')
                    <div class="fld">
                        <label for="no_resi">No. resi</label>
                        <input class="inp" id="no_resi" name="no_resi" placeholder="Otomatis jika dikosongkan" placeholder="Otomatis jika dikosongkan" value="{{ $item->no_resi }}">
                    </div>
                @else
                    <div class="fld">
                        <label for="no_antrean">No. antrean</label>
                        <input class="inp" id="no_antrean" name="no_antrean" placeholder="Otomatis jika dikosongkan" placeholder="Otomatis jika dikosongkan" value="{{ $item->no_antrean }}">
                    </div>
                @endif

                <div class="fld">
                    <label for="estimasi_tanggal">Estimasi tanggal</label>
                    <input
                        class="inp"
                        type="date"
                        id="estimasi_tanggal"
                        name="estimasi_tanggal"
                        value="{{ $item->estimasi_tanggal?->format('Y-m-d') }}"
                    >
                </div>

                <button class="b b-p" type="submit">Simpan Status</button>
            </form>
        @endif
    </div>
</div>
@endsection
