<form method="POST" action="{{ route('pesanan.batal', $item) }}" onsubmit="return confirm('Batalkan pesanan ini? Stok akan dikembalikan.')">
    @csrf
    <button type="submit" class="btn btn-del">Batalkan Pesanan</button>
</form>