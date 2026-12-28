<?php

namespace App\Http\Controllers\Permohonan;

use App\Enums\StatusPermohonan;
use App\Enums\TahapPermohonan;
use App\Http\Controllers\Controller;
use App\Http\Requests\Permohonan\BayarPermohonanRequest;
use App\Models\Permohonan;
use App\Services\Pesanan\PembayaranService;
use App\Services\Permohonan\AksiDitolak;
use App\Services\Permohonan\PermohonanService;
use App\Services\Produk\StokService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class PermohonanController extends Controller
{
    public function __construct(private PermohonanService $service) {}

    public function terkirim(Permohonan $permohonan)
    {
        Gate::authorize('lihat', $permohonan);

        return view('permohonan.terkirim', ['item' => $permohonan->load('produk')]);
    }

    public function show(Permohonan $permohonan)
    {
        Gate::authorize('lihat', $permohonan);

        return view('permohonan.status', ['item' => $permohonan->load(
            'produk', 'suratBalasanTerakhir', 'koordinasiTerakhir',
            'kontrakTerakhir', 'serahTerimaTerakhir', 'pembayaranTerakhir',
        )]);
    }

    public function setujuiKontrak(Permohonan $permohonan, StokService $stok)
    {
        Gate::authorize('lihat', $permohonan);

        return $this->coba(fn () => $this->service->padaTahap($permohonan, TahapPermohonan::Kontrak,
            function (Permohonan $p) use ($stok) {
                $kontrak = $p->kontrakTerakhir()->firstOrFail();

                if (! $stok->cekStok($p->id_produk, $p->jumlah)) {
                    throw new AksiDitolak('Stok tidak mencukupi. Hubungi admin.');
                }

                // Stok disisihkan saat kontrak disetujui.
                $stok->potongStok($p->id_produk, $p->jumlah, $p->no_permohonan);
                $kontrak->update(['disetujui' => true, 'tanggal_tanda_tangan' => now()]);
                $this->service->ubah($p, TahapPermohonan::Pembayaran);
            }), 'Kontrak disetujui. Silakan lakukan pembayaran.');
    }

    public function bayar(BayarPermohonanRequest $request, Permohonan $permohonan, PembayaranService $bayar)
    {
        Gate::authorize('lihat', $permohonan);

        return $this->coba(fn () => $this->service->padaTahap($permohonan, TahapPermohonan::Pembayaran,
            function (Permohonan $p) use ($request, $bayar) {
                $aktif = fn () => $p->pembayaran()->whereIn('status', ['menunggu', 'lunas'])->exists();

                if ($aktif()) {
                    throw new AksiDitolak('Pembayaran sudah dikirim.');
                }

                $metode = $request->validated('metode');
                $bukti = $metode === 'transfer' ? $request->file('file_bukti')->store('bukti', 'local') : null;

                $bayar->buatPembayaran([
                    'id_permohonan' => $p->id_permohonan,
                    'id_pengguna' => $p->id_pengguna,
                    'jenis' => 'permohonan',
                    'metode' => $metode,
                    'jumlah' => $p->kontrakTerakhir()->value('nilai_kontrak'),
                    'file_bukti' => $bukti,
                ]);

                // Selama PembayaranService masih kosong, jangan bilang berhasil.
                if (! $aktif()) {
                    if ($bukti) {
                        Storage::disk('local')->delete($bukti);
                    }

                    throw new AksiDitolak('Layanan pembayaran (Modul 3) belum tersedia.');
                }
            }), 'Pembayaran tercatat.');
    }

    public function konfirmasiSerahTerima(Permohonan $permohonan)
    {
        Gate::authorize('lihat', $permohonan);

        return $this->coba(fn () => $this->service->padaTahap($permohonan, TahapPermohonan::SerahTerima,
            function (Permohonan $p) {
                $p->serahTerimaTerakhir()->firstOrFail()
                    ->update(['dikonfirmasi' => true, 'tanggal_selesai' => now()]);
                $this->service->ubah($p, TahapPermohonan::Selesai, StatusPermohonan::Selesai);
            }), 'Serah terima dikonfirmasi. Permohonan selesai.');
    }

    /** Form ubah. Hanya selagi permohonan belum diproses admin. */
    public function edit(Permohonan $permohonan)
    {
        Gate::authorize('lihat', $permohonan);
        abort_unless(
            $permohonan->tahap === TahapPermohonan::Pengajuan && $permohonan->status === StatusPermohonan::Diproses,
            403,
            'Permohonan yang sudah diproses tidak bisa diubah.',
        );

        return view('permohonan.ubah', ['item' => $permohonan->load('produk')]);
    }

    public function update(Request $request, Permohonan $permohonan)
    {
        Gate::authorize('lihat', $permohonan);

        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1', 'max:100000'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.integer' => 'Jumlah harus berupa angka.',
            'jumlah.min' => 'Jumlah minimal 1.',
            'jumlah.max' => 'Jumlah terlalu besar.',
            'catatan.max' => 'Catatan maksimal 500 huruf.',
        ]);

        try {
            // Baris dikunci, supaya tidak bentrok kalau admin memproses di saat yang sama.
            $this->service->padaTahap($permohonan, TahapPermohonan::Pengajuan,
                fn (Permohonan $p) => $p->update($data));
        } catch (AksiDitolak $e) {
            return redirect()->route('permohonan.show', $permohonan)->with('galat', $e->getMessage());
        }

        return redirect()->route('permohonan.show', $permohonan)->with('sukses', 'Permohonan diperbarui.');
    }

    public function batal(Permohonan $permohonan)
    {
        Gate::authorize('lihat', $permohonan);

        return $this->coba(fn () => $this->service->batalkan($permohonan), 'Permohonan dibatalkan.');
    }

    /** Permohonan ditolak diajukan lagi sebagai permohonan baru, riwayat lama tetap ada. */
    public function ajukanUlang(Permohonan $permohonan)
    {
        Gate::authorize('lihat', $permohonan);
        abort_unless($permohonan->status === StatusPermohonan::Ditolak, 403);

        $kunci = "permohonan_{$permohonan->jenis}";
        session()->forget($kunci);
        session([
            "{$kunci}.id_produk" => $permohonan->id_produk,
            "{$kunci}.awal" => $permohonan->only('id_produk', 'jumlah', 'jenis_kelamin', 'umur', 'catatan'),
        ]);

        return redirect()->route("permohonan.{$permohonan->jenis}.syarat");
    }

    public function unduh(Permohonan $permohonan, string $dokumen)
    {
        Gate::authorize('lihat', $permohonan);

        $file = match ($dokumen) {
            'surat' => $permohonan->suratBalasanTerakhir?->nama_file,
            'kontrak' => $permohonan->kontrakTerakhir?->nama_file,
            default => null,
        };

        abort_unless($file && Storage::disk('local')->exists($file), 404);

        return Storage::disk('local')->download($file);
    }

    private function coba(Closure $aksi, string $sukses)
    {
        try {
            $aksi();
        } catch (AksiDitolak $e) {
            return back()->with('galat', $e->getMessage());
        }

        return back()->with('sukses', $sukses);
    }
}