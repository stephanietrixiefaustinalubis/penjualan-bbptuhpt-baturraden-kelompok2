    <div class="field"><label for="id_ekspedisi">Ekspedisi</label>
        {{-- TODO: ganti input angka ini dengan <select> dari data tabel ekspedisi --}}
        <input type="number" id="id_ekspedisi" name="id_ekspedisi" value="{{ old('id_ekspedisi', $item->id_ekspedisi ?? '') }}"></div>
    <div class="field"><label for="nama_penerima">Nama penerima</label>
        <input type="text" id="nama_penerima" name="nama_penerima" value="{{ old('nama_penerima', $item->nama_penerima ?? '') }}"></div>
    <div class="field"><label for="no_hp">No hp</label>
        <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $item->no_hp ?? '') }}"></div>
    <div class="field"><label for="alamat_kirim">Alamat kirim</label>
        <textarea id="alamat_kirim" name="alamat_kirim" rows="3">{{ old('alamat_kirim', $item->alamat_kirim ?? '') }}</textarea></div>
    <div class="field"><label for="catatan">Catatan</label>
        <textarea id="catatan" name="catatan" rows="3">{{ old('catatan', $item->catatan ?? '') }}</textarea></div>
    <div class="field"><label for="metode_pengiriman">Metode pengiriman</label>
        <select id="metode_pengiriman" name="metode_pengiriman"><option value="ekspedisi" @selected(old('metode_pengiriman', $item->metode_pengiriman ?? '') === 'ekspedisi')>ekspedisi</option><option value="ambil_sendiri" @selected(old('metode_pengiriman', $item->metode_pengiriman ?? '') === 'ambil_sendiri')>ambil_sendiri</option></select></div>
