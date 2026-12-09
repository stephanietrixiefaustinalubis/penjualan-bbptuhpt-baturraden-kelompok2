@extends('layouts.app')
@section('title', 'Ekspedisi')
@section('content')
<div class='topbar'>
    <div><h1>Ekspedisi</h1><p class='muted'>Kelola kurir dan layanan pengiriman.</p></div>
    <a class='btn btn-primary' href='{{ route('admin.ekspedisi.create') }}'>+ Tambah Ekspedisi</a>
</div>
<div class='card'>
    <table>
        <thead><tr><th>Kurir</th><th>Layanan</th><th>Estimasi</th><th>Biaya</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($ekspedisi as $item)
            <tr>
                <td>{{ $item->kurir }}</td>
                <td>{{ $item->layanan }}</td>
                <td>{{ $item->estimasi }}</td>
                <td>Rp {{ number_format((float) $item->biaya, 0, ',', '.') }}</td>
                <td><span class='badge'>{{ $item->status_aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td>
                    <div class='actions'>
                        <a class='btn' href='{{ route('admin.ekspedisi.edit', $item) }}'>Edit</a>
                        <form action='{{ route('admin.ekspedisi.destroy', $item) }}' method='POST' onsubmit='return confirm("Hapus ekspedisi ini?")'>
                            @csrf
                            @method('DELETE')
                            <button class='btn btn-danger' type='submit'>Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan='6' class='muted'>Belum ada ekspedisi.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection