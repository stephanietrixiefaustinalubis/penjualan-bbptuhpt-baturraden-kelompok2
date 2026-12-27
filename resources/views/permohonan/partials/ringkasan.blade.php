@php
    $jenis = request()->segment(2);
    $isi = session("permohonan_{$jenis}", []);
@endphp
<aside class="kartu">
    <h3>Ringkasan Permohonan</h3>
    <dl class="pm-rinci">
        <dt>Jenis</dt><dd>{{ ucfirst($jenis) }}</dd>
        <dt>Jumlah</dt><dd>{{ $isi['jumlah'] ?? '-' }} {{ isset($isi['jumlah']) ? ($jenis === 'bibit' ? 'ekor' : \App\Models\Produk::find($isi['id_produk'] ?? null)?->satuan) : '' }}</dd>
        <dt>Berkas</dt><dd>{{ count($isi['berkas'] ?? []) }} jenis diunggah</dd>
    </dl>
    <p class="pm-catatan">Setelah dikirim, surat balasan diterbitkan paling lambat 5 hari kerja.</p>
</aside>