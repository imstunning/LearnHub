# LearnHub — Local setup (macOS/zsh)

**Step 05, initialization overlay v1.0.** Jalankan hanya pada perangkat lokal. Belum ada login, dashboard produksi, quiz engine atau grading. Jangan menggunakan data anak nyata. Semua command di bawah untuk terminal VS Code/zsh. Jangan menyalin `.env` atau password ke chat, commit atau screenshot. Tidak perlu Docker, Node, atau menginstal ulang tools yang kompatibel.

## 1 — Cek environment terlebih dahulu

Extract ZIP, buka folder `LearnHub_Initialization_Package` di VS Code, lalu Terminal → New Terminal. Pastikan:

```zsh
pwd
ls
bash overlay/tools/learnhub-check-env.sh
```

Output yang dicari: `uname -m` (arm64 atau x86_64), `sw_vers`, Homebrew, PHP, Composer, MySQL dan Git beserta versi, extensions PHP, daftar service dan port. Jika `NOT FOUND`, jangan langsung memasang semuanya. Kirim output versi tanpa informasi sensitif jika ragu. PHP 8.2–8.5 dapat digunakan dengan CI 4.7.x jika Composer check lulus; rekomendasi PHP 8.4, Composer 2.x, MySQL 8.4 LTS (MySQL 8.0 yang mendukung enforced CHECK/JSON juga dapat diuji, baseline tetap 8.4). Pastikan `intl`, `mbstring`, `mysqli`/mysqlnd, `json`, `fileinfo`, `openssl` ada; PHPUnit juga memerlukan dom/xml/xmlwriter dan extensions sesuai Composer. `curl` berguna untuk aset. PHP CLI yang dipakai Composer harus sama dengan `php spark`.

## 2 — Instal hanya yang kurang

Jika Homebrew belum ada, gunakan instruksi resmi https://brew.sh/ sesuai arsitektur; jangan mengubah PATH global sebelum memahami petunjuk installer. Jika PHP tidak ada/tidak kompatibel, pilih `brew install php@8.4`; jika Composer tidak ada, `brew install composer`; jika MySQL 8.4 belum ada dan tidak ada server MySQL yang kompatibel, `brew install mysql@8.4`. Git dapat tersedia melalui Xcode Command Line Tools; bila tidak ada, `xcode-select --install` atau `brew install git`.

Jangan menjalankan semua baris sekaligus jika tools sudah tersedia. Untuk PHP/MySQL versioned formula, sesuaikan PATH untuk sesi ini bila command tidak ditemukan:

```zsh
export PATH="$(brew --prefix php@8.4)/bin:$PATH"  # hanya jika formula ini ada
export PATH="$(brew --prefix mysql@8.4)/bin:$PATH" # hanya jika formula ini ada
php -v
php -m
composer --version
mysql --version
```

Expected: versi dan extensions muncul. Jika konflik versi PHP, jalankan `which -a php composer`; jangan pakai `--ignore-platform-reqs`. Ikuti dokumentasi resmi CI https://codeigniter.com/user_guide/intro/requirements.html dan Composer https://getcomposer.org/doc/00-intro.md. Baseline CodeIgniter appstarter 4.7.* dipilih agar patch kompatibel dapat diselesaikan oleh Composer.

## 3–5 — Buat project baru, install framework dan Composer dependencies

Dari folder hasil extract (terdapat `setup.sh`):

```zsh
bash setup.sh "$PWD/../LearnHub"
cd ../LearnHub
composer check-platform-reqs
php spark --version
```

`setup.sh` menolak target yang sudah ada, memanggil `composer create-project codeigniter4/appstarter <target> '4.7.*' --no-interaction`, kemudian menyalin overlay setelah memeriksa collision. Appstarter dan vendor resmi diambil oleh Composer, bukan dibuat sendiri. `composer.lock` dihasilkan oleh Composer di perangkatmu dan harus dikomit. Jika folder `LearnHub` sudah ada, gunakan nama baru misalnya `LearnHub_App` dan sesuaikan `cd`. Jangan hapus project lama. Bila proses Composer gagal di tengah, periksa pesan dan folder baru yang mungkin terbentuk; gunakan nama target baru setelah memperbaiki penyebabnya. Jangan menyalin overlay secara paksa.

Expected: `spark`, `vendor/`, `app/`, `public/`, `content/`, `docs/`, `.env.example` tersedia; validasi konten menampilkan PASS. Simpan folder paket perencanaan lama sebagai referensi. Dokumen sumber yang tersedia sudah disalin ke `docs/source/`, tanpa mengubah file aslinya.

## 6 — Design dependencies dan environment

Di root project baru:

```zsh
bash tools/fetch-design-deps.sh
open -e .env
```

Script mengunduh Bootstrap 5.3.8 beserta lisensinya dan Fredoka/Nunito dari repository Google Fonts (OFL), langsung ke aset lokal. Tidak ada request font/CDN saat halaman dibuka; bila download gagal, fallback sistem dipakai untuk font. Bootstrap lokal perlu berhasil diunduh agar layout grid benar. Jangan menjalankan script jika offline; ulangi ketika koneksi tersedia. File yang sudah ada dipertahankan, bukan ditimpa. Sumber: https://getbootstrap.com/docs/5.3/getting-started/download/ ; https://github.com/google/fonts/tree/main/ofl/fredoka ; https://github.com/google/fonts/tree/main/ofl/nunito. Setelah download, periksa lisensi dan commit salinan yang diizinkan untuk reproduksibilitas; font binary tidak disertakan dalam ZIP ini.

`.env` dibuat dari `.env.example`. Pastikan `CI_ENVIRONMENT = development`, `app.baseURL = 'http://127.0.0.1:8080/'`, `app.appTimezone = 'UTC'`, `app.indexPage = ''`. Isi konfigurasi DB pada tahap berikut. CI memakai public document root `public/`; internal JSON, dokumen, `.env`, private upload dan vendor berada di luar document root. Gunakan UTC untuk penyimpanan, tampil Asia/Jakarta nanti. Migrasi/seeder/CLI menyetel session MySQL UTC; service production berikutnya wajib menerapkan UTC pada setiap connection atau memasukkan timestamp UTC eksplisit. Jangan mengatur timezone server MySQL global.

## 7 — MySQL lokal

Cek service yang tersedia sebelum memulai satu service. Contoh hanya bila formula `mysql@8.4` memang terinstal dan portnya tidak dipakai:

```zsh
brew services list
brew services start mysql@8.4
mysqladmin ping
lsof -nP -iTCP:3306 -sTCP:LISTEN
```

Expected: `mysqld is alive` atau koneksi server berhasil. Jika sudah ada service yang kompatibel, gunakan service tersebut; jangan menghentikan service lain. Bila port berbeda, masukkan port sebenarnya pada `.env` dan perintah mysql. Jika autentikasi admin MySQL berbeda, gunakan konfigurasi lokal yang kamu miliki (contoh `mysql -u root -p`, atau `mysql -u root` jika server lokal memang menggunakan root tanpa password). Root hanya untuk provisioning, bukan runtime.

Di prompt `mysql>` (bukan zsh), cek nama database dan akun yang sudah ada:

```sql
SHOW DATABASES LIKE 'learnhub_db';
SELECT User, Host FROM mysql.user WHERE User = 'learnhub_local';
```

Jika ada hasil, berhenti dan konfirmasi database/akun itu memang khusus LearnHub; jangan menimpa password atau data. Jika belum ada, jalankan SQL berikut satu per satu. Ganti `PASSWORD_LOKAL_PILIHANMU` dengan password kuat yang kamu buat sendiri (hindari karakter kutip tunggal/backslash pada contoh ini; gunakan password manager); jangan commit atau membagikannya.

```sql
CREATE DATABASE learnhub_db CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
CREATE USER 'learnhub_local'@'127.0.0.1' IDENTIFIED BY 'PASSWORD_LOKAL_PILIHANMU';
GRANT ALL PRIVILEGES ON learnhub_db.* TO 'learnhub_local'@'127.0.0.1';
EXIT;
```

Grant dibatasi satu database development (DDL dibutuhkan saat migration), bukan global. Untuk production, pisahkan akun runtime least-privilege dan akun migration. Jangan memakai akun root pada `.env`. Catatan: SQL yang diketik melalui client dapat tersimpan di history lokal; untuk provisioning sensitif gunakan pengelolaan password MySQL yang sesuai dan lindungi history. Tidak ada password nyata di ZIP.

Tes koneksi dari zsh:

```zsh
mysql --host=127.0.0.1 --port=3306 --user=learnhub_local --password learnhub_db -e 'SELECT DATABASE(), VERSION();'
```

Expected: `learnhub_db` dan versi MySQL. Di `.env`, isi `database.default.password` sesuai password yang dipilih, hostname `127.0.0.1`, username `learnhub_local`, driver `MySQLi`, port 3306 (atau port aktual), nama `learnhub_db`. Jika password mengandung karakter khusus, gunakan aturan quoting DotEnv yang sesuai. Jangan kirim file `.env`.

## 8–9 — Migration dan seed

Dari project root:

```zsh
php tools/validate-content.php
php spark migrate
php spark migrate:status
php spark db:seed LearnHubSeeder
php spark learnhub:smoke
```

Expected (belum dijalankan di MacBook): 23 migration berhasil, 22 tabel domain (ditambah tabel tracking migrations CI), seed pertama 351 master rows, smoke PASS. Seeder tidak membuat akun default. Ia menggunakan transaksi, lock seed, validasi sebelum insert, draft → target status, dan tidak menimpa content existing. Rerun seed pada katalog lengkap akan memberi pesan `Seed already present; no content changed.` Jika katalog parsial, berhenti tanpa perubahan. Jangan jalankan initial seed bersamaan dengan admin CRUD. Update kurikulum berikutnya perlu prosedur content update tersendiri.

Jika terjadi error DDL, MySQL dapat melakukan implicit commit. Periksa `php spark migrate:status`, SQL error, dan kondisi tabel secara read-only. Jangan menjalankan `migrate:refresh`, `migrate:rollback`, `DROP DATABASE` pada development sebagai solusi default. Migration sengaja menolak rollback selain isolated testing DB. Gunakan database testing terisolasi jika perlu eksperimen. Jika `Access denied`, cek username/host/password/grant/port. Jika `Unknown collation`, cek bahwa server benar-benar MySQL, bukan MariaDB/versi lama. Jika `Class not found`, cek Composer autoload dan path. Jika extension `mysqli` tidak ada, gunakan PHP yang benar dan `composer check-platform-reqs`.

Opsional — buat admin lokal dan satu Explorer sintetis setelah seed. Belum ada halaman login aktif, ini hanya menyediakan record untuk tahap backend. Password tidak dikirim sebagai CLI argument dan tidak tersimpan dalam repository. Zsh:

```zsh
read -rs 'LEARNHUB_ACCOUNT_PASSWORD?Password admin lokal (12–72 byte): '; echo
export LEARNHUB_ACCOUNT_PASSWORD
php spark learnhub:account admin admin_demo AdminDemo
unset LEARNHUB_ACCOUNT_PASSWORD
read -rs 'LEARNHUB_ACCOUNT_PASSWORD?Password Explorer sintetis (12–72 byte): '; echo
export LEARNHUB_ACCOUNT_PASSWORD
php spark learnhub:account explorer explorer_demo Bintang
unset LEARNHUB_ACCOUNT_PASSWORD
```

Expected: account created, `must_change_password=1`, hash PHP standar. Nama yang sudah ada ditolak tanpa reset. Jangan memakai nama anak nyata. Jika perintah gagal, tetap jalankan `unset LEARNHUB_ACCOUNT_PASSWORD`.

## 10–11 — Development server dan browser

```zsh
php spark serve --host 127.0.0.1 --port 8080
```

Buka terminal baru atau Safari, jalankan:

```zsh
open -a Safari http://127.0.0.1:8080/dev/learnhub
```

Expected: LearnHub dengan Piko, tiga world dari database setelah seed, komponen desain, pilihan gambar, tiga layout dapat diperiksa melalui tautan Public/Explorer/Admin. Ini bukan login, progress, atau quiz production; preview hanya ada pada development. Tidak perlu klik `preview/index.html` lama karena ini menggunakan CI4 asli. Jika port 8080 digunakan, pilih port kosong (mis. 8081) dan ubah `app.baseURL` sesuai port. Server hanya listen loopback; jangan expose ke internet. Untuk berhenti, Ctrl+C di terminal server. Jika CSS/JS/font gagal, periksa Network tab dan jalankan fetch dependency bila perlu. Periksa responsive viewport 390, 768, 1280 px; interaksi button hanya demo lokal.

## 12 — Testing foundation

Dari root project:

```zsh
php tools/validate-content.php
php spark learnhub:smoke
vendor/bin/phpunit tests/learnhub
```

Expected: validasi katalog, unit test, feature test route home, route preview tidak tersedia pada testing, database test di-skip jika belum diaktifkan. Test ini tidak menggunakan trait yang auto-reset DB. Untuk integration test, buat database dan akun berbeda (pastikan nama belum ada seperti pada tahap 7):

```sql
CREATE DATABASE learnhub_test CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
CREATE USER 'learnhub_test_local'@'127.0.0.1' IDENTIFIED BY 'PASSWORD_TEST_PILIHANMU';
GRANT ALL PRIVILEGES ON learnhub_test.* TO 'learnhub_test_local'@'127.0.0.1';
```

Isi `database.tests.password` di `.env`, pastikan nama, user, port, DBDriver=MySQLi, DBPrefix kosong. CI AppStarter menggunakan group `tests` saat testing. Perintah berikut harus menarget `learnhub_test` saja; jika guard gagal, jangan dipaksa.

```zsh
CI_ENVIRONMENT=testing php spark migrate -g tests
CI_ENVIRONMENT=testing php spark db:seed LearnHubSeeder
CI_ENVIRONMENT=testing php spark learnhub:smoke
CI_ENVIRONMENT=testing LEARNHUB_TEST_DB=1 vendor/bin/phpunit tests/learnhub
```

Expected: smoke PASS; integration memeriksa 22 tabel, 250 kolom, 41 FK dan dua generated guard, data counts. Rollback belum diuji; tidak ada rollback default. Pengujian concurrency, CRUD, permission dan seluruh business logic dilakukan pada tahap berikutnya. PHPUnit/CI runtime belum tersedia di lingkungan penyusun paket.

## 13 — Git

```zsh
git status --short
# Jika belum menjadi repository:
git init
# Periksa file .env tidak ikut:
git check-ignore .env vendor/ writable/private/
git add .
git diff --cached --stat
git diff --cached --name-only
# Hanya lanjut jika tidak ada secret, dump data pengguna, atau upload pribadi:
git commit -m "chore: initialize LearnHub CodeIgniter project foundation"
```

`composer.lock` harus ikut. Jangan push sampai remote benar sudah dibuat dan diverifikasi. Untuk pengumpulan dosen nanti, export SQL yang sudah disanitasi tanpa secret atau data anak; `.sql` di-ignore secara default untuk mencegah dump sensitif. Tambahkan file export yang telah direview secara eksplisit (bukan dump development mentah). 

## Bukti yang perlu direview sebelum Step 06

- Output environment check (hapus informasi sensitif jika ada).
- `php spark migrate:status`, `php spark db:seed LearnHubSeeder`, `php spark learnhub:smoke`.
- Screenshot `/dev/learnhub` dan hasil PHPUnit jika tersedia.
- Tidak perlu kirim `.env`, password atau data akun.

Jangan mulai backend production sebelum fondasi berjalan. Scope P1 (robot, ordering, achievement, confetti, advanced animation) tetap backlog.
