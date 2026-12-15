# PakanKu – Sistem Informasi Toko Pakan Ternak
Proyek CodeIgniter 4 + MySQL (HeidiSQL) berdasarkan database hasil normalisasi 3NF (9 tabel).

## Fitur
- Dashboard: omzet & belanja bulan ini, grafik penjualan 7 hari, barang terlaris, peringatan stok menipis
- CRUD data master: Barang, Kategori, Supplier, Pelanggan, Karyawan
- Transaksi Penjualan & Pembelian (header + detail, banyak barang per nota)
- Stok otomatis berkurang saat jual, bertambah saat beli, dan dikembalikan saat transaksi dihapus
- Harga jual disimpan per transaksi (`harga_satuan`) sehingga riwayat tidak berubah
- Nota dapat dicetak, tampilan responsif (HP/laptop)

## Kebutuhan
PHP 8.1+ (ekstensi `intl`, `mbstring`, `mysqli`), Composer, MySQL/MariaDB (XAMPP / Laragon), HeidiSQL.

## Cara Menjalankan
1. **Buat project CodeIgniter 4** (di terminal):
   ```
   composer create-project codeigniter4/appstarter pakanku
   ```
2. **Salin isi folder ini** ke dalam folder `pakanku` hasil langkah 1, timpa jika diminta:
   `app/`, `public/assets/`, `database/`, dan `env.example`.
3. **Buat database di HeidiSQL**
   - Buka HeidiSQL → sambungkan ke server MySQL (user `root`).
   - Menu **File → Run SQL file...** → pilih `database/pakan_db.sql` → jalankan.
   - Database `pakan_db` berisi 9 tabel beserta data contoh.
4. **Konfigurasi**: ganti nama `env.example` menjadi `.env`, lalu sesuaikan username/password database.
5. **Jalankan**:
   ```
   cd pakanku
   php spark serve
   ```
   Buka http://localhost:8080

## Struktur Penting
```
app/Config/Routes.php          rute aplikasi
app/Controllers/BaseCrud.php   CRUD generik data master
app/Controllers/BaseTransaksi.php  logika penjualan & pembelian + stok
app/Models/                    9 model sesuai tabel hasil normalisasi
app/Views/                     layout, dashboard, crud/, transaksi/
public/assets/                 css & js
database/pakan_db.sql          skema + data contoh (untuk HeidiSQL)
```

## Catatan
- Opsional: aktifkan proteksi CSRF dengan membuka `app/Config/Filters.php` dan mengaktifkan `'csrf'` pada `$globals['before']` (semua form sudah memakai `csrf_field()`).
- Tampilan memakai CDN (Bootstrap, Chart.js, SweetAlert2), jadi butuh koneksi internet saat dibuka.
