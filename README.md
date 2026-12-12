# My-Finance

Aplikasi pengelolaan keuangan pribadi berbasis Laravel untuk Tugas Besar IPL.

**Status proyek (12 Desember 2026): Mentoring 1 dan Mentoring 2 selesai; tahap Final berikutnya.**

## Anggota kelompok
| Nama | Tanggung jawab |
|---|---|
| Kevin Cahyawiguna | Autentikasi dan profil |
| Muchammad Rizal Sobari | Kategori dan transaksi |
| Muh. Zacky Yasir Syifa | Dashboard, layout dan laporan |
| Muhammad Farielyabi Ghani | Anggaran dan notifikasi |
| Faishal Akbar Widyatna | Fondasi, target tabungan, integrasi dan pengujian (ketua/koordinator) |

## Teknologi
Laravel, PHP, MySQL (XAMPP), Blade, CSS, JavaScript dan GitHub.

## Fitur utama
- Registrasi, login, logout dan pengelolaan profil pengguna.
- Dashboard dengan ringkasan saldo, pemasukan dan pengeluaran.
- CRUD (tambah, lihat, ubah, hapus) kategori dan transaksi keuangan.
- Pengelolaan anggaran dan notifikasi batas pengeluaran.
- Pengelolaan target tabungan dan progresnya.
- Laporan keuangan berdasarkan periode.

Fitur di atas merupakan cakupan implementasi sampai Mentoring 2. Pengujian menyeluruh dan penyempurnaan dilakukan pada tahap Final.

## Cara menjalankan aplikasi
Pastikan PHP, Composer, Git, dan XAMPP tersedia. Node.js dan npm diperlukan jika proyek menggunakan Vite.

1. Clone repository dan masuk ke folder proyek:

```bash
git clone https://github.com/faishalpdkn-dotcom/My-Finance.git
cd My-Finance
composer install
```

2. Jika `.env` belum ada, salin `.env.example` menjadi `.env` (CMD Windows), lalu buat application key:

```cmd
copy .env.example .env
php artisan key:generate
```

3. Aktifkan Apache dan MySQL pada XAMPP. Buat database melalui phpMyAdmin, misalnya `my_finance`.

4. Sesuaikan konfigurasi database di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=my_finance
DB_USERNAME=root
DB_PASSWORD=
```

Nama database, port dan kredensial di atas adalah contoh konfigurasi lokal; sesuaikan dengan XAMPP masing-masing.

5. Jalankan migration:

```bash
php artisan config:clear
php artisan migrate
```

6. Jika proyek menggunakan Vite dan aset belum dibangun, jalankan:

```bash
npm install
npm run build
```

7. Jalankan aplikasi:

```bash
php artisan serve
```

Buka http://127.0.0.1:8000 di browser.

### Jika sebelumnya sudah pernah melakukan setup
Aktifkan MySQL pada XAMPP, buka folder proyek, lalu jalankan `php artisan serve`. Jika terdapat perubahan dependency atau migration setelah mengambil commit terbaru, jalankan perintah instalasi atau migration yang relevan terlebih dahulu. Tidak perlu membuat ulang `.env` atau application key yang sudah benar.

## Progres pengembangan
| Tahap | Hasil | Status |
|---|---|---|
| Mentoring 1 | Fondasi Laravel dan MySQL, autentikasi, dashboard, navigasi, integrasi awal, guest layout, CSS dan JavaScript | Selesai |
| Mentoring 2 | Pengembangan profil, CRUD kategori/transaksi, dashboard dinamis/laporan, anggaran/notifikasi dan target tabungan | Selesai |
| Final | Pengujian, keamanan, perbaikan bug, penyempurnaan tampilan, integrasi akhir dan dokumentasi | Berikutnya |

Status mentoring berdasarkan laporan kelompok. Dokumen ini tidak menyatakan bahwa seluruh test case telah lulus; hasil pengujian serta riwayat commit dan merge perlu diperiksa pada repository.

## Dokumentasi proyek
- [PRD.md](PRD.md): kebutuhan aplikasi dan cakupan fitur.
- [todo.md](todo.md): pembagian tugas, progres mentoring dan checklist Final.
- [CLAUDE.md](CLAUDE.md): aturan pengembangan, keamanan, Git dan penggunaan AI.
