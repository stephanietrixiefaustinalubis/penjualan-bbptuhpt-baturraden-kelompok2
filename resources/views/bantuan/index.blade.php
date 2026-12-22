@extends('layouts.app')

@section('judul', 'Bantuan')

@section('isi')
<h1>Bantuan</h1>
<p class="sub">Jawaban untuk pertanyaan yang sering muncul.</p>

<h2>Pertanyaan umum</h2>

<details>
    <summary>Bagaimana cara membeli bibit sapi, kambing, dan hijauan pakan?</summary>
    <p>Bibit sapi, kambing, dan hijauan pakan tidak dijual lewat keranjang. Buka halaman detail produk, tekan Ajukan Permohonan, lalu isi form dan unggah persyaratannya. Surat balasan dari Kepala Balai terbit paling lambat 5 hari kerja. Jika disetujui, petugas menelepon untuk info stok dan waktu pengambilan, paling lambat 5 hari kerja. Setelah itu kamu menandatangani kontrak kerja sama, membayar lewat Transfer atau COD, lalu menerima bibit atau hijauan beserta dokumennya saat serah terima.</p>
</details>

<details>
    <summary>Bagaimana alur pemesanan produk olahan (susu dan yogurt)?</summary>
    <p>Pilih produk di katalog, tentukan varian, masukkan ke keranjang, lalu checkout dan isi data pembeli. Admin mengonfirmasi stok dan ongkos kirim. Setelah itu kamu membayar dan mengunggah bukti transfer. Pesanan lalu dikirim.</p>
</details>

<details>
    <summary>Apa arti tiap status pesanan?</summary>
    <p>Diproses: admin mengecek stok dan ongkir. Disetujui: pesanan disetujui, pilih cara bayar dan pengiriman. Dibayar: pembayaran terverifikasi atau tunai sudah diterima. Disiapkan: pesanan sedang disiapkan. Dikirim: pesanan dalam pengiriman atau siap diambil. Selesai: pesanan sudah diterima. Ditolak atau Dibatalkan: pesanan tidak dilanjutkan.</p>
</details>

<details>
    <summary>Kapan saya harus membayar?</summary>
    <p>Setelah admin mengonfirmasi dan status menjadi Disetujui. Batas waktunya 24 jam, hitung mundurnya tampil di halaman Pembayaran.</p>
</details>

<details>
    <summary>Bagaimana cara membayar?</summary>
    <p>Ada dua metode: transfer bank (unggah bukti pembayaran di halaman Pembayaran) atau COD secara tunai. Aturan yang sama berlaku untuk bibit sapi, kambing, dan hijauan setelah kontrak ditandatangani.</p>
</details>

<details>
    <summary>Bagaimana jika batas waktu bayar lewat?</summary>
    <p>Hubungi admin lewat Chat Admin. Admin dapat memperpanjang batas waktunya.</p>
</details>

<details>
    <summary>Bisakah saya melihat ternak langsung?</summary>
    <p>Bisa. Buat janji lewat Chat Admin untuk melihat ternak di kandang.</p>
</details>

<details>
    <summary>Bagaimana membatalkan pesanan?</summary>
    <p>Buka Status Pesanan lalu tekan Batalkan Pesanan. Pembatalan hanya bisa selama belum ada bukti pembayaran yang diunggah.</p>
</details>

<div class="kartu">
    <h2>Masih butuh bantuan?</h2>
    <p>Tanya admin langsung.</p>
    @auth
        <p><a href="{{ route('chat.index') }}">Chat Admin</a></p>
    @else
        <p><a href="{{ route('masuk') }}">Masuk</a> dulu untuk memakai Chat Admin.</p>
    @endauth
    <p>Telepon: 0895-0511-1118</p>
    <p>Jam: 08.00–15.30</p>
    <p>Lokasi: Jl. Peternakan No. 1, Baturraden</p>
</div>
@endsection