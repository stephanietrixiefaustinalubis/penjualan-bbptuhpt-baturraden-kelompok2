<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Closure;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/** Bentuk jawaban JSON yang sama untuk semua API. */
abstract class ApiController extends Controller
{
    /** Validasi parameter alamat. Mengembalikan jawaban 422 kalau salah, null kalau benar. */
    protected function periksa(Request $request, array $aturan): ?JsonResponse
    {
        $validator = Validator::make($request->query(), $aturan + [
            'halaman' => ['nullable', 'integer', 'min:1'],
            'per_halaman' => ['nullable', 'integer', 'min:1', 'max:50'],
        ], [
            'in' => 'Isi :attribute tidak dikenal.',
            'integer' => ':attribute harus berupa angka.',
            'string' => ':attribute harus berupa teks.',
            'min' => ':attribute minimal :min.',
            'max' => ':attribute maksimal :max.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan' => 'Parameter tidak valid',
                'error' => $validator->errors(),
            ], 422);
        }

        return null;
    }

    protected function perHalaman(Request $request): int
    {
        return (int) ($request->query('per_halaman') ?: 10);
    }

    protected function daftar(string $pesan, LengthAwarePaginator $hasil, Closure $ringkas): JsonResponse
    {
        return response()->json([
            'status' => true,
            'pesan' => $pesan,
            'jumlah' => $hasil->total(),
            'halaman' => $hasil->currentPage(),
            'total_halaman' => $hasil->lastPage(),
            'data' => collect($hasil->items())->map($ringkas)->values(),
        ]);
    }

    protected function detail(string $pesan, array $data): JsonResponse
    {
        return response()->json(['status' => true, 'pesan' => $pesan, 'data' => $data]);
    }

    protected function tidakAda(string $pesan): JsonResponse
    {
        return response()->json(['status' => false, 'pesan' => $pesan, 'data' => null], 404);
    }
}