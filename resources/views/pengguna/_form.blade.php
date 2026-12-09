    <div class="field"><label for="nama_lengkap">Nama lengkap</label>
        <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $item->nama_lengkap ?? '') }}"></div>
    <div class="field"><label for="no_hp">No hp</label>
        <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $item->no_hp ?? '') }}"></div>
    <div class="field"><label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $item->email ?? '') }}"></div>
    <div class="field"><label for="kota_kabupaten">Kota kabupaten</label>
        <input type="text" id="kota_kabupaten" name="kota_kabupaten" value="{{ old('kota_kabupaten', $item->kota_kabupaten ?? '') }}"></div>
    <div class="field"><label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" rows="3">{{ old('alamat', $item->alamat ?? '') }}</textarea></div>
    <div class="field"><label for="kata_sandi">Kata sandi</label>
        <input type="password" id="kata_sandi" name="kata_sandi" value="{{ '' }}"></div>
    <div class="field"><label for="peran">Peran</label>
        <select id="peran" name="peran"><option value="pelanggan" @selected(old('peran', $item->peran ?? '') === 'pelanggan')>pelanggan</option><option value="admin" @selected(old('peran', $item->peran ?? '') === 'admin')>admin</option><option value="petugas" @selected(old('peran', $item->peran ?? '') === 'petugas')>petugas</option></select></div>
    <div class="field"><label for="bagian">Bagian</label>
        <input type="text" id="bagian" name="bagian" value="{{ old('bagian', $item->bagian ?? '') }}"></div>
    <div class="field"><label for="status_akun">Status akun</label>
        <select id="status_akun" name="status_akun"><option value="aktif" @selected(old('status_akun', $item->status_akun ?? '') === 'aktif')>aktif</option><option value="nonaktif" @selected(old('status_akun', $item->status_akun ?? '') === 'nonaktif')>nonaktif</option></select></div>
