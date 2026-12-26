{{-- Penanda tahap belanja. Pakai: @include('partials.tahapan', ['aktif' => 1]) --}}
<ol class="stepper card">
    @foreach (['Keranjang', 'Checkout', 'Konfirmasi admin', 'Pembayaran'] as $i => $nama)
        @php($no = $i + 1)
        @if ($i)<li class="sline {{ $no <= $aktif ? 'fill' : '' }}" aria-hidden="true"></li>@endif
        <li class="st {{ $no < $aktif ? 'done' : ($no === $aktif ? 'cur' : '') }}">
            <span class="sd {{ $no < $aktif ? 'done' : ($no === $aktif ? 'cur' : '') }}">{{ $no < $aktif ? '✓' : $no }}</span>
            <span class="sl">{{ $nama }}</span>
        </li>
    @endforeach
</ol>
