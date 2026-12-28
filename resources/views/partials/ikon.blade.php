@php
// 1. Daftar gambar 
$gambar = [
    // Menu dan tombol
    'keranjang' => '<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M3 4h2.5l2.2 11h10.6l2-8H6.5"/>',
    'kosong' => '<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.6 12.4a2 2 0 0 0 2 1.6h8.2a2 2 0 0 0 2-1.5L21.5 8H6"/>',
    'turun' => '<path d="M6 9l6 6 6-6"/>',
    'panah' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
    'keluar' => '<path d="M9 21H5V3h4M16 17l5-5-5-5M21 12H9"/>',
    'cari' => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>',
    'centang' => '<path d="M5 12l5 5 9-10"/>',
    'centang_besar' => '<path d="M20 6L9 17l-5-5"/>',
    'silang' => '<path d="M6 6l12 12M18 6L6 18"/>',
    'unggah' => '<path d="M12 16V4M7 9l5-5 5 5"/><path d="M4 16v3a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3"/>',
    'lampir' => '<path d="M20 11l-8.5 8.5a5 5 0 0 1-7-7L13 4a3.3 3.3 0 0 1 4.7 4.7l-8.5 8.5a1.7 1.7 0 0 1-2.4-2.4L14 7"/>',
    'kirim' => '<path d="M4 12l16-8-6 16-3-7z"/><path d="M11 13l9-9"/>',
    'simpan' => '<path d="M12 20s-8-5-8-11a4.5 4.5 0 0 1 8-2.5A4.5 4.5 0 0 1 20 9c0 6-8 11-8 11z"/>',
    'bagikan' => '<circle cx="6" cy="12" r="2.4"/><circle cx="18" cy="6" r="2.4"/><circle cx="18" cy="18" r="2.4"/><path d="M8.2 11l7.6-4M8.2 13l7.6 4"/>',

    // Produk dan informasi
    'sapi' => '<path d="M3 7l9-4 9 4v10l-9 4-9-4z"/><path d="M3 7l9 4 9-4M12 11v10"/>',
    'daun' => '<path d="M5 19c0-8 5-14 15-14 0 10-6 15-14 15"/><path d="M5 19c3-4 6-6 10-8"/>',
    'segar' => '<path d="M5 19c0-8 5-13 14-14 0 9-5 14-14 14z"/><path d="M5 19l8-8"/>',
    'kotak' => '<path d="M21 8l-9-5-9 5v8l9 5 9-5z"/><path d="M3 8l9 5 9-5M12 13v8"/>',
    'tas' => '<path d="M3 6h11v10H3zM14 9h4l3 3v4h-7"/><circle cx="7" cy="18" r="1.8"/><circle cx="17" cy="18" r="1.8"/>',
    'sehat' => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>',
    'surat' => '<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
    'truk' => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/>',
    'jam' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    'berat' => '<path d="M6 20h12l-1.5-12h-9z"/><circle cx="12" cy="5.5" r="2.5"/>',
    'jk' => '<circle cx="10" cy="14" r="5"/><path d="M14 10l6-6M15 4h5v5"/>',
    'telp' => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a1 1 0 0 1-1 1A16 16 0 0 1 4 5a1 1 0 0 1 1-1z"/>',
    'pin' => '<path d="M12 21s7-6 7-12a7 7 0 0 0-14 0c0 6 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/>',
    'rw_pmh' => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/>',
];

// 2. Nama ikon => [ukuran, tebal garis, gambar yang dipakai]
$ikon = [
    'keranjang' => [20, 1.8, 'keranjang'],
    'kosong' => [38, 1.8, 'kosong'],
    'turun' => [16, 2, 'turun'],
    'panah' => [16, 2, 'panah'],
    'keluar' => [18, 1.8, 'keluar'],
    'cari' => [22, 1.8, 'cari'],
    'centang' => [18, 3, 'centang'],
    'cek' => [13, 3, 'centang'],
    'ok' => [18, 3, 'centang'],
    'ok_besar' => [40, 3, 'centang'],
    'berkas_ok' => [26, 2.4, 'centang'],
    'centang_besar' => [14, 1.8, 'centang_besar'],
    'silang' => [18, 3, 'silang'],
    'unggah' => [26, 2, 'unggah'],
    'lampir' => [20, 1.8, 'lampir'],
    'kirim' => [20, 1.8, 'kirim'],
    'simpan' => [22, 1.8, 'simpan'],
    'bagikan' => [22, 1.8, 'bagikan'],
    'sapi' => [24, 1.8, 'sapi'],
    'pesanan' => [18, 1.8, 'sapi'],
    'daun' => [24, 1.8, 'daun'],
    'daun2' => [16, 2, 'segar'],
    'segar' => [14, 2, 'segar'],
    'kotak' => [14, 2, 'kotak'],
    'rw_ord' => [22, 1.8, 'kotak'],
    'tas' => [24, 1.8, 'tas'],
    'mata' => [22, 1.8, 'tas'],
    'truk_s' => [18, 1.8, 'tas'],
    'sehat' => [22, 1.8, 'sehat'],
    'surat' => [22, 1.8, 'surat'],
    'mata2' => [20, 1.8, 'surat'],
    'truk' => [22, 1.8, 'truk'],
    'chat' => [20, 1.8, 'truk'],
    'jam3' => [18, 1.8, 'truk'],
    'jam' => [14, 2, 'jam'],
    'jam2' => [18, 1.8, 'jam'],
    'berat' => [14, 2, 'berat'],
    'jk' => [14, 2, 'jk'],
    'telp' => [18, 1.8, 'telp'],
    'pin' => [18, 1.8, 'pin'],
    'rw_pmh' => [22, 1.8, 'rw_pmh'],
    'ajukan' => [20, 1.8, 'rw_pmh'],
];

[$ukuran, $tebal, $nama] = $ikon[$n] ?? [0, 0, null];
@endphp

@if($nama)<svg
    @if($n === 'ok') style="width:44px;height:44px" @endif
    width="{{ $ukuran }}"
    height="{{ $ukuran }}"
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    stroke-width="{{ $tebal }}"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true"
>{!! $gambar[$nama] !!}
</svg>@endif