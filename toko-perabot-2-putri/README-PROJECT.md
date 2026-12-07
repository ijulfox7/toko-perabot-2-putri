# Toko Perabot 2 Putri — Laravel

Project backend Company Profile untuk tugas sebelum UAS. Struktur dasar Laravel berasal dari project contoh UTS, sedangkan modul domain telah disesuaikan untuk toko perlengkapan rumah tangga.

## Modul
- Website publik: Beranda, katalog/detail produk, artikel, tentang kami.
- Admin: login/logout manual berbasis Laravel Session, dashboard, CRUD produk, CRUD artikel, CRUD galeri, edit profil toko.
- Validasi Laravel pada seluruh form.
- Upload gambar ke `storage/app/public/uploads`.
- Export laporan produk PDF dengan DomPDF.

## Persiapan (Windows PowerShell)
1. Ekstrak ZIP, buka folder project di VS Code.
2. Pastikan PHP 8.3+, Composer, Node.js dan MySQL tersedia.
3. Jalankan:
   ```bash
   composer install
   composer update barryvdh/laravel-dompdf
   npm install
   ```
4. Salin `.env.example` menjadi `.env`, atur database MySQL:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=toko_perabot_2_putri
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Buat database `toko_perabot_2_putri` di phpMyAdmin.
6. Jalankan:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   npm run build
   php artisan serve
   ```
7. Buka `http://127.0.0.1:8000`.

## Login admin awal
- Email: `admin@perabot2putri.test`
- Password: `admin12345`

Segera ganti password setelah login dan jangan gunakan kredensial contoh ini pada hosting publik.

## Catatan sebelum demo
- Isi alamat dan nomor telepon toko melalui Admin > Profil Toko.
- Tambahkan data produk beserta foto, artikel, dan galeri.
- Pastikan ekstensi PHP `gd` aktif bila DomPDF memerlukan dukungan gambar.
- PDF laporan tersedia di Admin > Kelola Produk > Cetak PDF.
- Simpan file SQL dari phpMyAdmin (Export) untuk pengumpulan.
- Buat video demo yang memperlihatkan login, dashboard, tambah/edit/hapus, upload gambar, cetak PDF, dan logout.
- GitHub dan Google Drive harus dapat diakses dosen sesuai instruksi PDF.
