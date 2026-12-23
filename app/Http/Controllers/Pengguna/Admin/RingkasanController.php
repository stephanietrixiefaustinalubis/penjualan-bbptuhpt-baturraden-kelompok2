<?php

namespace App\Http\Controllers\Pengguna\Admin;

use App\Http\Controllers\Controller;
use App\Support\StatusBisnis;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class RingkasanController extends Controller
{
    private const HARI = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

    private const BULAN = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public function index()
    {
        $sekarang = now();

        $pesananPerluValidasi = DB::table('pesanan')
            ->leftJoin('pengguna', 'pengguna.id_pengguna', '=', 'pesanan.id_pengguna')
            ->whereIn('pesanan.status', StatusBisnis::PESANAN_PERLU_VALIDASI)
            ->orderBy('pesanan.id_pesanan')
            ->get(['pesanan.id_pesanan', 'pesanan.no_pesanan', 'pesanan.total', 'pesanan.tanggal_pesan', 'pengguna.nama_lengkap']);

        $buktiBelumDiverifikasi = DB::table('pembayaran')
            ->leftJoin('pengguna', 'pengguna.id_pengguna', '=', 'pembayaran.id_pengguna')
            ->whereIn('pembayaran.status', StatusBisnis::PEMBAYARAN_MENUNGGU_VERIFIKASI)
            ->orderBy('pembayaran.id_pembayaran')
            ->get(['pembayaran.id_pembayaran', 'pembayaran.kode_transaksi', 'pembayaran.jumlah', 'pengguna.nama_lengkap']);

        $permohonanAktif = DB::table('permohonan')
            ->whereNotIn('status', StatusBisnis::PERMOHONAN_AKHIR)
            ->count();

        // Permohonan aktif yang belum punya surat balasan.
        $perluSuratBalasan = DB::table('permohonan')
            ->leftJoin('pengguna', 'pengguna.id_pengguna', '=', 'permohonan.id_pengguna')
            ->whereNotIn('permohonan.status', StatusBisnis::PERMOHONAN_AKHIR)
            ->whereNotExists(function ($q) {
                $q->select(DB::raw(1))
                    ->from('surat_balasan')
                    ->whereColumn('surat_balasan.id_permohonan', 'permohonan.id_permohonan');
            })
            ->orderBy('permohonan.id_permohonan')
            ->get(['permohonan.id_permohonan', 'permohonan.no_permohonan', 'permohonan.batas_surat_balasan', 'pengguna.nama_lengkap']);

        $stokMenipis = DB::table('produk')
            ->where('status_aktif', true)
            ->where('stok', '<=', StatusBisnis::STOK_MENIPIS_MAKS)
            ->orderBy('stok')
            ->get(['nama_produk', 'stok']);

        // Chat belum dibalas = percakapan yang punya pesan pelanggan yang belum dibuka admin.
        $chatBelumDibalas = DB::table('pesan_chat')
            ->join('percakapan', 'percakapan.id_percakapan', '=', 'pesan_chat.id_percakapan')
            ->whereColumn('pesan_chat.id_pengirim', 'percakapan.id_pengguna')
            ->where('pesan_chat.dibaca', false)
            ->distinct()
            ->count('pesan_chat.id_percakapan');

        $penjualanBulanIni = (float) DB::table('pembayaran')
            ->whereIn('status', StatusBisnis::PEMBAYARAN_LUNAS)
            ->whereMonth('waktu_bayar', $sekarang->month)
            ->whereYear('waktu_bayar', $sekarang->year)
            ->sum('jumlah');

        $pelangganTerdaftar = DB::table('pengguna')->where('peran', 'pelanggan')->count();
        $produkAktif = DB::table('produk')->where('status_aktif', true)->count();

        $transaksiTerbaru = DB::table('pembayaran')
            ->leftJoin('pengguna', 'pengguna.id_pengguna', '=', 'pembayaran.id_pengguna')
            ->orderByDesc('pembayaran.id_pembayaran')
            ->limit(5)
            ->get(['pembayaran.kode_transaksi', 'pembayaran.jumlah', 'pembayaran.status', 'pembayaran.waktu_bayar', 'pengguna.nama_lengkap'])
            ->map(function ($t) {
                $t->waktu = $t->waktu_bayar ? Carbon::parse($t->waktu_bayar)->format('d M Y H.i') : '-';

                return $t;
            });

        // Daftar "Perlu tindakan": gabungan tugas dari berbagai modul.
        $tugas = collect();
        foreach ($perluSuratBalasan->take(3) as $m) {
            $tugas->push([
                'judul' => 'Surat balasan',
                'detail' => $m->no_permohonan.' · '.($m->nama_lengkap ?? '-'),
                'info' => $m->batas_surat_balasan ? 'Batas '.Carbon::parse($m->batas_surat_balasan)->format('d M Y') : '',
                'url' => route('admin.permohonan.show', $m->id_permohonan),
            ]);
        }
        foreach ($pesananPerluValidasi->take(3) as $p) {
            $tugas->push([
                'judul' => 'Validasi pesanan',
                'detail' => $p->no_pesanan.' · '.($p->nama_lengkap ?? '-').' · Rp '.number_format((float) $p->total, 0, ',', '.'),
                'info' => $p->tanggal_pesan ? 'Masuk '.Carbon::parse($p->tanggal_pesan)->format('d M') : '',
                'url' => route('admin.pesanan.show', $p->id_pesanan),
            ]);
        }
        foreach ($buktiBelumDiverifikasi->take(3) as $b) {
            $tugas->push([
                'judul' => 'Verifikasi bukti',
                'detail' => $b->kode_transaksi.' · '.($b->nama_lengkap ?? '-').' · Rp '.number_format((float) $b->jumlah, 0, ',', '.'),
                'info' => '',
                'url' => route('admin.transaksi.index'),
            ]);
        }
        if ($chatBelumDibalas > 0) {
            $tugas->push([
                'judul' => 'Balas chat',
                'detail' => $chatBelumDibalas.' percakapan belum dibalas',
                'info' => '',
                'url' => route('admin.chat.index'),
            ]);
        }

        return view('admin.ringkasan', [
            'tanggal' => self::HARI[$sekarang->dayOfWeek].', '.$sekarang->day.' '.self::BULAN[$sekarang->month].' '.$sekarang->year,
            'namaBulan' => self::BULAN[$sekarang->month],
            'pesananPerluValidasi' => $pesananPerluValidasi,
            'buktiBelumDiverifikasi' => $buktiBelumDiverifikasi,
            'permohonanAktif' => $permohonanAktif,
            'perluSuratBalasan' => $perluSuratBalasan,
            'stokMenipis' => $stokMenipis,
            'chatBelumDibalas' => $chatBelumDibalas,
            'penjualanBulanIni' => $penjualanBulanIni,
            'pelangganTerdaftar' => $pelangganTerdaftar,
            'produkAktif' => $produkAktif,
            'tugas' => $tugas,
            'transaksiTerbaru' => $transaksiTerbaru,
            'stokMaks' => StatusBisnis::STOK_MENIPIS_MAKS,
        ]);
    }
}