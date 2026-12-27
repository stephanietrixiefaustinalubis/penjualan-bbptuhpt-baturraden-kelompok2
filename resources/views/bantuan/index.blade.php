@extends('layouts.app')
@section('judul', 'Bantuan')
@section('subjudul', 'Jawaban untuk pertanyaan yang sering muncul.')
@section('isi')
<div class="row">
    <div class="card form col-main faqs">
        <h3>Pertanyaan umum</h3>
        <div class="q"><b>Bagaimana cara membeli bibit sapi, kambing, dan hijauan pakan?</b><p>Bibit sapi, kambing, dan hijauan pakan tidak dijual lewat keranjang. Buka halaman detail produk, tekan Ajukan Permohonan, lalu isi form dan unggah persyaratannya. Surat balasan dari Kepala Balai terbit paling lambat 5 hari kerja. Jika disetujui, petugas menelepon untuk info stok dan waktu pengambilan, paling lambat 5 hari kerja. Setelah itu kamu menandatangani kontrak kerja sama, membayar lewat Transfer atau COD, lalu menerima bibit atau hijauan beserta dokumennya saat serah terima.</p></div>
        <div class="q"><b>Bagaimana alur pemesanan produk olahan (susu dan yogurt)?</b><p>Pilih produk di katalog, tentukan varian, masukkan ke keranjang, lalu checkout dan isi data pembeli. Admin mengonfirmasi stok dan ongkos kirim. Setelah itu kamu membayar dan mengunggah bukti transfer. Pesanan lalu dikirim.</p></div>
        <div class="q"><b>Apa arti tiap status pesanan?</b><p>Diproses: admin mengecek stok dan ongkir. Disetujui: pesanan disetujui, pilih cara bayar dan pengiriman. Dibayar: pembayaran terverifikasi atau tunai sudah diterima. Disiapkan: pesanan sedang disiapkan. Dikirim: pesanan dalam pengiriman atau siap diambil. Selesai: pesanan sudah diterima. Ditolak atau Dibatalkan: pesanan tidak dilanjutkan.</p></div>
        <div class="q"><b>Kapan saya harus membayar?</b><p>Setelah admin mengonfirmasi dan status menjadi Disetujui. Batas waktunya 24 jam, hitung mundurnya tampil di halaman Pembayaran.</p></div>
        <div class="q"><b>Bagaimana cara membayar?</b><p>Ada dua metode: transfer bank (unggah bukti pembayaran di halaman Pembayaran) atau COD secara tunai. Aturan yang sama berlaku untuk bibit sapi, kambing, dan hijauan setelah kontrak ditandatangani.</p></div>
        <div class="q"><b>Bagaimana jika batas waktu bayar lewat?</b><p>Hubungi admin lewat Chat Admin. Admin dapat memperpanjang batas waktunya.</p></div>
        <div class="q"><b>Bisakah saya melihat ternak langsung?</b><p>Bisa. Buat janji lewat Chat Admin untuk melihat ternak di kandang.</p></div>
        <div class="q"><b>Bagaimana membatalkan pesanan?</b><p>Buka Status Pesanan lalu tekan Batalkan Pesanan. Pembatalan hanya bisa selama belum ada bukti pembayaran yang diunggah.</p></div>
    </div>
    <aside class="card col-side">
        <h3 class="h2" style="font-size:20px">Masih butuh bantuan?</h3>
        <p class="sub">Tanya admin langsung.</p>
        @auth
            <a class="btn btn-wa" href="{{ route('chat.index') }}">Chat Admin</a>
        @else
            <a class="btn btn-p" href="{{ route('masuk') }}">Masuk</a>
            <p class="sub">Masuk dulu untuk memakai Chat Admin.</p>
        @endauth
        <div class="sum"><span>Telepon</span><b>0895-0511-1118</b></div>
        <div class="sum"><span>Jam</span><b>08.00–15.30</b></div>
        <div class="sum"><span>Lokasi</span><b>Jl. Peternakan No. 1, Baturraden</b></div>
    </aside>
</div>
@endsection
