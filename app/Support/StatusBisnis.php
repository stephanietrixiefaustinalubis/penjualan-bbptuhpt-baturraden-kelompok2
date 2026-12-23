<?php

namespace App\Support;

final class StatusBisnis
{
    /** Pesanan yang menunggu divalidasi admin (status "Diproses"). */
    public const PESANAN_PERLU_VALIDASI = ['Diproses'];

    /** Pembayaran yang sudah lunas ("Terverifikasi"). */
    public const PEMBAYARAN_LUNAS = ['lunas'];

    /** Pembayaran yang bukti bayarnya belum diverifikasi ("Menunggu verifikasi"). */
    public const PEMBAYARAN_MENUNGGU_VERIFIKASI = ['menunggu'];

    /** Permohonan yang sudah berakhir. Sisanya dianggap masih aktif. */
    public const PERMOHONAN_AKHIR = ['selesai', 'ditolak', 'dibatalkan'];

    /** Batas stok menipis ("Stok menipis (≤ 8)"). */
    public const STOK_MENIPIS_MAKS = 8;
}