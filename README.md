# LearnHub

**Little explorers, endless possibilities.**

|Anggota Kelompok|NRP|
|---|---|
|Nasyita Larasati Eryanada|5025241201|
|Rahma Sakinah|5025241222|

LearnHub adalah platform pembelajaran interaktif dan eksplorasi minat untuk anak usia 9–12 tahun. Dikembangkan sebagai Final Project Pemrograman Berbasis Kerangka Kerja (PBKK), menggunakan CodeIgniter 4 dan MySQL. Explorer mencoba dunia belajar melalui materi singkat, ilustrasi, flashcard, matching game, Quick Check, kuis, dan tugas. Discovery Map membantu menemukan materi berikutnya berdasarkan pilihan minat, bukan berdasarkan nilai akademik atau penilaian bakat.

Repository: [imstunning/LearnHub](https://github.com/imstunning/LearnHub). Baseline aplikasi yang didokumentasikan: `f13bcc0` (merge PR #2, Step 07–09). Aplikasi berjalan lokal; deployment belum dilakukan.

## Fitur

| Explorer | Admin / Educator |
|---|---|
| Login, onboarding, profil dan ganti password | Login, dashboard, pengelolaan akun Explorer |
| Beranda personal, Explore Worlds, lanjut belajar | CRUD kategori, world, modul, materi dan konten aktivitas |
| Tujuh tahap setiap materi, flashcard, matching, Quick Check | Bank soal, kuis, tugas, publikasi dan arsip konten |
| Kuis formal, tugas, histori penilaian dan revisi | Pengelolaan aset/lampiran, penilaian berdasarkan rubrik |
| Halaman Progres dan Personal Discovery Map | Laporan enrollment, completion, kuis dan tugas per world |

Tiga learning world: **Coding Adventure**, **English Adventure**, dan **Little Scientist**. Katalog awal berisi 6 modul, 12 materi (84 tahap), 29 flashcard, 7 matching challenge, 39 soal (24 latihan, 15 soal formal), 3 kuis, 3 tugas, dan 73 aset. Maskot orisinal Piko mendampingi pembelajaran. Design system memakai warna pastel, Fredoka/Nunito, komponen rounded dan micro-animation dasar.

## Tech stack

- PHP >= 8.2 sesuai `composer.json`; PHP 8.5.12 pada lingkungan QA aktual.
- CodeIgniter 4.7.7 sesuai versi framework yang dilaporkan saat testing.
- MySQL; pengembangan lokal menggunakan MySQL 9.6.0, baseline yang direkomendasikan MySQL 8.4 LTS. Bukan MariaDB/SQLite sebagai database aplikasi.
- HTML5, CSS3, Bootstrap 5.3.8, vanilla JavaScript, local SVG illustrations.
- Composer, Git, PHPUnit 10.5.67. MVC monolith; frontend dirender melalui PHP views.

## Quick start (instalasi baru)

Prasyarat: PHP CLI dengan `intl`, `mbstring`, `mysqli`, `fileinfo` serta extension yang diminta Composer, Composer, MySQL berjalan, Git, curl. Untuk pengujian PHPUnit, pastikan extension XML/DOM juga tersedia. Jangan menjalankan server MySQL kedua pada port yang sama.

```bash
git clone https://github.com/imstunning/LearnHub.git
cd LearnHub
composer install
composer check-platform-reqs
bash tools/fetch-design-deps.sh
cp .env.example .env
```

Jika `.env` sudah ada, jangan timpa. Buat database lokal baru `learnhub_db` dan akun MySQL lokal yang hanya berhak pada database tersebut (lihat [Setup Guide](docs/SETUP_GUIDE_FINAL.md)). Sesuaikan nilai di `.env`: `CI_ENVIRONMENT = development`, `app.baseURL = 'http://127.0.0.1:8080/'`, koneksi `database.default.*`. Jangan commit `.env`, password, upload privat, atau dump data pengguna.

Untuk database **kosong** yang dibuat melalui setup normal:

```bash
php spark migrate
php spark db:seed LearnHubSeeder
php spark learnhub:smoke
```

Buat Admin lokal awal menggunakan command `learnhub:account` dan password baru yang dimasukkan secara privat melalui environment (langkah lengkap di Setup Guide). Admin membuat akun Explorer. Tidak ada registrasi publik; password sementara wajib diubah saat login pertama.

```bash
php spark serve --host 127.0.0.1 --port 8080
```

Buka [http://127.0.0.1:8080/](http://127.0.0.1:8080/). Gunakan akun sintetis, bukan data anak sungguhan. Untuk project yang sudah terpasang, tidak perlu mengulang `composer install`, migration, seed, atau pembuatan akun.

## Database

22 tabel domain, 23 migration (satu migration tambahan menghubungkan revision aktif dengan submission), 351 record katalog awal. Tabel internal migration CI4 terpisah dari 22 tabel domain. Struktur dan seed didefinisikan di `app/Database/Migrations/` dan `app/Database/Seeds/`; sumber konten ada di `content/`.

File [`database/learnhub.sql`](database/learnhub.sql) adalah SQL skema + seed kanonik untuk pengumpulan, tanpa akun/password hash maupun histori pribadi. Dibangun dari migration dan `ContentCatalog::plan()`, bukan dump database pengguna. Import hanya ke database baru kosong; jangan mencampurkan import SQL dan `spark migrate` pada database yang sama. Lihat [`database/README.md`](database/README.md) untuk verifikasi impor.

## Struktur project

```text
app/
  Config/         # routes, filters, database, session
  Controllers/    # request handling, authorization flow
  Services/       # business rules, transaksi, progress, quiz, assignment
  Models/         # account/data access
  Views/          # landing, Explorer, Admin, shared components
  Database/       # migrations & seeder
  Libraries/      # ContentCatalog
content/          # katalog JSON kanonik
public/assets/    # CSS, JS, ilustrasi, aset lokal
writable/         # session, logs, private upload (tidak dipublikasikan)
tests/learnhub/   # PHPUnit
docs/            # dokumentasi pengembangan dan final
database/        # SQL kanonik, schema dan verifikasi (paket final)
```

## Pengujian

Regresi pada 16 Desember 2026, setelah revisi frontend v4: **9/9 suite lulus, 129 tests dan 1.592 assertions** termasuk guard serta setup; menggunakan MySQL QA terpisah `learnhub_test`. 106 skenario rendering HTTP/HTML termasuk 84 tahap lesson. Review visual oleh pengguna dilakukan dan revisi v4 diterima. Fixture Chromium sebelumnya menguji 20 halaman pada desktop/mobile, interaksi password, Quick Check dan matching. Ini bukan klaim seluruh skenario E2E browser lulus.

```bash
php spark routes
php spark learnhub:smoke
vendor/bin/phpunit --no-coverage tests/learnhub/FrontendRoutesTest.php
```

Command FrontendRoutesTest merupakan pengujian tambahan yang perlu dijalankan; hasilnya belum tercakup pada angka 129. Jalankan suite database hanya dengan database QA terisolasi; jangan menjalankan destructive tests pada `learnhub_db`. QA Runner v1.2 terpisah digunakan dalam pengujian aktual. Detail dan keterbatasan: [Testing Report](docs/TESTING_REPORT.md).

## Dokumentasi

- [Dokumentasi sistem](docs/DOKUMENTASI_SISTEM.md) — deskripsi, kebutuhan, rancangan, implementasi dan bukti QA.
- [Setup Guide](docs/SETUP_GUIDE_FINAL.md) dan [User Guide](docs/USER_GUIDE.md).
- [ERD lengkap (Mermaid)](docs/diagrams/ERD_full.mmd), [ERD ringkas visual](docs/diagrams/ERD_overview.svg).
- [Use Case](docs/diagrams/Use_Case.svg), [Activity Learning](docs/diagrams/Activity_Learning.svg), diagram proses lain di `docs/diagrams/`.
- [Screenshot aplikasi](docs/screenshots/README.md) — ambil dari runtime final, bukan mockup.
- [Demo Guide](docs/DEMO_GUIDE.md).

## Status dan batasan

MVP telah diimplementasikan dan digabung ke main. Beberapa editor Admin kompleks masih menggunakan JSON; fitur P1 (ordering game, coding mini-game, achievement, confetti) tidak termasuk MVP. Pengujian upload/download nyata, concurrency, seluruh kasus publikasi, dan browser E2E menyeluruh masih terbatas. Deployment ditunda; aplikasi belum dinyatakan siap untuk data anak nyata atau akses produksi publik.

Final Project PBKK · LearnHub · Institut Teknologi Sepuluh Nopember.
