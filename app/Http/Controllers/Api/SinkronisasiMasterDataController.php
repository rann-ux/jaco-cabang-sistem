<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Promo;
use App\Services\IntegrasiPusatService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SinkronisasiMasterDataController extends Controller
{
    public function syncProduk(Request $request)
    {
        $validated = $request->validate([
            'data' => 'required|array|min:1',
            'data.*.kode_produk' => 'required|string|max:30',
            'data.*.nama_produk' => 'required|string|max:150',
            'data.*.kategori' => 'required|string|max:50',
            'data.*.harga' => 'required|numeric|min:0',
            'data.*.masa_garansi' => 'required|integer|min:0',
        ]);

        $result = DB::transaction(function () use ($validated) {
            $created = 0;
            $updated = 0;

            foreach ($validated['data'] as $item) {
                $produk = Produk::where(
                    'kode_produk',
                    $item['kode_produk']
                )->first();

                if ($produk) {
                    $produk->update($item);
                    $updated++;
                } else {
                    Produk::create($item);
                    $created++;
                }
            }

            return [
                'created' => $created,
                'updated' => $updated,
                'total' => count($validated['data']),
            ];
        });

        return response()->json([
            'message' => 'Sinkronisasi produk berhasil.',
            'data' => $result,
        ]);
    }

    public function syncPromo(Request $request)
    {
        $validated = $request->validate([
            'data' => 'required|array|min:1',
            'data.*.kode_promo' => 'required|string|max:30',
            'data.*.deskripsi' => 'required|string|max:255',
            'data.*.jenis_potongan' => 'required|in:persen,nominal',
            'data.*.nilai' => 'required|numeric|gt:0',
            'data.*.tgl_mulai' => 'required|date',
            'data.*.tgl_selesai' => 'required|date|after_or_equal:data.*.tgl_mulai',
            'data.*.status' => 'required|string|max:20',
        ]);

        foreach ($validated['data'] as $index => $item) {
            if (
                $item['jenis_potongan'] === 'persen'
                && $item['nilai'] > 100
            ) {
                return response()->json([
                    'message' => 'Validasi gagal.',
                    'errors' => [
                        "data.$index.nilai" => [
                            'Nilai diskon persentase tidak boleh lebih dari 100.'
                        ],
                    ],
                ], 422);
            }
        }

        $result = DB::transaction(function () use ($validated) {
            $created = 0;
            $updated = 0;

            foreach ($validated['data'] as $item) {
                $promo = Promo::where(
                    'kode_promo',
                    $item['kode_promo']
                )->first();

                if ($promo) {
                    $promo->update($item);
                    $updated++;
                } else {
                    Promo::create($item);
                    $created++;
                }
            }

            return [
                'created' => $created,
                'updated' => $updated,
                'total' => count($validated['data']),
            ];
        });

        return response()->json([
            'message' => 'Sinkronisasi promo berhasil.',
            'data' => $result,
        ]);
    }

    // B14: Lihat daftar produk (Read-Only cabang)
    public function indexProduk()
    {
        return response()->json([
            'message' => 'Daftar produk berhasil diambil.',
            'data' => Produk::all(),
        ]);
    }

    // B15: Lihat daftar promo aktif
    public function indexPromo()
    {
        $hariIni = now()->toDateString();
        $promoAktif = Promo::where('status', 'aktif')
            ->whereDate('tgl_mulai', '<=', $hariIni)
            ->whereDate('tgl_selesai', '>=', $hariIni)
            ->get();

        return response()->json([
            'message' => 'Daftar promo aktif berhasil diambil.',
            'data' => $promoAktif,
        ]);
    }

    // A4: Tarik & perbarui produk dari Central Mock
    public function tarikProdukDariPusat(IntegrasiPusatService $integrasi)
    {
        try {
            $hasil = $integrasi->ambilProdukPusat();
            $items = $hasil['data'] ?? [];

            $result = DB::transaction(function () use ($items) {
                $created = 0;
                $updated = 0;

                foreach ($items as $item) {
                    $produk = Produk::where('kode_produk', $item['kode_produk'])->first();
                    $payload = [
                        'nama_produk' => $item['nama_produk'],
                        'kategori' => $item['kategori'] ?? 'Umum',
                        'harga' => $item['harga'],
                        'masa_garansi' => $item['masa_garansi'] ?? 12,
                    ];

                    if ($produk) {
                        $produk->update($payload);
                        $updated++;
                    } else {
                        Produk::create(array_merge(['kode_produk' => $item['kode_produk']], $payload));
                        $created++;
                    }
                }

                return [
                    'created' => $created,
                    'updated' => $updated,
                    'total' => count($items),
                ];
            });

            return response()->json([
                'message' => 'Sinkronisasi produk dari pusat (A4) berhasil.',
                'data' => $result,
            ]);
        } catch (RuntimeException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 502);
        }
    }

    // A5: Tarik & perbarui promo dari Central Mock
    public function tarikPromoDariPusat(IntegrasiPusatService $integrasi)
    {
        try {
            $hasil = $integrasi->ambilPromoPusat();
            $items = $hasil['data'] ?? [];

            $result = DB::transaction(function () use ($items) {
                $created = 0;
                $updated = 0;

                foreach ($items as $item) {
                    $promo = Promo::where('kode_promo', $item['kode_promo'])->first();
                    $payload = [
                        'deskripsi' => $item['deskripsi'] ?? '',
                        'jenis_potongan' => $item['jenis_potongan'],
                        'nilai' => $item['nilai'],
                        'tgl_mulai' => $item['tgl_mulai'],
                        'tgl_selesai' => $item['tgl_selesai'],
                        'status' => $item['status'] ?? 'aktif',
                    ];

                    if ($promo) {
                        $promo->update($payload);
                        $updated++;
                    } else {
                        Promo::create(array_merge(['kode_promo' => $item['kode_promo']], $payload));
                        $created++;
                    }
                }

                return [
                    'created' => $created,
                    'updated' => $updated,
                    'total' => count($items),
                ];
            });

            return response()->json([
                'message' => 'Sinkronisasi promo dari pusat (A5) berhasil.',
                'data' => $result,
            ]);
        } catch (RuntimeException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 502);
        }
    }
}