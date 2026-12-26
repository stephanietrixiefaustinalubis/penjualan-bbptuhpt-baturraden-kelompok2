<script>
(function () {
    var rp = function (n) { return 'Rp ' + n.toLocaleString('id-ID'); };
    document.querySelectorAll('.ov[data-varian]').forEach(function (ov) {
        var daftar = JSON.parse(ov.dataset.varian), min = +ov.dataset.min, f = ov.querySelector('form'), n = min;
        var pilih = function (g) { var b = ov.querySelector('.vc.on[data-g="' + g + '"]'); return b ? b.dataset.v : ''; };
        function hitung() {
            var u = pilih('u'), r = pilih('r');
            var v = daftar.filter(function (x) { return x.u === u && x.r === r; })[0];
            f.ukuran.value = u; f.rasa.value = r; f.jumlah.value = n;
            ov.querySelector('[data-qn]').textContent = n;
            ov.querySelector('[data-harga]').textContent = v ? rp(v.h) : '-';
            ov.querySelector('[data-ringkas]').innerHTML = v
                ? 'Pilihan: <b></b> · ' + n + ' ' + ov.dataset.satuan + '<br>Total: <b>' + rp(v.h * n) + '</b> <span style="color:#7A5A38">(belum termasuk ongkos kirim)</span>'
                : 'Varian ini belum tersedia.';
            if (v) ov.querySelector('[data-ringkas] b').textContent = [u, r].filter(Boolean).join(' · ');
        }
        ov.addEventListener('click', function (e) {
            var b = e.target.closest('.vc');
            if (b) {
                ov.querySelectorAll('.vc[data-g="' + b.dataset.g + '"]').forEach(function (x) { x.classList.remove('on'); });
                b.classList.add('on'); hitung();
            }
            if (e.target.closest('[data-tambah]')) { n++; hitung(); }
            if (e.target.closest('[data-kurang]') && n > min) { n--; hitung(); }
            if (e.target === ov || e.target.closest('[data-tutup]')) ov.classList.remove('show');
        });
        hitung();
    });
    document.querySelectorAll('[data-popup]').forEach(function (a) {
        a.addEventListener('click', function (e) {
            var ov = document.getElementById(a.dataset.popup);
            if (ov) { e.preventDefault(); ov.classList.add('show'); }
        });
    });
})();
</script>