<div class='grid g2'>
    <div class="fld">
        <label for='kurir'>Kurir</label>
        <input class='inp' id='kurir' name='kurir' value='{{ old('kurir', $ekspedisi->kurir ?? '') }}' placeholder='JNE'>
        @error('kurir') <div class='galat'>{{ $message }}</div> @enderror
    </div>
    <div class="fld">
        <label for='layanan'>Layanan</label>
        <input class='inp' id='layanan' name='layanan' value='{{ old('layanan', $ekspedisi->layanan ?? '') }}' placeholder='REG'>
        @error('layanan') <div class='galat'>{{ $message }}</div> @enderror
    </div>
    <div class="fld">
        <label for='estimasi'>Estimasi</label>
        <input class='inp' id='estimasi' name='estimasi' value='{{ old('estimasi', $ekspedisi->estimasi ?? '') }}' placeholder='2-3 hari'>
        @error('estimasi') <div class='galat'>{{ $message }}</div> @enderror
    </div>
    <div class="fld">
        <label for='biaya'>Biaya</label>
        <input class='inp' id='biaya' type='number' min='0' step='0.01' name='biaya' value='{{ old('biaya', $ekspedisi->biaya ?? '') }}'>
        @error('biaya') <div class='galat'>{{ $message }}</div> @enderror
    </div>
    <div class="fld">
        <label for='status_aktif'>Status</label>
        <select class='inp' id='status_aktif' name='status_aktif'>
            <option value='1' @selected(old('status_aktif', $ekspedisi->status_aktif ?? 1) == 1)>Aktif</option>
            <option value='0' @selected(old('status_aktif', $ekspedisi->status_aktif ?? 1) == 0)>Nonaktif</option>
        </select>
        @error('status_aktif') <div class='galat'>{{ $message }}</div> @enderror
    </div>
</div>