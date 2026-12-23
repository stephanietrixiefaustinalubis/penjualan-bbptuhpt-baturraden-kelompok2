@extends('layouts.app')
@section('title', 'Keranjang')
@section('content')
<div class='topbar'><div><h1>Keranjang</h1></div></div>
<div class='card'>
    <table>
        <thead><tr><th>Produk</th><th>Varian</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($item as $i)
            <tr>
                <td>{{ $i->produk->nama_produk }}</td>
                <td>{{ collect([$i->ukuran, $i->rasa])->filter()->join(' / ') ?: '-' }}</td>
                <td>Rp {{ number_format($i->harga, 0, ',', '.') }}</td>
                <td>
                    <form action='{{ route('keranjang.update', $i) }}' method='POST' class='actions'>
                        @csrf
                        @method('PATCH')
                        <input type='number' name='jumlah' min='1' value='{{ $i->jumlah }}' style='width:80px'>
                        <button class='btn' type='submit'>Ubah</button>
                    </form>
                </td>
                <td>Rp {{ number_format($i->harga * $i->jumlah, 0, ',', '.') }}</td>
                <td>
                    <form action='{{ route('keranjang.destroy', $i) }}' method='POST'>
                        @csrf
                        @method('DELETE')
                        <button class='btn btn-danger' type='submit'>Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan='6' class='muted'>Keranjang kosong.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@if ($item->isNotEmpty())
<div class='card'>
    <div class='muted'>Total belanja</div>
    <div class='metric'>Rp {{ number_format($total, 0, ',', '.') }}</div>
    <a class='btn btn-primary' href='{{ route('pesanan.create') }}'>Lanjut ke Checkout</a>
</div>
@endif
@endsection