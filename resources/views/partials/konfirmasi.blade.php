<dialog id="popup-konfirmasi">
    <div class="popup-ikon" id="popup-ikon"></div>
    <h2 id="popup-judul"></h2>
    <p id="popup-pesan"></p>
    <div class="popup-tombol">
        <button type="button" id="popup-batal">Batal</button>
        <button type="button" id="popup-ya"></button>
    </div>
</dialog>

<template id="popup-ikon-keluar">@include('partials.ikon', ['n' => 'keluar'])</template>

<script>
(function () {
    const ambil = (id) => document.getElementById(id);
    const popup = ambil('popup-konfirmasi');
    const namaPengguna = @js(auth()->user()?->nama_lengkap);
    const polaConfirm = /confirm\((['"])([\s\S]*?)\1\)/;
    let aksiSetuju = null;

    // Menentukan isi pop-up berdasarkan kalimat di dalam confirm()
    function susunIsi(pesan) {
        if (/keluar/i.test(pesan)) {
            return isiKeluar(/panel admin/i.test(pesan));
        }

        // Kalimat tanya pertama jadi judul, sisanya jadi penjelasan
        const batas = pesan.indexOf('?') + 1;

        return {
            judul: batas ? pesan.slice(0, batas) : 'Konfirmasi',
            keterangan: batas ? pesan.slice(batas).trim() : pesan,
            tombol: /^hapus/i.test(pesan) ? 'Ya, Hapus' : 'Ya, Lanjutkan',
            ikon: '?',
        };
    }

    function isiKeluar(dariAdmin) {
        const nama = namaPengguna ? ' ' + namaPengguna : '';

        return {
            judul: dariAdmin ? 'Keluar dari panel admin?' : 'Keluar dari akun?',
            keterangan: dariAdmin
                ? 'Kamu akan keluar dari panel admin.'
                : 'Kamu akan keluar dari akun' + nama + '. Keranjang yang belum dipesan tetap tersimpan.',
            tombol: 'Ya, Keluar',
            ikon: ambil('popup-ikon-keluar').innerHTML,
        };
    }

    function tampilkan(pesan, aksi) {
        const isi = susunIsi(pesan);

        ambil('popup-ikon').innerHTML = isi.ikon;
        ambil('popup-judul').textContent = isi.judul;
        ambil('popup-pesan').textContent = isi.keterangan;
        ambil('popup-ya').textContent = isi.tombol;

        aksiSetuju = aksi;
        popup.showModal();
    }

    // Mengambil kalimat dari atribut lama, lalu menghapus atributnya
    function ambilPesan(elemen, atribut) {
        const cocok = elemen.getAttribute(atribut).match(polaConfirm);

        if (cocok) {
            elemen.removeAttribute(atribut);
        }

        return cocok ? cocok[2] : null;
    }

    // Form dengan onsubmit="return confirm('...')"
    function pasangPadaForm(form) {
        const pesan = ambilPesan(form, 'onsubmit');
        if (pesan === null) return;

        let disetujui = false;

        form.addEventListener('submit', (e) => {
            if (disetujui) return;

            e.preventDefault();
            const tombol = e.submitter;

            tampilkan(pesan, () => {
                disetujui = true;
                form.requestSubmit(tombol);
            });
        });
    }

    // Tombol atau link dengan onclick="return confirm('...')"
    function pasangPadaTombol(elemen) {
        const pesan = ambilPesan(elemen, 'onclick');
        if (pesan === null) return;

        elemen.addEventListener('click', (e) => {
            e.preventDefault();

            tampilkan(pesan, () => {
                if (elemen.form) elemen.form.requestSubmit(elemen);
                else if (elemen.href) location.href = elemen.href;
            });
        });
    }

    ambil('popup-batal').addEventListener('click', () => popup.close());
    ambil('popup-ya').addEventListener('click', () => {
        popup.close();
        aksiSetuju();
    });

    document.querySelectorAll('form[onsubmit*="confirm("]').forEach(pasangPadaForm);
    document.querySelectorAll('[onclick*="confirm("]').forEach(pasangPadaTombol);
})();
</script>