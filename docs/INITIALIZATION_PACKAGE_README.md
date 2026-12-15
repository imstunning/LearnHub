# LearnHub — Initialization Package v1.0

**Step 05 · Overlay untuk CodeIgniter 4 resmi, bukan ZIP aplikasi lengkap.**

Paket ini memuat source code fondasi LearnHub yang akan digabungkan ke AppStarter 4.7.* melalui Composer. Tidak ada vendor, composer.lock palsu, atau dependency framework hasil karangan. Belum ada fitur production lengkap. Semua file sumber perencanaan tetap tidak diubah.

## Mulai di sini
1. Extract ZIP; buka folder ini di VS Code.
2. Baca `SETUP_GUIDE.md` dan jalankan `bash overlay/tools/learnhub-check-env.sh`.
3. Bila tools siap, jalankan `bash setup.sh "$PWD/../LearnHub"`. Jika nama target sudah ada, pilih folder baru. Ikuti setup MySQL dan `.env` di guide.
4. Setelah migration, seed, dan dependency visual, `php spark serve --host 127.0.0.1 --port 8080` dari root CI4; buka `http://127.0.0.1:8080/dev/learnhub`.

## Isi
- `setup.sh`: resmi Composer AppStarter + overlay, tanpa overwrite folder existing.
- `SETUP_GUIDE.md`: command lokal lengkap, test DB, Git dan troubleshooting.
- `INITIALIZATION_REPORT.md`, `CHANGELOG.md`: keputusan, hasil audit, limitasi.
- `overlay/app/Database/Migrations`: 23 migration, 22 domain tables.
- `overlay/app/Database/Seeds`: LearnHubSeeder; `app/Libraries/ContentCatalog.php`: canonical mapping & validation.
- `overlay/app/Commands`: account CLI dan smoke read-only.
- `overlay/app/Controllers`, `app/Views`: development preview + 3 shared layouts.
- `overlay/content`: 10 JSON internal dengan kunci jawaban; jangan dipindah ke public.
- `overlay/public/assets`: 73 SVG + tokens, custom CSS, JS demo. Bootstrap/font tidak dibundel, fetch lokal via tools.
- `overlay/tests/learnhub`: PHPUnit foundation, DB opt-in terisolasi.
- `overlay/docs/source`, `schema`, `sync`: acuan asli, delta ERD/dictionary, content mapping dan validasi.

Runtime di MacBook belum diuji. Jangan menyimpan `.env`/password/dump pribadi pada repository. Berhenti setelah Step 05 diverifikasi.
