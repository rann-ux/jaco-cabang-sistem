{{-- Modal Keluar Akun (FigCraft 5216) --}}
<div id="modalLogout" class="modal-backdrop hidden" onclick="if(event.target===this) closeModal('modalLogout')">
    <div class="modal-card modal-card-sm" style="padding: 26px 24px 22px; text-align: center;">
        <div style="width: 44px; height: 44px; border-radius: 10px; background: #FFF0F0; color: #D34E58; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 14px;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        </div>
        <div style="font-size: 16px; font-weight: 700; color: #18181B; margin-bottom: 6px;">Keluar dari akun?</div>
        <div style="font-size: 12px; color: #71717A; line-height: 1.5; margin-bottom: 20px;">
            Sesi kamu akan diakhiri dan kamu kembali ke halaman masuk.
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
            <button type="button" class="btn btn-outline" onclick="closeModal('modalLogout')">Batal</button>
            <button type="button" class="btn btn-danger" onclick="confirmLogout()">Keluar</button>
        </div>
    </div>
</div>

{{-- Modal Tambah Pelanggan (B13) --}}
<div id="modalPelanggan" class="modal-backdrop hidden" onclick="if(event.target===this) closeModal('modalPelanggan')">
    <div class="modal-card">
        <div style="padding: 18px 22px; border-bottom: 1px solid #F1F1F4; display: flex; align-items: center; justify-content: space-between;">
            <div>
                <div style="font-size: 15px; font-weight: 700; color: #18181B;">Tambah Pelanggan Baru</div>
                <div style="font-size: 11.5px; color: #71717A;">Pelanggan showroom yang dikelola cabang (B13).</div>
            </div>
            <button type="button" onclick="closeModal('modalPelanggan')" style="color: #71717A; font-size: 18px;">&times;</button>
        </div>
        <form onsubmit="submitPelanggan(event)" style="padding: 20px 22px; display: flex; flex-direction: column; gap: 14px;">
            <div>
                <label style="display:block; font-size: 11.5px; font-weight: 600; color: #27272A; margin-bottom: 6px;">Nama Pelanggan</label>
                <input id="inputPelNama" type="text" class="input" style="width:100%;" placeholder="Contoh: Hendra Wijaya" required>
            </div>
            <div>
                <label style="display:block; font-size: 11.5px; font-weight: 600; color: #27272A; margin-bottom: 6px;">Alamat Lengkap</label>
                <input id="inputPelAlamat" type="text" class="input" style="width:100%;" placeholder="Contoh: Jl. Melati No. 18" required>
            </div>
            <div>
                <label style="display:block; font-size: 11.5px; font-weight: 600; color: #27272A; margin-bottom: 6px;">No. HP / WhatsApp</label>
                <input id="inputPelHp" type="text" class="input" style="width:100%;" placeholder="Contoh: 0812-7000-8899" required>
            </div>
            <div style="display:flex; justify-content:flex-end; gap: 10px; margin-top: 6px;">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalPelanggan')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Pelanggan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Catat Pembayaran Faktur (B3) --}}
<div id="modalBayar" class="modal-backdrop hidden" onclick="if(event.target===this) closeModal('modalBayar')">
    <div class="modal-card">
        <div style="padding: 18px 22px; border-bottom: 1px solid #F1F1F4; display: flex; align-items: center; justify-content: space-between;">
            <div>
                <div style="font-size: 15px; font-weight: 700; color: #18181B;">Catat Pembayaran Faktur</div>
                <div id="bayarFakturSub" style="font-size: 11.5px; color: #71717A;">Pembayaran cicilan diperbolehkan; otomatis membentuk Kas Masuk (B3, B9).</div>
            </div>
            <button type="button" onclick="closeModal('modalBayar')" style="color: #71717A; font-size: 18px;">&times;</button>
        </div>
        <form onsubmit="submitPembayaran(event)" style="padding: 20px 22px; display: flex; flex-direction: column; gap: 14px;">
            <input type="hidden" id="bayarFakturNo">
            <div style="background: #F8F9FA; border: 1px solid #E4E4E7; border-radius: 8px; padding: 12px; display: flex; justify-content: space-between; font-size: 12px;">
                <div>
                    <div style="color:#71717A;">Sisa Tagihan</div>
                    <div id="bayarSisaLabel" class="font-heading" style="font-size: 16px; font-weight: 800; color: #18181B;">Rp 0</div>
                </div>
                <div style="text-align:right;">
                    <div style="color:#71717A;">Pelanggan</div>
                    <div id="bayarPelangganLabel" style="font-weight: 600; color: #18181B;">-</div>
                </div>
            </div>
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div>
                    <label style="display:block; font-size: 11.5px; font-weight: 600; color: #27272A; margin-bottom: 6px;">Metode Pembayaran</label>
                    <select id="bayarMetode" class="select" style="width:100%;">
                        <option value="transfer">Transfer Bank</option>
                        <option value="tunai">Tunai</option>
                        <option value="debit">Kartu Debit</option>
                        <option value="kredit">Kartu Kredit</option>
                    </select>
                </div>
                <div>
                    <label style="display:block; font-size: 11.5px; font-weight: 600; color: #27272A; margin-bottom: 6px;">Jumlah Bayar (Rp)</label>
                    <input id="bayarNominal" type="number" min="1000" step="1000" class="input" style="width:100%;" required>
                </div>
            </div>
            <div>
                <label style="display:block; font-size: 11.5px; font-weight: 600; color: #27272A; margin-bottom: 6px;">Bukti / Catatan Referensi</label>
                <input id="bayarBukti" type="text" class="input" style="width:100%;" placeholder="Contoh: TRF-BCA-20261120">
            </div>
            <div style="display:flex; justify-content:flex-end; gap: 10px; margin-top: 4px;">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalBayar')">Batal</button>
                <button type="submit" class="btn btn-success">Simpan Pembayaran</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Detail Faktur & PO Pengantaran --}}
<div id="modalDetailFaktur" class="modal-backdrop hidden" onclick="if(event.target===this) closeModal('modalDetailFaktur')">
    <div class="modal-card modal-card-lg">
        <div style="padding: 18px 22px; border-bottom: 1px solid #F1F1F4; display: flex; align-items: center; justify-content: space-between;">
            <div>
                <div id="detailFakturTitle" style="font-size: 15px; font-weight: 700; color: #18181B;">Detail Faktur</div>
                <div id="detailFakturMeta" style="font-size: 11.5px; color: #71717A;">Rincian item, draf PO pengantaran otomatis (B6), dan status verifikasi.</div>
            </div>
            <button type="button" onclick="closeModal('modalDetailFaktur')" style="color: #71717A; font-size: 18px;">&times;</button>
        </div>
        <div id="detailFakturBody" style="padding: 20px 22px;"></div>
    </div>
</div>

{{-- Modal Catat Kas (B9) --}}
<div id="modalCatatKas" class="modal-backdrop hidden" onclick="if(event.target===this) closeModal('modalCatatKas')">
    <div class="modal-card">
        <div style="padding: 18px 22px; border-bottom: 1px solid #F1F1F4; display: flex; align-items: center; justify-content: space-between;">
            <div>
                <div style="font-size: 15px; font-weight: 700; color: #18181B;">Catat Transaksi Kas</div>
                <div style="font-size: 11.5px; color: #71717A;">Catat kas keluar operasional atau setoran ke kantor pusat (B9).</div>
            </div>
            <button type="button" onclick="closeModal('modalCatatKas')" style="color: #71717A; font-size: 18px;">&times;</button>
        </div>
        <form onsubmit="submitKas(event)" style="padding: 20px 22px; display: flex; flex-direction: column; gap: 14px;">
            <div>
                <label style="display:block; font-size: 11.5px; font-weight: 600; color: #27272A; margin-bottom: 6px;">Jenis Transaksi</label>
                <select id="kasJenisInput" class="select" style="width:100%;">
                    <option value="kas_keluar">Kas Keluar Operasional</option>
                    <option value="setoran">Setoran ke Kantor Pusat</option>
                    <option value="kas_masuk">Kas Masuk Lainnya</option>
                </select>
            </div>
            <div>
                <label style="display:block; font-size: 11.5px; font-weight: 600; color: #27272A; margin-bottom: 6px;">Keterangan</label>
                <input id="kasKetInput" type="text" class="input" style="width:100%;" placeholder="Contoh: Pembelian perlengkapan operasional" required>
            </div>
            <div>
                <label style="display:block; font-size: 11.5px; font-weight: 600; color: #27272A; margin-bottom: 6px;">Jumlah (Rp)</label>
                <input id="kasJumlahInput" type="number" min="1000" step="1000" class="input" style="width:100%;" placeholder="150000" required>
            </div>
            <div style="display:flex; justify-content:flex-end; gap: 10px; margin-top: 4px;">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalCatatKas')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Transaksi Kas</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Pusat Bantuan --}}
<div id="modalBantuan" class="modal-backdrop hidden" onclick="if(event.target===this) closeModal('modalBantuan')">
    <div class="modal-card">
        <div style="padding: 18px 22px; border-bottom: 1px solid #F1F1F4; display: flex; align-items: center; justify-content: space-between;">
            <div style="font-size: 15px; font-weight: 700; color: #18181B;">Pusat Bantuan Sistem JACO</div>
            <button type="button" onclick="closeModal('modalBantuan')" style="color: #71717A; font-size: 18px;">&times;</button>
        </div>
        <div style="padding: 20px 22px; font-size: 12.5px; color: #52525B; line-height: 1.6;">
            <p style="margin-bottom: 10px;"><strong>Hak Akses 5 Peran (Keycloak RBAC):</strong></p>
            <ul style="padding-left: 18px; margin-bottom: 14px; display: flex; flex-direction: column; gap: 4px;">
                <li><strong>Admin Cabang (<code>test.admin</code>):</strong> Kelola pelanggan, buku kas, dan kirim 4 laporan harian.</li>
                <li><strong>Sales Cabang (<code>test.sales</code>):</strong> Buat faktur penjualan, catat pembayaran, lihat stok &amp; katalog.</li>
                <li><strong>Petugas Gudang (<code>test.gudang</code>):</strong> Konfirmasi penerimaan barang pusat &amp; pantau mutasi stok.</li>
                <li><strong>Manajer Cabang (<code>test.manajer</code>):</strong> Pantau dashboard, stok, kas, dan laporan cabang.</li>
                <li><strong>Admin Pusat (<code>test.pusat</code>):</strong> Verifikasi pembayaran cabang (A9) &amp; kirim barang ke cabang (A6) di Portal Pusat.</li>
            </ul>
            <p>Klik ikon <strong>•••</strong> di pojok kiri bawah untuk berganti peran uji secara langsung.</p>
            <div style="display:flex; justify-content:flex-end; margin-top: 16px;">
                <button type="button" class="btn btn-primary" onclick="closeModal('modalBantuan')">Mengerti</button>
            </div>
        </div>
    </div>
</div>
