<?php

namespace App\Http\Controllers\Pesanan\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Services\Pesanan\PembayaranService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

// Modul 3. Transaksi (wireframe 26, FR-3.12).
class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        return view('admin.transaksi.index', [
            'items' => Pembayaran::with('pengguna', 'pesanan', 'permohonan')
                ->when($status, fn ($q) => $q->where('status', $status))
                ->orderByDesc('id_pembayaran')
                ->paginate(15)
                ->withQueryString(),
            'status'   => $status,
            'menunggu' => Pembayaran::where('status', 'menunggu')->count(),
            'lunas'    => Pembayaran::where('status', 'lunas')->sum('jumlah'),
        ]);
    }

    public function bukti(Pembayaran $pembayaran)
    {
        abort_unless($pembayaran->file_bukti && Storage::disk('local')->exists($pembayaran->file_bukti), 404);

        return Storage::disk('local')->download($pembayaran->file_bukti);
    }

    public function verifikasi(Pembayaran $pembayaran, PembayaranService $bayar)
    {
        try {
            $bayar->konfirmasi($pembayaran->id_pembayaran, auth()->id());
        } catch (RuntimeException $e) {
            return back()->with('galat', $e->getMessage());
        }

        return back()->with('sukses', 'Pembayaran diverifikasi.');
    }

    public function tolak(Request $request, Pembayaran $pembayaran, PembayaranService $bayar)
    {
        $data = $request->validate(['alasan' => ['required', 'string', 'max:255']]);

        try {
            $bayar->tolak($pembayaran->id_pembayaran, auth()->id(), $data['alasan']);
        } catch (RuntimeException $e) {
            return back()->with('galat', $e->getMessage());
        }

        return back()->with('sukses', 'Bukti pembayaran ditolak.');
    }
}