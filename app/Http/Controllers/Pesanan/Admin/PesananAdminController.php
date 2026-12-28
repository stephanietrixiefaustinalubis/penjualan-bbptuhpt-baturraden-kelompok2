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
            // Isian admin dipakai dulu, lalu nomor lama. Kalau keduanya kosong, dibuat otomatis.
            $resi = null;
            $antrean = null;
            if ($pakaiEkspedisi) {
                $resi = $data['no_resi'] ?? $pesanan->no_resi;
                if (! $resi && in_array($data['status'], ['Dikirim', 'Selesai'], true)) {
                    $resi = 'BBP-'.now()->format('ymd').'-'.str_pad($pesanan->id_pesanan, 4, '0', STR_PAD_LEFT);
                }
            } else {
                $antrean = $data['no_antrean'] ?? $pesanan->no_antrean ?? $this->antreanBaru();
            }

            $pesanan->update([
                'status'           => $data['status'],
                'no_resi'          => $resi,
                'no_antrean'       => $antrean,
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

    /** Nomor antrean berurutan per hari: A-261228-001, A-261228-002, dan seterusnya. */
    private function antreanBaru(): string
    {
        $awalan = 'A-'.now()->format('ymd').'-';
        $terakhir = Pesanan::where('no_antrean', 'like', $awalan.'%')->lockForUpdate()->max('no_antrean');
        $urut = $terakhir ? (int) substr($terakhir, strlen($awalan)) + 1 : 1;

        return $awalan.str_pad($urut, 3, '0', STR_PAD_LEFT);
    }

    private function lanjutan(Pesanan $pesanan): array
    {
        // COD tidak pernah berstatus Dibayar, jadi boleh lanjut dari Disetujui,
        // baik pembayarannya masih menunggu maupun sudah diverifikasi di Transaksi.
        $pakaiCod = $pesanan->status === 'Disetujui'
            && $pesanan->pembayaran()->where('metode', 'cod')->whereIn('status', ['menunggu', 'lunas'])->exists();

        $pilihan = $pakaiCod ? ['Disiapkan', 'Dikirim', 'Selesai'] : (self::LANJUTAN[$pesanan->status] ?? []);

        // Pesanan yang diambil sendiri tidak pernah berstatus Dikirim.
        if ($pesanan->metode_pengiriman !== 'ekspedisi') {
            $pilihan = array_values(array_diff($pilihan, ['Dikirim']));
        }

        return $pilihan;
    }
}