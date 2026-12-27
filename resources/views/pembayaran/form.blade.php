@extends('layouts.app')
@section('judul', 'Pembayaran')
@section('subjudul', 'Transfer sesuai total, lalu unggah bukti pembayaran sebelum batas waktu.')
@section('isi')
@include('partials.tahapan', ['aktif' => 4])
@php($pilih = old('metode', 'transfer'))
<div class="row">
    <div class="col-main tumpuk">
        @if ($item->batas_bayar)
            @php($sisa = max(0, $item->batas_bayar->getTimestamp() - now()->getTimestamp()))
            <div class="card form">
                <h3>Batas waktu pembayaran</h3>
                <div class="angka" id="hitung" data-sisa="{{ $sisa }}">{{ sprintf('%02d:%02d:%02d', intdiv($sisa, 3600), intdiv($sisa % 3600, 60), $sisa % 60) }}</div>
                <p class="sub">Bayar sebelum {{ $item->batas_bayar->format('d M Y, H.i') }}. Lewat batas, pesanan perlu dikonfirmasi ulang oleh admin.</p>
            </div>
        @endif

        <form method="POST" action="{{ route('pembayaran.store', $item) }}" enctype="multipart/form-data" class="card form">
            @csrf
            <h3>Metode bayar</h3>
            @if ($ditolak)<div class="note bad">Bukti sebelumnya ditolak: {{ $ditolak->keterangan }}</div>@endif
            <label class="opt"><input type="radio" name="metode" value="transfer" @checked($pilih === 'transfer')>
                <span><b>Transfer bank</b><small>Bank BCA</small></span></label>
            <div data-untuk="transfer">@include('pembayaran.partials.rekening')</div>
            <label class="opt"><input type="radio" name="metode" value="cod" @checked($pilih === 'cod')>
                <span><b>COD</b><small>Tunai saat pick up di BBPTUHPT atau saat pesanan diterima</small></span></label>

            <div class="kotak" data-untuk="transfer">
                <h3>Unggah bukti transfer</h3>
                <label class="unggah" for="file_bukti">
                    <span id="nama-file">Pilih file bukti transfer</span>
                    <small>JPG, PNG, atau PDF · maksimal 2 MB</small>
                    <span class="btn btn-o btn-s">Pilih File</span>
                    <input type="file" class="sr-only" id="file_bukti" name="file_bukti" accept=".jpg,.jpeg,.png,.pdf">
                </label>
            </div>
            <div class="kotak" data-untuk="cod">
                <h3>Lokasi pembayaran</h3>
                <div class="unggah"><b>BBPTUHPT Baturraden</b><small>Jl. Peternakan No. 1, Baturraden · 08.00–15.30 WIB</small></div>
            </div>
            <button class="btn btn-p" type="submit" id="kirim">Kirim Bukti Pembayaran</button>
        </form>
    </div>
    @include('pembayaran.partials.rincian')
</div>
<script>
    (function () {
        function atur() {
            var metode = document.querySelector('input[name="metode"]:checked').value;
            document.querySelectorAll('[data-untuk]').forEach(function (el) {
                el.style.display = el.dataset.untuk === metode ? '' : 'none';
            });
            document.getElementById('kirim').textContent = metode === 'cod' ? 'Konfirmasi COD' : 'Kirim Bukti Pembayaran';
        }
        document.querySelectorAll('input[name="metode"]').forEach(function (r) { r.addEventListener('change', atur); });
        atur();

        document.getElementById('file_bukti').addEventListener('change', function () {
            document.getElementById('nama-file').textContent = this.files[0] ? this.files[0].name : 'Pilih file bukti transfer';
        });

        var el = document.getElementById('hitung');
        if (el) {
            var akhir = Date.now() + Number(el.dataset.sisa) * 1000;
            var dua = function (n) { return String(n).padStart(2, '0'); };
            setInterval(function () {
                var s = Math.max(0, Math.round((akhir - Date.now()) / 1000));
                el.textContent = dua(Math.floor(s / 3600)) + ':' + dua(Math.floor(s % 3600 / 60)) + ':' + dua(s % 60);
            }, 1000);
        }
    })();
</script>
@endsection