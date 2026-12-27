@include('permohonan.partials.langkah', ['aktif' => 3])
@php($lama = fn (string $n) => collect($berkas[$n] ?? [])->pluck('asli')->join(', '))
<div class="kolom-form">
<form method="POST" action="{{ route("permohonan.$jenis.kelengkapan.simpan") }}" enctype="multipart/form-data" class="card form" style="gap:18px">
    @csrf
    <h3>Kelengkapan Data Permohonan</h3>
    @include('permohonan.partials.unggah', ['nama' => 'surat_permohonan', 'label' => 'Surat Rekomendasi Dinas (tanda tangan mengetahui Dinas)', 'wajib' => true, 'sudah' => $lama('surat_permohonan'), 'terima' => '.pdf,.jpg,.jpeg,.png', 'ket' => 'PDF, JPG, atau PNG · maksimal 2 MB'])
    @include('permohonan.partials.unggah', ['nama' => 'perkumpulan', 'label' => 'Surat Keterangan Mengetahui Perkumpulan / asosiasi peternak atau cluster (ditandatangani)', 'wajib' => false, 'sudah' => $lama('perkumpulan'), 'terima' => '.pdf,.jpg,.jpeg,.png', 'ket' => 'PDF, JPG, atau PNG · maksimal 2 MB'])
    @include('permohonan.partials.unggah', ['nama' => 'kandang', 'banyak' => true, 'label' => 'Foto Open Camera kandang dan pakan HPT', 'wajib' => true, 'sudah' => $lama('kandang'), 'terima' => '.jpg,.jpeg,.png', 'ket' => 'Foto langsung dari kamera: kandang dan hijauan pakan ternak. JPG atau PNG · maksimal 5 foto'])
    <div class="nav2"><a class="btn btn-o" href="{{ route("permohonan.$jenis.data-diri") }}">Kembali</a><button class="btn btn-p" type="submit">Lanjut: Pengajuan</button></div>
</form>
</div>