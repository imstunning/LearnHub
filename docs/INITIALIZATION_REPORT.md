# Initialization report — LearnHub Step 05

**Status:** source overlay dibuat; runtime CI4/MySQL dan perangkat pengguna belum terverifikasi. Tidak mengklaim Definition of Done lokal.

## Sumber dan environment
- Dibaca: PRD.md v1.1, LEARNING_CONTENT.md, 10 JSON content package, System Design (database/data dictionary/content mapping/routes/permissions dan diagram), UI/UX v1.3 (aset, token, prototype, catatan revisi). Arsip sumber content, system dan UI/UX dapat dibaca; tidak diubah. Salinan dokumen tersedia di `overlay/docs/source/`. Hasil terminal MacBook tidak ditemukan di lampiran saat ini. Tidak ada dasar untuk menyatakan Homebrew, PHP, Composer, MySQL, Git, extensions, service, port sudah siap di MacBook; jalankan environment checker.
- Environment penyusun: Linux, PHP CLI 8.4.24, Git, Node untuk syntax checking, tanpa Composer, MySQL/MariaDB dan tanpa PHP intl/mbstring/mysqli; akses DNS keluar tidak berhasil. Tidak dapat mengambil framework atau menjalankan integration. Oleh karena itu ZIP adalah overlay, bukan appstarter/vendor lengkap. Tidak ada composer.lock palsu; setup menghasilkan lockfile nyata.
- Target PHP 8.4, CodeIgniter 4.7.* (minimum PHP 8.2), Composer 2.x, MySQL 8.4 LTS, Bootstrap 5.3.8, vanilla JS, macOS zsh. Referensi: https://codeigniter.com/user_guide/intro/requirements.html ; https://codeigniter.com/user_guide/installation/installing_composer.html ; https://dev.mysql.com/doc/refman/8.4/en/create-table-generated-columns.html ; https://getbootstrap.com/docs/5.3/getting-started/download/ . Jangan upgrade tool kompatibel secara otomatis.

## Authentication decision
Shield merupakan library resmi dan lebih disukai untuk aplikasi produksi yang memerlukan auth teruji. Namun integrasi username-only admin provision, role dan lifecycle PRD membutuhkan adaptasi identity/group tables dan flow yang belum diuji. Mengikuti System Design: satu pendekatan CI4 Session + PHP password_hash/verify/needs_rehash, bukan Shield paralel. 22 tabel tetap termasuk roles/users. Ini keputusan implementasi sementara untuk MVP mahasiswa; account creation CLI lokal tersedia, tetapi login/reset/first-login gate/authorization belum dibuat. Pada Step 06 wajib implement filter role/ownership, session regeneration, per-request active/must_change_password/session_version checks, reset/deactivation increment version, session destroy/logout, CSRF, throttle dan validation. Review keamanan diperlukan sebelum akun nyata. Tidak ada hash atau password default yang dikomit. Rujukan Shield https://shield.codeigniter.com/latest/getting_started/authenticators/ ; CI session https://codeigniter.com/user_guide/libraries/sessions.html ; PHP https://www.php.net/manual/en/book.password.php .

## Database
22 tabel domain, 250 kolom, 41 FK. Tambahan 5 kolom dan 2 FK relatif desain 22/245/39; tidak menambah tabel. 23 migration: 22 CREATE TABLE dan 1 ALTER TABLE untuk circular reference submission → revisions. MySQL InnoDB/utf8mb4/UTC, PK BIGINT UNSIGNED, composite unique, indexes, check constraints dan generated guards. Active quiz unique `(user_id,quiz_id,active_guard)` dengan NULL saat submitted; transaksi dan retry unique conflict diperlukan di service. Unique enrollment/completion; interest guard COALESCE; submission versions immutable secara service. Referensi konten default RESTRICT, last pointer dan actor nullable SET NULL. Reopen, snapshot grading, purge account dan akses file masih kontrak service, bukan sudah bekerja. MySQL DDL implicit commit; migration per tabel mengurangi partial DDL; rollback hanya isolated testing. Updated schema/ERD di `docs/schema/`. File DDL belum dieksekusi pada server nyata.

## Content dan visual v1.3
Source content JSON dan prototype dibandingkan berdasarkan ID lesson/quiz, order dan teks opsi, bukan posisi jawaban setelah shuffle. Sembilan soal disinkronkan, dua stem diubah mengikuti prototype, kunci/opsi tetap. 5 flashcard Animals sekarang punya asset individu. 73 SVG disalin (42 ID awal + 31 ID tambahan; 13 SVG quiz v1.3 dan 5 animal v1.2 termasuk total tersebut). Semua 10 JSON tetap internal. 3 world/6 module/12 lesson/84 stages/29 flashcard/7 challenge/39 soal (24 practice, 15 formal)/156 options/3 quiz/15 pivot/3 assignment/3 starter. Seeder membangun 351 master rows pada 13 tabel, termasuk 2 roles, 3 categories dan 73 assets; tidak ada runtime rows atau akun default. Starter tersimpan di world JSON; stages pada materials JSON; payload matching internal. Mapping tersedia di `docs/sync/`; updated fields di `docs/schema/`. Admin must maintain immutable asset IDs used by snapshots or versioned copies if asset content changes. Alternatif aksesibel soal visual berupa accessible option label/alt text (kosakata tetap diuji, bukan kemampuan visual). Review visual terhadap alt final masih perlu dilakukan; aset bawaan publik hanya ilustrasi, bukan JSON atau snapshot. Jangan menampilkan correct flag, formal explanation atau raw payload sebelum submit.

## Struktur file aktual
`setup.sh` membuat AppStarter resmi di folder baru dan menolak collision. Overlay menambah 23 migration, satu seeder, katalog internal dan validator CLI, dua Spark commands (account & smoke), development-only controller, 3 layouts/4 partials/1 preview view, CSS tokens + custom CSS, JS demo, aset SVG, JSON, `.env.example`, tools setup/fetch/check, 3 file PHPUnit, dan dokumen sumber/delta. Tidak ada class model kosong atau production views yang pura-pura bekerja. Bootstrap/font lokal diambil oleh pengguna melalui script, bukan bundled binary. `public/` hanya aset dan JS demo; tidak ada prototype answer keys atau original JSON. CI4 official root files, writable, vendor dan composer.lock baru tersedia setelah setup sukses.

## Validasi yang benar-benar dilakukan
| Check | Hasil |
|---|---|
| Arsip sumber dan data aktual | ZIP dapat dibaca dan JSON diparse |
| PHP lint | 40/40 file PHP lulus syntax |
| JS dan shell syntax | `node --check`, `bash -n` lulus untuk JS demo dan scripts |
| PHP CLI standalone | `tools/validate-content.php` PASS; membangun rencana seed dari JSON |
| Seed plan vs schema | 351 row; 3302 field entries dicek (kolom, tipe tertentu, FK order/target, unique rencana) |
| SVG | 73 file parse XML, no active script/foreignObject/event handler/external href; asset hash/size cocok |
| Referential | 41 FK target ada; 23 migration source; cyclic FK deferred |
| Framework/MySQL | BELUM dijalankan; PHP lint bukan bukti SQL valid/runtime |
| PHPUnit/feature/DB integration | Disiapkan, BELUM dijalankan |
| Browser preview & font/Bootstrap | BELUM dijalankan; dependency fetch disiapkan |

## Keterbatasan dan pending
- Tidak ada hasil environment lokal; setup guide menjelaskan langkah bersyarat.
- `setup.sh`, migration, seed, smoke dan PHPUnit belum dijalankan dengan Composer/CI/MySQL; perlu verifikasi. DDL grammar, generated index, MySQL permission dan platform dependencies masih perlu diuji. Seeder aman terhadap re-run pada katalog lengkap, menolak katalog parsial; bukan alat sync admin edit. Validasi source mengasumsikan kurikulum MVP yang sudah disepakati, bukan arbitrary new content.
- Font binaries tidak tersedia di ZIP; local fetch memakai sumber OFL dan fallback, Bootstrap dependency perlu diunduh. Tidak ada runtime external font tracking.
- Layout nav hanya preview, bukan production route; actual route/permission implementasi menunggu Step 06. Tidak ada session role, upload, grading, progress, recommendation, P1 mini-games, maupun frontend lesson production. Tidak ada klaim verifikasi poster dosen.
- File testing tidak melakukan destructive reset. Preview route tidak didaftarkan pada production/testing dan controller juga memiliki environment guard. Jangan deploy development server.
- Penerapan full security, review konten/alt oleh pengajar, usability test, concurrency dan browser matrix tetap diperlukan sebelum penggunaan anak nyata.

## Definition of Done
File foundation tersedia dan static check selesai; kompatibilitas environment, instalasi resmi, migration/seed MySQL, browser preview, test suite dan Git commit masih menunggu pengguna. Step 06 hanya dimulai setelah bukti lokal diperiksa.
