    <div class="field"><label for="id_produk">Produk</label>
        {{-- TODO: ganti input angka ini dengan <select> dari data tabel produk --}}
        <input type="number" id="id_produk" name="id_produk" value="{{ old('id_produk', $item->id_produk ?? '') }}"></div>
    <div class="field"><label for="jenis">Jenis</label>
        <select id="jenis" name="jenis"><option value="bibit" @selected(old('jenis', $item->jenis ?? '') === 'bibit')>bibit</option><option value="hijauan" @selected(old('jenis', $item->jenis ?? '') === 'hijauan')>hijauan</option></select></div>
    <div class="field"><label for="jumlah">Jumlah</label>
        <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah', $item->jumlah ?? '') }}"></div>
    <div class="field"><label for="satuan">Satuan</label>
        <select id="satuan" name="satuan"><option value="ekor" @selected(old('satuan', $item->satuan ?? '') === 'ekor')>ekor</option><option value="kg" @selected(old('satuan', $item->satuan ?? '') === 'kg')>kg</option></select></div>
    <div class="field"><label for="jenis_kelamin">Jenis kelamin</label>
        <select id="jenis_kelamin" name="jenis_kelamin"><option value="jantan" @selected(old('jenis_kelamin', $item->jenis_kelamin ?? '') === 'jantan')>jantan</option><option value="betina" @selected(old('jenis_kelamin', $item->jenis_kelamin ?? '') === 'betina')>betina</option></select></div>
    <div class="field"><label for="umur">Umur</label>
        <input type="text" id="umur" name="umur" value="{{ old('umur', $item->umur ?? '') }}"></div>
    <div class="field"><label for="catatan">Catatan</label>
        <textarea id="catatan" name="catatan" rows="3">{{ old('catatan', $item->catatan ?? '') }}</textarea></div>
