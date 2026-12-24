{{-- Isian produk, dipakai create dan edit. Butuh: $item, $kategori --}}
<div class="grid g3">
    <div class="fld">
        <label for="id_kategori">Kategori</label>
        <select id="id_kategori" class="inp" name="id_kategori" required>
            <option value="">Pilih kategori</option>
            @foreach ($kategori as $k)
                <option value="{{ $k->id_kategori }}" @selected(old('id_kategori', $item->id_kategori) == $k->id_kategori)>{{ $k->nama_kategori }}</option>
            @endforeach
        </select>
    </div>
    <div class="fld">
        <label for="cara_jual">Cara jual</label>
        <select id="cara_jual" class="inp" name="cara_jual">
            <option value="pesan" @selected(old('cara_jual', $item->cara_jual) === 'pesan')>Keranjang (olahan)</option>
            <option value="permohonan" @selected(old('cara_jual', $item->cara_jual) === 'permohonan')>Permohonan (bibit dan hijauan)</option>
        </select>
    </div>
    <div class="fld">
        <label for="sku">SKU</label>
        <input id="sku" class="inp" name="sku" value="{{ old('sku', $item->sku) }}" required>
    </div>
</div>

<div class="fld">
    <label for="nama_produk">Nama produk</label>
    <input id="nama_produk" class="inp" name="nama_produk" value="{{ old('nama_produk', $item->nama_produk) }}" required>
</div>

<div class="fld">
    <label for="deskripsi">Deskripsi</label>
    <textarea id="deskripsi" class="inp" name="deskripsi" rows="4">{{ old('deskripsi', $item->deskripsi) }}</textarea>
</div>

<div class="grid g3">
    <div class="fld">
        <label for="jenis_ras">Jenis / ras</label>
        <input id="jenis_ras" class="inp" name="jenis_ras" value="{{ old('jenis_ras', $item->jenis_ras) }}">
    </div>
    <div class="fld">
        <label for="satuan">Satuan (ekor, kg, botol, cup)</label>
        <input id="satuan" class="inp" name="satuan" value="{{ old('satuan', $item->satuan) }}" required>
    </div>
    <div class="fld">
        <label for="foto">Foto (maks. 5, JPG/PNG/WEBP, 2 MB)</label>
        <input id="foto" class="inp" type="file" name="foto[]" multiple accept="image/*">
    </div>
</div>

<label class="ck">
    <input type="checkbox" name="status_aktif" value="1" @checked(old('status_aktif', $item->status_aktif))>
    Aktif (tampil di katalog)
</label>