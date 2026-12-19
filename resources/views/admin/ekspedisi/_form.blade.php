<div class='grid'>
    <div>
        <label for='kurir'>Kurir</label>
        <input id='kurir' name='kurir' value='{{ old('kurir', $ekspedisi->kurir ?? '') }}' placeholder='JNE'>
        @error('kurir') <div class='error'>{{ $message }}</div> @enderror
    </div>
    <div>
        <label for='layanan'>Layanan</label>
        <input id='layanan' name='layanan' value='{{ old('layanan', $ekspedisi->layanan ?? '') }}' placeholder='REG'>
        @error('layanan') <div class='error'>{{ $message }}</div> @enderror
    </div>
    <div>
        <label for='estimasi'>Estimasi</label>
        <input id='estimasi' name='estimasi' value='{{ old('estimasi', $ekspedisi->estimasi ?? '') }}' placeholder='2-3 hari'>
        @error('estimasi') <div class='error'>{{ $message }}</div> @enderror
    </div>
    <div>
        <label for='biaya'>Biaya</label>
        <input id='biaya' type='number' min='0' step='0.01' name='biaya' value='{{ old('biaya', $ekspedisi->biaya ?? '') }}'>
        @error('biaya') <div class='error'>{{ $message }}</div> @enderror
    </div>
    <div>
        <label for='status_aktif'>Status</label>
        <select id='status_aktif' name='status_aktif'>
            <option value='1' @selected(old('status_aktif', $ekspedisi->status_aktif ?? 1) == 1)>Aktif</option>
            <option value='0' @selected(old('status_aktif', $ekspedisi->status_aktif ?? 1) == 0)>Nonaktif</option>
        </select>
        @error('status_aktif') <div class='error'>{{ $message }}</div> @enderror
    </div>
</div>