<?php

namespace App\Http\Controllers\Permohonan\Admin;

use App\Enums\StatusPermohonan;
use App\Enums\TahapPermohonan;
use App\Http\Controllers\Controller;
use App\Http\Requests\Permohonan\KontrakRequest;
use App\Http\Requests\Permohonan\KoordinasiRequest;
use App\Http\Requests\Permohonan\SerahTerimaRequest;
use App\Http\Requests\Permohonan\SuratBalasanRequest;
use App\Models\BerkasPermohonan;
use App\Models\Permohonan;
use App\Services\Permohonan\AksiDitolak;
use App\Services\Permohonan\PermohonanService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class PermohonanAdminController extends Controller
{
    public function __construct(private PermohonanService $service) {}

    public function index(Request $request)
    {
        $jenis = $request->string('jenis')->toString();
        $tahap = $request->string('tahap')->toString();
        $cari = $request->string('cari')->toString();
        $filter = $request->string('filter')->toString();

        $akhir = ['selesai', 'ditolak', 'dibatalkan'];
        $saring = fn ($q, string $f) => match ($f) {
            'proses' => $q->whereNotIn('status', $akhir),
            'selesai' => $q->where('status', 'selesai'),
            'ditolak' => $q->where('status', 'ditolak'),
            default => $q,
        };

        return view('admin.permohonan.index', [
            'jumlah' => collect(['' => 'Semua', 'proses' => 'Perlu diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'])
                ->map(fn ($label, $f) => [$label, $saring(Permohonan::query(), $f)->count()]),
            'filter' => $filter,
            'items' => $saring(Permohonan::with('pengguna', 'produk', 'serahTerimaTerakhir', 'suratBalasanTerakhir'), $filter)
                ->when($jenis, fn ($q) => $q->jenis($jenis))
                ->when($tahap, fn ($q) => $q->where('tahap', $tahap))
                ->cari($cari)
                ->orderByDesc('id_permohonan')
                ->paginate(10)
                ->withQueryString(),
            'jenis' => $jenis,
            'tahap' => $tahap,
            'cari' => $cari,
        ]);
    }

    public function show(Permohonan $permohonan)
    {
        $permohonan->load('pengguna', 'produk', 'berkasPermohonan', 'koordinasiTerakhir', 'pembayaranTerakhir');

        return view('admin.permohonan.show', [
            'item' => $permohonan,
            'sudahBayar' => $this->sudahBayar($permohonan),
        ]);
    }

    /** Hapus permohonan yang sudah dibatalkan atau ditolak, beserta berkasnya. */
    public function destroy(Permohonan $permohonan)
    {
        Gate::authorize('putuskan', $permohonan); // hanya admin

        $bolehDihapus = in_array($permohonan->status, [StatusPermohonan::Dibatalkan, StatusPermohonan::Ditolak], true)
            && ! $permohonan->pembayaran()->exists()
            && ! $permohonan->kontrak()->exists()
            && ! $permohonan->serahTerima()->exists();

        if (! $bolehDihapus) {
            return back()->withErrors(['hapus' => 'Hanya permohonan yang dibatalkan atau ditolak, tanpa kontrak dan pembayaran, yang bisa dihapus.']);
        }

        $berkas = $permohonan->berkasPermohonan()->pluck('nama_file')
            ->merge($permohonan->suratBalasan()->pluck('nama_file'))
            ->filter()->all();

        DB::transaction(function () use ($permohonan) {
            // Data turunan dihapus lebih dulu karena terikat foreign key.
            $permohonan->berkasPermohonan()->delete();
            $permohonan->suratBalasan()->delete();
            $permohonan->koordinasiPetugas()->delete();
            $permohonan->delete();
        });
        Storage::disk('local')->delete($berkas);

        return redirect()->route('admin.permohonan.index')->with('sukses', 'Permohonan dihapus.');
    }

    public function berkas(BerkasPermohonan $berkas)
    {
        abort_unless(Storage::disk('local')->exists($berkas->nama_file), 404);

        return Storage::disk('local')->download($berkas->nama_file);
    }

    public function suratBalasan(SuratBalasanRequest $request, Permohonan $permohonan)
    {
        Gate::authorize('putuskan', $permohonan);

        return $this->proses($permohonan, TahapPermohonan::Pengajuan, function (Permohonan $p) use ($request) {
            $data = $request->validated();

            $p->suratBalasan()->create([
                'id_petugas' => auth()->id(),
                'keputusan' => $data['keputusan'],
                'alasan' => $data['alasan'] ?? null,
                'tanggal_terbit' => $data['tanggal_terbit'],
                'nama_file' => $request->file('berkas_surat')?->store('surat', 'local'),
            ]);

            $this->service->ubah($p, TahapPermohonan::SuratBalasan, $data['keputusan'] === 'disetujui'
                ? StatusPermohonan::Disetujui
                : StatusPermohonan::Ditolak);
        }, 'Surat balasan diterbitkan.');
    }

    public function koordinasi(KoordinasiRequest $request, Permohonan $permohonan)
    {
        $data = $request->validated();
        $cukup = $data['stok_tersedia'] >= $permohonan->jumlah;

        return $this->proses($permohonan, TahapPermohonan::SuratBalasan, function (Permohonan $p) use ($data, $cukup) {
            // ERD: maksimal satu baris koordinasi per permohonan.
            $p->koordinasiPetugas()->updateOrCreate([], $data + ['id_petugas' => auth()->id()]);

            if ($cukup) {
                $this->service->ubah($p, TahapPermohonan::Koordinasi);
            }
        }, $cukup ? 'Koordinasi tercatat.' : 'Catatan tersimpan. Stok belum cukup, tahap belum naik.');
    }

    public function kontrak(KontrakRequest $request, Permohonan $permohonan)
    {
        Gate::authorize('putuskan', $permohonan);

        return $this->proses($permohonan, TahapPermohonan::Koordinasi, function (Permohonan $p) use ($request) {
            $p->kontrak()->create([
                'nilai_kontrak' => $request->validated('nilai_kontrak'),
                'nama_file' => $request->file('berkas')->store('kontrak', 'local'),
            ]);
            $this->service->ubah($p, TahapPermohonan::Kontrak);
        }, 'Kontrak diunggah.');
    }

    public function serahTerima(SerahTerimaRequest $request, Permohonan $permohonan)
    {
        return $this->proses($permohonan, TahapPermohonan::Pembayaran, function (Permohonan $p) use ($request) {
            if (! $this->sudahBayar($p)) {
                throw new AksiDitolak('Pembayaran belum beres. Verifikasi dulu di menu Transaksi.');
            }

            $p->serahTerima()->create($request->validated());
            $this->service->ubah($p, TahapPermohonan::SerahTerima);
        }, 'Serah terima dijadwalkan.');
    }

    /** Transfer harus lunas. COD boleh masih menunggu karena dibayar di tempat. */
    private function sudahBayar(Permohonan $p): bool
    {
        return $p->pembayaran()
            ->where(fn ($q) => $q->where('status', 'lunas')
                ->orWhere(fn ($w) => $w->where('metode', 'cod')->where('status', 'menunggu')))
            ->exists();
    }

    private function proses(Permohonan $permohonan, TahapPermohonan $dari, Closure $aksi, string $sukses)
    {
        try {
            $this->service->padaTahap($permohonan, $dari, $aksi);
        } catch (AksiDitolak $e) {
            return back()->with('galat', $e->getMessage());
        }

        return back()->with('sukses', $sukses);
    }
}