@include('permohonan.partials.langkah', ['aktif' => 2])
<div class="kolom-form">
<form method="POST" action="{{ route("permohonan.$jenis.data-diri.simpan") }}" enctype="multipart/form-data" class="card form" style="gap:18px">
    @csrf
    <h3>Data Diri</h3>
    <div class="f2">
        <div class="fld"><label for="nama">Nama lengkap <span class="rq">*</span></label><input id="nama" class="input" type="text" value="{{ $pengguna->nama_lengkap }}" readonly></div>
        <div class="fld"><label for="no_hp">Nomor HP yang bisa dihubungi <span class="rq">*</span></label><input id="no_hp" class="input" type="tel" name="no_hp" value="{{ old('no_hp', $pengguna->no_hp) }}" required></div>
    </div>
    <div class="fld"><label for="alamat">Alamat lengkap <span class="rq">*</span></label><textarea id="alamat" class="input" name="alamat" required>{{ old('alamat', $pengguna->alamat) }}</textarea></div>
    @include('permohonan.partials.unggah', ['nama' => 'ktp', 'label' => 'Foto KTP', 'wajib' => true, 'sudah' => $ktp, 'terima' => '.pdf,.jpg,.jpeg,.png',
        'ket' => $ktp ? 'Berhasil diunggah. Pastikan data pada KTP terbaca jelas.' : 'PDF, JPG, atau PNG · maksimal 2 MB'])
    <div class="nav2"><a class="btn btn-o" href="{{ route("permohonan.$jenis.syarat") }}">Kembali</a><button class="btn btn-p" type="submit">Lanjut: Kelengkapan Data</button></div>
</form>
</div>