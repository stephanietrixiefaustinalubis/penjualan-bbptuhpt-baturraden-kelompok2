<a class="btn btn-del btn-s" href="#" id="cnb">Batalkan Pesanan</a>
<div class="lo-ov" id="cn" hidden role="dialog" aria-modal="true">
    <div class="lo-card" style="text-align:left">
        <h3 style="text-align:center">Batalkan pesanan #{{ $item->no_pesanan }}?</h3>
        <p style="text-align:center">Pesanan hanya bisa dibatalkan selama belum ada bukti pembayaran. Stok dikembalikan dan admin diberi tahu.</p>
        <form method="POST" action="{{ route('pesanan.batal', $item) }}">
            @csrf
            <div class="fld" style="margin-bottom:18px">
                <label for="alasan">Alasan pembatalan</label>
                <select id="alasan" name="alasan" class="input">
                    <option>Salah memilih produk atau jumlah</option>
                    <option>Ingin mengubah pesanan</option>
                    <option>Tidak jadi membeli</option>
                    <option>Lainnya</option>
                </select>
            </div>
            <div class="lo-row">
                <button type="button" class="lo-no" id="cnno">Kembali</button>
                <button type="submit" class="lo-yes" style="background:#A8321F">Ya, Batalkan</button>
            </div>
        </form>
    </div>
</div>
<script>
(function () {
    var o = document.getElementById('cn');
    document.getElementById('cnb').onclick = function (e) { e.preventDefault(); o.hidden = false; };
    document.getElementById('cnno').onclick = function () { o.hidden = true; };
    o.addEventListener('click', function (e) { if (e.target === o) o.hidden = true; });
})();
</script>