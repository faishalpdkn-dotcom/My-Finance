# CLAUDE — Aturan Pengembangan My-Finance

## 1. Konteks proyek dan aturan umum
- Mentoring 1 dan 2 telah dinyatakan selesai oleh kelompok. Fokus berikutnya adalah tahap Final pada `todo.md`.
- Gunakan Laravel dan pola MVC yang sudah ada.
- Gunakan MySQL melalui XAMPP untuk database lokal.
- Kerjakan hanya tugas yang sedang diberikan pada `todo.md`.
- Jangan mengubah fitur anggota lain tanpa koordinasi.
- Pertahankan fitur yang sudah diimplementasikan; jangan membangun ulang aplikasi dari awal.
- Jangan mengubah riwayat commit Mentoring 1 maupun Mentoring 2.

## 2. Clean Code dan SOLID
- Gunakan nama variabel, class dan method yang jelas.
- Hindari kode berulang dan kode yang tidak digunakan.
- Buat method sederhana dengan satu tanggung jawab (SRP).
- Tambahkan atau perbaiki fitur tanpa merusak fungsi yang sudah berjalan (OCP).
- Jika menggunakan inheritance, pastikan class turunan tetap memenuhi kontrak induknya (LSP).
- Gunakan interface kecil dan dependency injection jika memang diperlukan (ISP dan DIP).
- Hindari membuat struktur tambahan yang tidak diperlukan.

## 3. Database dan keamanan
- Gunakan migration dan Eloquent sesuai struktur proyek.
- Validasi input dan periksa kepemilikan data pengguna.
- Gunakan proteksi CSRF pada form dan mekanisme autentikasi Laravel.
- Jangan commit file `.env`, password, atau API key. Gunakan `.env.example` sebagai contoh konfigurasi.
- Jangan menghapus data atau menjalankan migration yang mereset database tanpa persetujuan.

## 4. Git dan pengujian
- Gunakan branch masing-masing anggota dan perubahan terbaru dari `main`.
- Commit sesuai tugas dengan pesan jelas, misalnya `fix: correct budget calculation` atau `test: verify transaction validation`.
- Uji fitur sebelum push dan lakukan pull request ke `main`.
- Jalankan `php artisan test` jika memungkinkan; laporkan jika ada pengujian gagal atau tidak dapat dijalankan.
- Gunakan database pengujian terpisah apabila pengujian melakukan perubahan atau reset data.
- Periksa kembali fungsi lama setelah memperbaiki bug atau melakukan merge.
- Jangan mengklaim commit, merge, atau hasil pengujian berhasil tanpa bukti.

## 5. Aturan penggunaan AI
- Baca `PRD.md`, `todo.md` dan `CLAUDE.md` sebelum bekerja.
- Periksa source code yang tersedia sebelum menentukan file yang perlu diubah.
- Jelaskan rencana perubahan terlebih dahulu jika diminta MODE PLAN.
- Pada MODE PLAN, jangan membuat atau mengubah kode sebelum mendapat persetujuan.
- Setelah pengerjaan, jelaskan file yang diubah, hasil pengujian, dan kendala.
- Centang tugas Final pada `todo.md` hanya setelah pekerjaan selesai dan hasilnya diperiksa.
