    <div class="field"><label for="id_kategori">Kategori</label>
        {{-- TODO: ganti input angka ini dengan <select> dari data tabel kategori --}}
        <input type="number" id="id_kategori" name="id_kategori" value="{{ old('id_kategori', $item->id_kategori ?? '') }}"></div>
    <div class="field"><label for="sku">Sku</label>
        <input type="text" id="sku" name="sku" value="{{ old('sku', $item->sku ?? '') }}"></div>
    <div class="field"><label for="nama_produk">Nama produk</label>
        <input type="text" id="nama_produk" name="nama_produk" value="{{ old('nama_produk', $item->nama_produk ?? '') }}"></div>
    <div class="field"><label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $item->deskripsi ?? '') }}</textarea></div>
    <div class="field"><label for="jenis_ras">Jenis ras</label>
        <input type="text" id="jenis_ras" name="jenis_ras" value="{{ old('jenis_ras', $item->jenis_ras ?? '') }}"></div>
    <div class="field"><label for="satuan">Satuan</label>
        <input type="text" id="satuan" name="satuan" value="{{ old('satuan', $item->satuan ?? '') }}"></div>
    <div class="field"><label for="stok">Stok</label>
        <input type="number" id="stok" name="stok" value="{{ old('stok', $item->stok ?? '') }}"></div>
    <div class="field"><label for="cara_jual">Cara jual</label>
        <select id="cara_jual" name="cara_jual"><option value="pesan" @selected(old('cara_jual', $item->cara_jual ?? '') === 'pesan')>pesan</option><option value="permohonan" @selected(old('cara_jual', $item->cara_jual ?? '') === 'permohonan')>permohonan</option></select></div>
    <div class="field"><label><input type="hidden" name="status_aktif" value="0"><input type="checkbox" name="status_aktif" value="1" @checked(old('status_aktif', $item->status_aktif ?? false))> Status aktif</label></div>
