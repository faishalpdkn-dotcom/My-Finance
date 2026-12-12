# PRD — My-Finance

**Tugas Besar IPL | Pembaruan Mentoring 2 | 12 Desember 2026**

## 1. Deskripsi
My-Finance adalah aplikasi web pengelolaan keuangan pribadi untuk mencatat pemasukan, pengeluaran, anggaran, dan target tabungan.

## 2. Tujuan
- Memudahkan pengguna mencatat transaksi keuangan.
- Menampilkan ringkasan saldo dan laporan keuangan.
- Membantu pengguna mengatur anggaran dan target tabungan.

## 3. Fitur utama dan perkembangan
| Fitur | Mentoring 1 | Mentoring 2 |
|---|---|---|
| Autentikasi dan profil | Registrasi, login, logout, fondasi pengguna | Pengelolaan profil pengguna |
| Kategori | Model dan struktur database | Tambah, lihat, ubah, hapus kategori |
| Transaksi | Model dan struktur database | CRUD pemasukan dan pengeluaran, validasi dasar |
| Dashboard | Tampilan awal dan navigasi | Ringkasan saldo, pemasukan, pengeluaran berdasarkan data |
| Laporan | Fondasi tampilan | Ringkasan keuangan berdasarkan periode |
| Anggaran | Fondasi anggaran dan notifikasi | CRUD anggaran dan notifikasi batas pengeluaran |
| Target tabungan | Fondasi model dan integrasi awal | CRUD target dan pemantauan progres tabungan |

Mentoring 1 dan Mentoring 2 dinyatakan selesai berdasarkan laporan kelompok. Rincian fitur mengikuti pembagian tugas yang disepakati; hasil uji setiap fungsi belum diaudit dari repository.

## 4. Teknologi
Laravel, PHP, Blade, HTML, CSS, JavaScript, MySQL (XAMPP), Git dan GitHub.

## 5. Arsitektur MVC
- Model: mengelola data dan relasi database menggunakan Eloquent.
- View: menampilkan antarmuka pengguna menggunakan Blade.
- Controller: menerima permintaan, melakukan validasi dan mengatur proses aplikasi.
- Routes: menghubungkan URL dengan controller dan middleware.

## 6. Database
Rancangan tabel utama: `users`, `categories`, `transactions`, `budgets`, `savings_goals`. Struktur kolom dan relasi mengikuti migration proyek yang ada.

## 7. Kebutuhan sistem
- Pengguna harus login untuk mengakses data pribadi.
- Nominal transaksi harus valid dan lebih dari nol.
- Pengguna hanya boleh mengakses data miliknya sendiri.
- Saldo dihitung dari pemasukan dikurangi pengeluaran.
- Ringkasan dashboard, laporan, dan anggaran harus konsisten dengan transaksi.
- Target tabungan menampilkan progres sesuai data yang tersimpan.
- Tampilan mudah digunakan dan pesan kesalahan jelas.

## 8. Tahapan pengembangan
| Tahap | Fokus | Status |
|---|---|---|
| Mentoring 1 | Fondasi aplikasi, database, autentikasi dan tampilan awal | Selesai |
| Mentoring 2 | Implementasi dan integrasi fitur utama | Selesai |
| Final | Pengujian menyeluruh, perbaikan bug, penyempurnaan dan dokumentasi | Berikutnya |

## 9. Kriteria penerimaan final
- Seluruh alur utama dapat digunakan tanpa error yang menghambat pengguna.
- Operasi CRUD menyimpan perubahan dengan benar di database.
- Perhitungan saldo, laporan, anggaran dan progres tabungan sesuai data uji.
- Validasi input dan pembatasan akses antar pengguna berjalan dengan benar.
- Tampilan, navigasi, pesan kesalahan dan dokumentasi siap untuk demonstrasi.
- Bukti pengujian serta riwayat kontribusi anggota tersedia.
