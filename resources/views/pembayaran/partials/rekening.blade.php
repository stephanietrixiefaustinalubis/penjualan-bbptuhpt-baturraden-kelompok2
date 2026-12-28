<div class="note g rek">
    <span>Nomor rekening Bank BCA</span>
    <span class="code" id="no-rek">123 456 7890</span>
    <span>a.n. BBPTUHPT Baturraden</span>
    <button type="button" class="btn btn-o btn-s" id="salin">Salin nomor</button>
</div>
<script>
    document.getElementById('salin').addEventListener('click', function () {
        var tombol = this;
        var nomor = document.getElementById('no-rek').textContent.replace(/\s/g, '');
        if (navigator.clipboard) {
            navigator.clipboard.writeText(nomor).then(function () { tombol.textContent = 'Nomor disalin'; });
        }
    });
</script>