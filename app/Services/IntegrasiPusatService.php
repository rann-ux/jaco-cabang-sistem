<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;
use RuntimeException;

class IntegrasiPusatService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim(
            config('services.central_mock.url'),
            '/'
        );
    }

    // A1: Kirim Laporan Harian
    public function kirimLaporanHarian(array $data): array
    {
        return $this->kirim('/api/v1/laporan-harian', $data);
    }

    // A2: Kirim Transaksi Faktur & Pembayaran
    public function kirimTransaksi(array $data): array
    {
        return $this->kirim('/api/v1/transaksi', $data);
    }

    // A3: Kirim Transaksi Kas
    public function kirimKas(array $data): array
    {
        return $this->kirim('/api/v1/kas', $data);
    }

    // A7: Kirim Konfirmasi Penerimaan Barang
    public function kirimPenerimaanBarang(array $data): array
    {
        return $this->kirim('/api/v1/penerimaan-barang', $data);
    }

    // A4: Ambil Data Produk dari Pusat
    public function ambilProdukPusat(): array
    {
        return $this->ambil('/api/v1/produk');
    }

    // A5: Ambil Data Promo dari Pusat
    public function ambilPromoPusat(): array
    {
        return $this->ambil('/api/v1/promo');
    }

    // A6: Ambil Daftar Pengiriman Barang dari Pusat
    public function ambilPengirimanPusat(int $idCabang): array
    {
        return $this->ambil('/api/v1/pengiriman-barang', ['id_cabang' => $idCabang]);
    }

    // A8: Cek Stok Antarcabang
    public function cekStokAntarcabang(int $idProduk): array
    {
        return $this->ambil('/api/v1/stok-antarcabang', ['id_produk' => $idProduk]);
    }

    protected function kirim(string $endpoint, array $data): array
    {
        try {
            $response = Http::acceptJson()
                ->timeout(10)
                ->post($this->baseUrl . $endpoint, $data);

            if (!$response->successful()) {
                throw new RuntimeException(
                    'Sistem pusat menolak data. HTTP ' . $response->status()
                );
            }

            return $response->json() ?? [];
        } catch (ConnectionException $e) {
            throw new RuntimeException(
                'Tidak dapat terhubung ke sistem pusat.',
                0,
                $e
            );
        }
    }

    protected function ambil(string $endpoint, array $query = []): array
    {
        try {
            $response = Http::acceptJson()
                ->timeout(10)
                ->get($this->baseUrl . $endpoint, $query);

            if (!$response->successful()) {
                throw new RuntimeException(
                    'Sistem pusat gagal merespons. HTTP ' . $response->status()
                );
            }

            return $response->json() ?? [];
        } catch (ConnectionException $e) {
            throw new RuntimeException(
                'Tidak dapat terhubung ke sistem pusat.',
                0,
                $e
            );
        }
    }
}