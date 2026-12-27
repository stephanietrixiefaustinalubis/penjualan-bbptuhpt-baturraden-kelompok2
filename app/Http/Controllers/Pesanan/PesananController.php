<?php

namespace App\Http\Controllers\Pesanan;

use App\Http\Controllers\Controller;
use App\Models\Permohonan;
use App\Models\Pesanan;
use App\Services\Pesanan\BatalPesanan;
use App\Services\Pesanan\PembayaranService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use RuntimeException;

// Modul 3. Pesanan milik pelanggan (wireframe 06, 08, 15; FR-3.7 sampai FR-3.9).
class PesananController extends Controller
{
    public const BOLEH_BATAL = ['Diproses', 'Disetujui', 'Dibayar'];

    /** Riwayat gabungan: pesanan produk olahan dan permohonan bibit/hijauan, terbaru di atas. */
    public function index(Request $request)
    {
        $jenis = in_array($request->query('jenis'), ['pesanan', 'permohonan'], true) ? $request->query('jenis') : null;

        $pesanan = Pesanan::with('itemPesanan.produk')->where('id_pengguna', auth()->id())->orderByDesc('id_pesanan')->get();
        $permohonan = Permohonan::with('produk')->where('id_pengguna', auth()->id())->orderByDesc('id_permohonan')->get();

        $semua = match ($jenis) {
            'pesanan' => $pesanan->toBase(),
            'permohonan' => $permohonan->toBase(),
            default => $pesanan->toBase()->concat($permohonan)
                ->sortByDesc(fn ($x) => (string) ($x instanceof Pesanan ? $x->tanggal_pesan : $x->tanggal_kirim))->values(),
        };

        $halaman = LengthAwarePaginator::resolveCurrentPage();
        $items = new LengthAwarePaginator($semua->forPage($halaman, 10)->values(), $semua->count(), 10, $halaman,
            ['path' => route('pesanan.index'), 'query' => array_filter(['jenis' => $jenis])]);

        return view('pesanan.index', [
            'items' => $items,
            'jenis' => $jenis,
            'jumlah' => ['pesanan' => $pesanan->count(), 'permohonan' => $permohonan->count()],
        ]);
    }

    public function show(Pesanan $pesanan)
    {
        $this->pastikanMilikSendiri($pesanan);
        $pesanan->load('itemPesanan.produk', 'ekspedisi', 'pembayaran');

        return view('pesanan.status', [
            'item' => $pesanan,
            'bolehBatal' => in_array($pesanan->status, self::BOLEH_BATAL, true) && ! $this->sudahAdaBayar($pesanan),
            'bayar' => $pesanan->pembayaran->whereIn('status', ['menunggu', 'lunas'])->last(),
            'permohonan' => Permohonan::where('id_pengguna', auth()->id())->orderByDesc('id_permohonan')->first(),
        ]);
    }

    /** Pelanggan memilih cara bayar dan cara terima setelah pesanan disetujui. */
    public function konfirmasi(Request $request, Pesanan $pesanan, PembayaranService $service)
    {
        $this->pastikanMilikSendiri($pesanan);
        $data = $request->validate([
            'metode' => ['required', 'in:transfer,cod'],
            'metode_pengiriman' => ['required', 'in:ekspedisi,ambil_sendiri'],
        ], [], ['metode' => 'cara bayar', 'metode_pengiriman' => 'cara menerima']);
        $alamat = $pesanan->alamat_kirim ?: auth()->user()->alamat;

        if ($data['metode_pengiriman'] === 'ekspedisi' && ! $alamat) {
            return redirect()->route('profil.edit')->with('galat', 'Isi alamat dulu supaya pesanan bisa diantar.');
        }

        $hasil = DB::transaction(function () use ($pesanan, $data, $alamat, $service) {
            $p = Pesanan::whereKey($pesanan->id_pesanan)->lockForUpdate()->firstOrFail();
            $sudahAda = $p->pembayaran()->whereIn('status', ['menunggu', 'lunas'])->exists();
            if ($p->status !== 'Disetujui' || $sudahAda || ($p->batas_bayar && $p->batas_bayar->isPast())) {
                return 'tidak_bisa';
            }

            if ($data['metode_pengiriman'] !== $p->metode_pengiriman) {
                $barang = (float) $p->itemPesanan()->sum('subtotal');
                $p->update([
                    'metode_pengiriman' => $data['metode_pengiriman'],
                    'id_ekspedisi' => null,
                    'ongkos_kirim' => 0,
                    'total' => $barang,
                    'alamat_kirim' => $data['metode_pengiriman'] === 'ekspedisi' ? $alamat : null,
                ]);
                // Pindah ke "antar": ongkir belum ada, jadi admin harus menyetujui ulang.
                if ($data['metode_pengiriman'] === 'ekspedisi') {
                    $p->update(['status' => 'Diproses', 'batas_bayar' => null]);

                    return 'hitung_ongkir';
                }
            }

            if ($data['metode'] === 'cod') {
                $service->buatPembayaran([
                    'id_pesanan' => $p->id_pesanan, 'id_pengguna' => $p->id_pengguna,
                    'jenis' => 'pesanan', 'metode' => 'cod', 'jumlah' => $p->total,
                ]);
            }

            return $data['metode'];
        });

        return match ($hasil) {
            'transfer' => redirect()->route('pembayaran.show', $pesanan),
            'cod' => redirect()->route('pesanan.show', $pesanan)->with('konfirmasi', true),
            'hitung_ongkir' => redirect()->route('pesanan.show', $pesanan)->with('sukses', 'Diubah ke pesan antar. Admin akan menghitung ongkir dulu.'),
            default => redirect()->route('pesanan.show', $pesanan)->with('galat', 'Pesanan ini tidak bisa dikonfirmasi sekarang.'),
        };
    }

    public function dibuat(Pesanan $pesanan)
    {
        $this->pastikanMilikSendiri($pesanan);

        return view('pesanan.dibuat', ['item' => $pesanan->load('itemPesanan.produk')]);
    }

    public function batal(Request $request, Pesanan $pesanan, BatalPesanan $batal)
    {
        $this->pastikanMilikSendiri($pesanan);

        // Wireframe 08: batal hanya selama belum ada bukti pembayaran.
        if ($this->sudahAdaBayar($pesanan)) {
            return back()->with('galat', 'Pesanan sudah punya pembayaran, jadi tidak bisa dibatalkan.');
        }

        try {
            $alasan = $request->validate(['alasan' => ['nullable', 'string', 'max:255']])['alasan'] ?? null;
            $batal->jalankan($pesanan, 'Dibatalkan', self::BOLEH_BATAL, $alasan);
        } catch (RuntimeException $e) {
            return back()->with('galat', $e->getMessage());
        }

        return redirect()->route('pesanan.show', $pesanan)->with('sukses', 'Pesanan dibatalkan.');
    }

    private function sudahAdaBayar(Pesanan $pesanan): bool
    {
        return $pesanan->pembayaran()->whereIn('status', ['menunggu', 'lunas'])->exists();
    }

    private function pastikanMilikSendiri(Pesanan $pesanan): void
    {
        abort_unless($pesanan->id_pengguna === auth()->id(), 403);
    }
}