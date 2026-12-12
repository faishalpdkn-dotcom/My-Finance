# TODO — My-Finance

**Pembaruan: 12 Desember 2026 — Mentoring 2**

## Ringkasan progres
- [x] Mentoring 1 — Fondasi aplikasi.
- [x] Mentoring 2 — Pengembangan fitur utama.
- [ ] Final — Pengujian dan penyempurnaan.

Status kedua mentoring mengikuti laporan kelompok. Checklist implementasi di bawah mengikuti pembagian tugas sebelumnya, bukan hasil audit commit atau pengujian independen.

## Mentoring 1 — Fondasi aplikasi (selesai)
| Anggota | Pekerjaan |
|---|---|
| Faishal (commit 1) | Inisialisasi dan konfigurasi dasar Laravel |
| Kevin | Autentikasi dan database pengguna |
| Rizal | Fondasi kategori dan transaksi |
| Zacky | Dashboard, layout, dan navigasi |
| Farielyabi | Fondasi anggaran dan komponen notifikasi |
| Faishal (commit 2) | Fondasi target tabungan, seeder, routing, integrasi dan pengujian awal |

- [x] Commit seluruh anggota.
- [x] Commit tambahan tampilan guest, CSS dan JavaScript.
- [x] Menjalankan aplikasi hasil clone dengan MySQL.

## Mentoring 2 — Pengembangan fitur (selesai)
- [x] Kevin: pengelolaan profil pengguna.
- [x] Rizal: CRUD kategori dan transaksi beserta validasi dasar.
- [x] Zacky: dashboard dinamis dan laporan keuangan.
- [x] Farielyabi: CRUD anggaran dan notifikasi batas pengeluaran.
- [x] Faishal: CRUD target tabungan dan integrasi fitur.

| Anggota | Branch Mentoring 2 sesuai rencana | Hasil pekerjaan |
|---|---|---|
| Kevin Cahyawiguna | `Finance/kevin/02` | Pengelolaan profil pengguna |
| Muchammad Rizal Sobari | `Finance/rizal/02` | Pengelolaan kategori dan transaksi |
| Muh. Zacky Yasir Syifa | `Finance/zacky/02` | Dashboard dinamis dan laporan |
| Muhammad Farielyabi Ghani | `Finance/farielyabi/02` | Pengelolaan anggaran dan notifikasi |
| Faishal Akbar Widyatna | `Finance/faishal/02` | Pengelolaan target tabungan dan integrasi |

Commit, push, pull request, status merge dan hasil pengujian masing-masing fitur perlu dicocokkan dengan repository sebagai bukti penilaian. Nama branch di atas merupakan rencana yang disepakati, bukan verifikasi branch aktual.

## Final — Penyempurnaan (belum selesai)

### Kevin — Autentikasi dan profil
- [ ] Uji registrasi, login, logout dan perubahan profil.
- [ ] Uji validasi input serta proteksi halaman yang memerlukan login.
- [ ] Perbaiki bug autentikasi dan profil jika ditemukan.

### Rizal — Kategori dan transaksi
- [ ] Uji tambah, lihat, ubah, dan hapus kategori serta transaksi.
- [ ] Uji nominal tidak valid dan kategori yang masih digunakan.
- [ ] Uji kepemilikan data dan konsistensi saldo setelah perubahan transaksi.
- [ ] Sempurnakan filter atau pencarian transaksi jika diperlukan sesuai kebutuhan proyek.

### Zacky — Dashboard, laporan dan tampilan
- [ ] Cocokkan saldo dan ringkasan dashboard dengan data transaksi.
- [ ] Uji laporan berdasarkan periode dan grafik jika tersedia.
- [ ] Rapikan tampilan, navigasi, serta responsivitas halaman.

### Farielyabi — Anggaran dan notifikasi
- [ ] Uji CRUD anggaran dan perhitungan pemakaian anggaran.
- [ ] Uji kondisi di bawah, tepat pada, dan melewati batas anggaran.
- [ ] Periksa konsistensi notifikasi setelah transaksi ditambah, diubah atau dihapus.

### Faishal — Target tabungan dan integrasi
- [ ] Uji CRUD target tabungan dan perhitungan progres.
- [ ] Periksa integrasi routing, database dan navigasi seluruh fitur.
- [ ] Gabungkan perubahan final anggota dan perbarui dokumentasi.

### Seluruh anggota
- [ ] Ambil perubahan terbaru dari `main` dan uji aplikasi hasil integrasi.
- [ ] Jalankan pengujian yang relevan, catat hasil dan perbaiki bug.
- [ ] Commit, push, pull request dan review perubahan final masing-masing anggota.
- [ ] Siapkan bukti commit, screenshot fitur, dan bahan presentasi/demo.

## Alur Git
Ambil perubahan terbaru dari `main`, gunakan branch masing-masing sesuai tahap, kerjakan tugas, uji, commit, push, lalu buat pull request ke `main`. Jika diperlukan branch baru untuk final, gunakan pola `Finance/<nama>/03` (usulan penamaan). Faishal mengintegrasikan perubahan terakhir setelah tugas anggota lain siap. Jangan mengubah riwayat commit Mentoring 1 dan 2.
