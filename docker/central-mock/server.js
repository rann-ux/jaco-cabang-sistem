const express = require("express");

const app = express();
const PORT = process.env.PORT || 3000;

app.use(express.json());

// Health check
app.get("/health", (req, res) => {
    res.status(200).json({
        success: true,
        service: "SIMPUL Central Mock Service",
        message: "Central Mock Service berjalan."
    });
});

// A1: Menerima laporan harian dari cabang
app.post("/api/v1/laporan-harian", (req, res) => {
    const { id_laporan, id_cabang, tanggal } = req.body;

    if (!id_laporan || !id_cabang || !tanggal) {
        return res.status(422).json({
            success: false,
            message: "Data laporan harian belum lengkap."
        });
    }

    return res.status(201).json({
        success: true,
        message: "Laporan harian berhasil diterima oleh sistem pusat.",
        data: {
            id_laporan,
            id_cabang,
            tanggal,
            status_sinkronisasi: "diterima"
        }
    });
});

// A2: Menerima data transaksi dari cabang
app.post("/api/v1/transaksi", (req, res) => {
    const { id_transaksi, id_cabang, total, tanggal } = req.body;

    if (!id_transaksi || !id_cabang || total === undefined || !tanggal) {
        return res.status(422).json({
            success: false,
            message: "Data transaksi belum lengkap."
        });
    }

    return res.status(201).json({
        success: true,
        message: "Data transaksi berhasil diterima oleh sistem pusat.",
        data: {
            id_transaksi,
            id_cabang,
            total,
            tanggal,
            status_sinkronisasi: "diterima"
        }
    });
});

// A3: Menerima transaksi kas dari cabang (manual maupun otomatis dari pembayaran)
app.post("/api/v1/kas", (req, res) => {
    const {
        id_kas,
        id_cabang,
        id_faktur,
        jenis,
        jumlah,
        tanggal,
        keterangan
    } = req.body;

    if (
        !id_kas ||
        !id_cabang ||
        !["masuk", "keluar", "setoran"].includes(jenis) ||
        jumlah === undefined ||
        Number(jumlah) <= 0 ||
        !tanggal
    ) {
        return res.status(422).json({
            success: false,
            message: "Data transaksi kas belum lengkap atau tidak valid."
        });
    }

    return res.status(201).json({
        success: true,
        message: "Transaksi kas berhasil diterima oleh sistem pusat.",
        data: {
            id_kas,
            id_cabang,
            id_faktur: id_faktur ?? null,
            jenis,
            jumlah,
            tanggal,
            keterangan: keterangan ?? null,
            status_sinkronisasi: "diterima"
        }
    });
});

// A4: Simulasi data produk dari pusat
app.get("/api/v1/produk", (req, res) => {
    return res.status(200).json({
        success: true,
        message: "Data produk pusat berhasil diambil.",
        data: [
            { kode_produk: "PRD-001", nama_produk: "Kursi Pijat Elektrik 4D", kategori: "Terapi", harga: 8500000, masa_garansi: 24 },
            { kode_produk: "PRD-002", nama_produk: "Treadmill Elektrik Lipat", kategori: "Kebugaran", harga: 4200000, masa_garansi: 12 }
        ]
    });
});

// A5: Simulasi data promo aktif dari pusat
app.get("/api/v1/promo", (req, res) => {
    return res.status(200).json({
        success: true,
        message: "Data promo aktif pusat berhasil diambil.",
        data: [
            { kode_promo: "HEMAT10", deskripsi: "Diskon 10% Akhir Tahun", jenis_potongan: "persen", nilai: 10, tgl_mulai: "2026-01-01", tgl_selesai: "2026-12-31", status: "aktif" }
        ]
    });
});

// A6: Simulasi daftar kiriman barang dari pusat
app.get("/api/v1/pengiriman-barang", (req, res) => {
    return res.status(200).json({
        success: true,
        message: "Daftar pengiriman barang pusat berhasil diambil.",
        data: [
            { no_dokumen_pusat: "KRM-2026-001", id_cabang: 3, id_produk: 1, nama_produk: "Kursi Pijat Elektrik 4D", jumlah: 10, tanggal: "2026-11-28" }
        ]
    });
});

// A7: Menerima konfirmasi penerimaan barang dari cabang
app.post("/api/v1/penerimaan-barang", (req, res) => {
    const { id_penerimaan, id_cabang, tanggal } = req.body;

    if (!id_penerimaan || !id_cabang || !tanggal) {
        return res.status(422).json({
            success: false,
            message: "Data penerimaan barang belum lengkap."
        });
    }

    return res.status(201).json({
        success: true,
        message: "Konfirmasi penerimaan barang berhasil diterima.",
        data: {
            id_penerimaan,
            id_cabang,
            tanggal,
            status_sinkronisasi: "diterima"
        }
    });
});

// A8: Simulasi cek stok antarcabang
app.get("/api/v1/stok-antarcabang", (req, res) => {
    const idProduk = Number(req.query.id_produk || 1);
    return res.status(200).json({
        success: true,
        message: "Stok antarcabang berhasil diambil.",
        data: [
            { id_cabang: 3, nama_cabang: "SIMPUL Gudang Jambi", id_produk: idProduk, jumlah: 0 },
            { id_cabang: 6, nama_cabang: "SIMPUL Gudang Palembang", id_produk: idProduk, jumlah: 15 },
            { id_cabang: 12, nama_cabang: "SIMPUL Gudang Pekanbaru", id_produk: idProduk, jumlah: 21 }
        ]
    });
});

app.listen(PORT, "0.0.0.0", () => {
    console.log(`SIMPUL Central Mock Service berjalan pada port ${PORT}`);
});