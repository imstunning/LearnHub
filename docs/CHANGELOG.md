# Step 05 — Changelog

## Initialization v1.0
- Overlay CI4 resmi: setup aman folder baru, env contoh, panduan macOS, Git additions.
- 22 tabel/23 migration dari data dictionary, plus 5 kolom visual dan 2 FK; updated ERD dan schema JSON.
- Data JSON sinkron UI/UX v1.3, 9 soal visual, 5 kartu Animals, 73 SVG; stable ID dan kunci dipertahankan.
- Seeder non-overwriting berbasis katalog, validasi internal, account CLI lokal tanpa password default, smoke read-only.
- Tiga layout, tokens Fredoka/Nunito, CSS dan development-only preview; Bootstrap/font fetch lokal.
- Unit/feature/database test foundation. Validasi statis dilakukan; belum runtime framework atau MySQL.
- Tidak mengubah PRD asli, scope P0/P1, atau implementasi fitur production.

## Step 06A — Authentication & account management
- Session-based login, CSRF, role/state gate, password rotation and Explorer lifecycle.
- Functional authentication views and account list using UI/UX v1.4 assets; no new schema or dependencies.
- See AUTH_IMPLEMENTATION_REPORT.md and AUTH_TEST_PLAN.md. Runtime verification pending.

## Step 06B–06F — Combined backend candidate
- Added catalogue, learning, quiz, assignment and discovery modules using existing schema. No migration or dependency change. Local integration testing pending.
