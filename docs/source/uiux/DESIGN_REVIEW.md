# LearnHub — Design Review v1.1
Status: draft siap direview, bukan persetujuan final atau aplikasi production.

## Revisi tipografi v1.1
- CSS bersama, token JSON/CSS dan identity board diperbarui. Seluruh halaman HTML yang mengimpor style.css menerima tipografi baru. Layout, warna, aset, konten dan route tidak diubah.
- PNG mockup/wireframe/identity yang sudah ada adalah snapshot v1.0; tidak menggambarkan font baru. Untuk melihat v1.1 gunakan preview HTML. QA dan render report lama adalah catatan baseline, bukan hasil pengujian v1.1.
- Koneksi Google Fonts tidak tersedia di lingkungan pembuat paket. Pemuatan Fredoka/Nunito dan tampilan final pada browser pengguna belum diverifikasi. Perlu review visual online pada desktop dan mobile.

## Hasil aktual (baseline v1.0)
- 24 mockup desktop, 8 mobile, 4 tablet (36 high-fidelity static renders).
- 24 wireframe grayscale (diturunkan dari layout yang sama, bukan low-fidelity independent exploration), 1 identity board.
- 55 SVG aktual: 42 ID aset konten sumber dan 13 aset tambahan (logo/favicons, 6 pose tambahan, hero). Aset reuse bukan 55 konsep ilustrasi unik.
- 53 file HTML termasuk gallery dan identity board (51 tampilan yang terdaftar di page-map); prototype menggunakan data aktual untuk world, modul, lesson C01, flashcard C01, matching C02, practice C01, tiga quiz tanpa answer key, tiga tugas. Data pengguna, KPI, progres dan hasil adalah sintetis.
- Enam dokumen Markdown, design tokens CSS/JSON, asset map, page map, render report, QA report.

## Pemeriksaan yang dilakukan
| Pemeriksaan | Hasil |
|---|---|
| source asset IDs mapped | 42; tidak ada error yang dilaporkan |
| SVG XML parsed | 55; tidak ada error yang dilaporkan |
| local resource references | 944; tidak ada error yang dilaporkan |
| JavaScript syntax checks | 10; tidak ada error yang dilaporkan |
| formal quiz pages without key fields | 3; tidak ada error yang dilaporkan |
| PNG decoded | 61; tidak ada error yang dilaporkan |
| Route name mapping | Seluruh nama di page-map cocok dengan ROUTE_MAP.md setelah koreksi nama reports |
| Kontras | 15 kombinasi token dihitung; semua >=4.5:1. Primary #7864DB vs putih hanya 4.52, gunakan action #5943B6 (7.23) untuk CTA |
| Visual render | 61 PNG berhasil dibuat dan didekode; contoh landing desktop dan matching mobile diperiksa visual |
| Browser runtime | Tidak diuji: Chromium memblokir navigasi file dan localhost; render statis menggunakan WeasyPrint, bukan screenshot browser |

QA statis tidak membuktikan interaksi berjalan, tidak mengukur UX anak nyata, tidak menguji seluruh pixel contrast atau overflow pada browser, screen reader, keyboard runtime, network, security atau akses DB. Syntax check JS hanya memastikan syntax. Pemeriksaan kunci formal mencari field yang dilarang dan desain hanya mengekspor text+options; bukan security audit. PNG menggunakan print renderer sehingga ukuran/spacing tombol dan nav bisa berbeda dari browser. Beberapa mockup panjang berupa satu board statis. Render bukan hasil Figma.

## Traceability desain
| Scope P0 / sumber | Dukungan rancangan | Batas hasil |
|---|---|---|
| Account lifecycle | Login, account setup, password, onboarding, user admin | Tidak ada autentikasi atau mutasi nyata |
| Learning management | 3 world, 6 module, 12 lesson; editor tujuh tahap | Lesson lengkap demo hanya C01, C02 matching terpisah; lesson lain preview tahap 1 |
| Interactivity | Flashcard/matching/Quick Check, state dan reusable spec | JS syntax diperiksa, runtime belum; 3D flip, animasi progres/mascot masih handoff |
| Formal quiz | 3 quiz actual, 5 soal, review dialog, result mock | Autosave/resume/snapshot server dan review jawaban formal belum disimulasikan penuh; hasil sintetis |
| Assignment | 3 detail actual, input teks/file, grading rubric | History/reopen/grade detail dan upload validation masih spesifikasi |
| Interest discovery | New/returning dashboard, Starter, Map, profile | No signal/all explored state dijelaskan, belum mockup terpisah; deletion demo tidak persisten |
| Admin CRUD/reports | Admin overview, users, content, editor, activities, assessments, grading, reports | Variasi tiap resource, filter, pagination, error/loading dan modal confirmation belum interaktif semua |
| Visual identity | Logo, Piko, world/lesson assets, palette, tokens, mobile/desktop | Alt text sumber perlu disesuaikan setelah review visual; font web opsional dengan fallback offline |
| Security/privacy | No public registration, no chat, no leaderboard, no private data, route ownership handoff | Preview gallery lintas role untuk review desain saja; backend tidak ada |

## Open decisions / pending
1. Setujui nama Piko, bentuk kompas empat arah, logo buku+bintang, gaya outline, warna CTA lebih gelap dari brand.
2. Setujui Fredoka + Nunito; preview memuat web font jika online, produksi self-host sesuai lisensi resmi.
3. Setujui navigasi Explorer lima tujuan dan Admin tujuh kelompok. Gallery dan link demo lintas role bukan navigation production.
4. Setujui reuse ilustrasi modul dan frame; revisi detail C03 (kotak nilai lain), S04 (panah transformasi), E03 (label terjemahan) dan alt text aset sebelum publikasi. Logo primary/horizontal berbagi bentuk; pose tertentu berbagi siluet. Belum ada trademark review.
5. State yang belum punya PNG terpisah: dashboard no signal/all complete, quiz intro/resume/unsaved/review hasil rinci, assignment revision lengkap, confirmation dan error/loading CRUD, asset editor terpisah. Spec ada; prioritaskan di implementasi vertical slice.
6. Periksa kondisi browser Safari/Chrome di perangkat pengguna, viewport 360/390/768/1440, overflow, keyboard, screen reader dan reduced motion. Jangan menganggap QA selesai.
7. Poster dosen, autentikasi CI4 vs Shield, approval sistem sebelumnya masih terbuka. Tidak mengubah PRD/content/system asli.

## Feasibility
Satu public, satu Explorer, satu Admin layout; satu renderer world/lesson/quiz, dua activity renderer; admin shared table/form. Bootstrap 5 production untuk grid/form/modal, CSS token khusus untuk identitas; vanilla JS untuk request, tanpa SPA atau game engine. P1 tidak masuk gate P0. Tahap berikutnya review/approval, lalu Environment Setup dan vertical slice sesuai Step 03. Belum ada aplikasi, framework, migration, SQL, controller atau backend.


## v1.2 — Perbaikan lesson
84 halaman lesson: cek navigasi tahap maju/mundur, keberadaan link dan aset lokal, serta Node syntax check lulus. Pengujian browser gagal dibuka karena ERR_BLOCKED_BY_ADMINISTRATOR; interaksi runtime belum terverifikasi. PNG dan wireframe lama tidak dirender ulang.

## v1.3 visual assessment review
Five HTML pages changed, nine question presentations updated. JavaScript syntax, four-option alignment, image references and new SVG XML parsed successfully. Chromium file navigation returned ERR_BLOCKED_BY_ADMINISTRATOR; runtime click behavior and responsive rendering in Safari remain unverified. Existing PNG boards are unchanged; use HTML preview.
