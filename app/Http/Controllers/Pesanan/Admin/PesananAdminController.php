<?php

namespace App\Http\Controllers\Pesanan\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ekspedisi;
use App\Models\Pesanan;
use App\Services\Pesanan\BatalPesanan;
use App\Services\Pesanan\PembayaranService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

// Modul 3. Kelola pesanan oleh admin (wireframe 22 dan 23; FR-3.10 dan FR-3.11).
class PesananAdminController extends Controller
{
    /** Status sekarang => status berikutnya yang boleh dipilih. */
    private const LANJUTAN = [
        'Dibayar'   => ['Disiapkan', 'Dikirim', 'Selesai'],
        'Disiapkan' => ['Disiapkan', 'Dikirim', 'Selesai'],
        'Dikirim'   => ['Dikirim', 'Selesai'],
    ];

    public function index(Request $request)
    {
        $status = $request->query('status');

        $items = Pesanan::with('pengguna')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('id_pesanan')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pesanan.index', compact('items', 'status'));
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load('pengguna', 'ekspedisi', 'itemPesanan.produk', 'pembayaran');

        return view('admin.pesanan.show', [
            'item'      => $pesanan,
            'ekspedisi' => Ekspedisi::where('status_aktif', true)->orderBy('kurir')->get(),
            'lanjutan'  => $this->lanjutan($pesanan),
        ]);
    }

    public function setujui(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'id_ekspedisi' => [$pesanan->metode_pengiriman === 'ekspedisi' ? 'required' : 'nullable', 'exists:ekspedisi,id_ekspedisi'],
        ]);

        $berhasil = DB::transaction(function () use ($pesanan, $data) {
            $p = Pesanan::whereKey($pesanan->id_pesanan)->lockForUpdate()->firstOrFail();
            if ($p->status !== 'Diproses') {
                return false;
            }

            $ongkir = 0;
            $idEkspedisi = null;
            if ($p->metode_pengiriman === 'ekspedisi') {
                $idEkspedisi = $data['id_ekspedisi'];
                $ongkir = (float) Ekspedisi::findOrFail($idEkspedisi)->biaya;
            }

            $p->update([
                'status'       => 'Disetujui',
                'id_ekspedisi' => $idEkspedisi,
                'ongkos_kirim' => $ongkir,
                'total'        => (float) $p->itemPesanan()->sum('subtotal') + $ongkir,
                'batas_bayar'  => now()->addDay(),
            ]);

            return true;
        });

        return $berhasil
            ? back()->with('sukses', 'Pesanan disetujui.')
            : back()->with('galat', 'Hanya pesanan berstatus Diproses yang bisa disetujui.');
    }

    public function tolak(Request $request, Pesanan $pesanan, BatalPesanan $batal)
    {
        $data = $request->validate(['alasan_penolakan' => ['required', 'string', 'max:500']]);

        try {
            $batal->jalankan($pesanan, 'Ditolak', ['Diproses'], $data['alasan_penolakan']);
        } catch (RuntimeException $e) {
            return back()->with('galat', $e->getMessage());
        }

        return back()->with('sukses', 'Pesanan ditolak dan stok dikembalikan.');
    }

    public function pengiriman(Request $request, Pesanan $pesanan, PembayaranService $bayar)
    {
        $boleh = $this->lanjutan($pesanan);
        if ($boleh === []) {
            return back()->with('galat', "Pesanan berstatus {$pesanan->status} belum bisa diproses kirim.");
        }

        $data = $request->validate([
            'status'           => ['required', 'in:'.implode(',', $boleh)],
            'no_resi'          => ['nullable', 'string', 'max:100'],
            'no_antrean'       => ['nullable', 'string', 'max:50'],
            'estimasi_tanggal' => ['nullable', 'date'],
        ]);

        $pakaiEkspedisi = $pesanan->metode_pengiriman === 'ekspedisi';

        DB::transaction(function () use ($pesanan, $data, $pakaiEkspedisi, $bayar) {
            $pesanan->update([
                'status'           => $data['status'],
                'no_resi'          => $pakaiEkspedisi ? ($data['no_resi'] ?? null) : null,
                'no_antrean'       => $pakaiEkspedisi ? null : ($data['no_antrean'] ?? null),
                'estimasi_tanggal' => $data['estimasi_tanggal'] ?? null,
                'jenis_estimasi'   => $pakaiEkspedisi ? 'kirim' : 'ambil',
            ]);

            // COD dibayar saat barang diterima, jadi baru lunas ketika pesanan Selesai.
            if ($data['status'] === 'Selesai') {
                $cod = $pesanan->pembayaran()->where('metode', 'cod')->where('status', 'menunggu')->first();
                if ($cod) {
                    $bayar->konfirmasi($cod->id_pembayaran, auth()->id());
                }
            }
        });

        return back()->with('sukses', 'Status pesanan diperbarui.');
    }

    private function lanjutan(Pesanan $pesanan): array
    {
        // COD tidak pernah berstatus Dibayar, jadi boleh lanjut dari Disetujui.
        if ($pesanan->status === 'Disetujui'
            && $pesanan->pembayaran()->where('metode', 'cod')->where('status', 'menunggu')->exists()) {
            return ['Disiapkan', 'Dikirim', 'Selesai'];
        }

        return self::LANJUTAN[$pesanan->status] ?? [];
    }
}