{{-- Pilihan metode yang sudah tercatat, hanya ditampilkan. $pilih: transfer | cod --}}
<label class="opt {{ $pilih === 'transfer' ? 'sel' : '' }}"><input type="radio" disabled @checked($pilih === 'transfer')><span style="flex:1"><b>Transfer bank</b><small>Bank BCA</small></span></label>
@if ($pilih === 'transfer') @include('pembayaran.partials.rekening') @endif
<label class="opt {{ $pilih === 'cod' ? 'sel' : '' }}"><input type="radio" disabled @checked($pilih === 'cod')><span style="flex:1"><b>COD</b><small>Tunai saat pick up di BBPTUHPT atau saat pesanan diterima</small></span></label>