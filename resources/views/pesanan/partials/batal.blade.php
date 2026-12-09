{{-- Wireframe: 08-status-batal-konfirmasi | FR-3.8 --}}
{{-- TODO: form konfirmasi pembatalan. --}}
<form action="{{ route('pesanan.batal', $item) }}" method="POST"
      onsubmit="return confirm('Batalkan pesanan ini? Stok akan dikembalikan.')">
    @csrf
    <button type="submit" class="tombol">Batalkan Pesanan</button>
</form>
