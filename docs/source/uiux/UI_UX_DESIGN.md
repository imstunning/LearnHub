# UI/UX Design — LearnHub
**v1.0 · draft**

## Sitemap dan navigasi
Public: Landing → About (section atau halaman sesuai route about), Login, Account setup info. Login pertama → change password → login kembali → onboarding → Explorer Dashboard. Tidak ada self-registration. Explorer: Beranda, Explore Worlds → world → module → lesson 7 tahap / flashcards; world → quiz / assignment; Progres → history; Discovery Map → starter/recommendation/try new; Profile → edit nickname/password/minat/logout. Admin: Overview, User Management, Learning Worlds (category/module/lesson/asset), Learning Activities (flashcard/matching), Assessments (bank soal/quiz), Assignments (submission/grade), Reports. Mobile nav wrap / admin disclosure, desktop nav horizontal/sidebar.

## Page specifications
| Halaman | Isi & layout | Interaksi / data | Empty, error, loading |
|---|---|---|---|
| Landing | Hero asimetris Piko, world preview, cara belajar, discovery preview, privasi, CTA | Login / account setup info, demo gallery terpisah | Katalog kosong tampil pesan, tidak ada angka marketing palsu |
| Login / password | Split illustration + form; mobile bertumpuk | Username/password; show/hide; first login 12+; generic error | Disable saat request; password tidak log; retry |
| Account setup / onboarding | Info akun pendamping; nickname dan pilihan opsional | Admin membuat akun; skip preferensi | Nickname invalid inline; tidak memaksa memilih |
| Dashboard | Hero Continue/Starter; world cards, rekomendasi dan map | Data own progress dan signals | New: Starter; no signal: explore; selesai semua: ulang/review, tanpa tekanan |
| Explore / World Detail | 3 kartu; world banner, module dan lesson, quiz/tugas | Enrollment POST sebelum lesson; world bisa dinamis | World kosong: tidak tersedia; archived tidak bisa mulai; no enrollment prompt |
| Lesson | Step indicator 1–7, satu panel fokus, back/next | Lesson version dan stage; renderer reuse | 404/409 reload konten, input dipertahankan jika mungkin |
| Flashcard | Flip front/back, prev/next/counter/repeat | Tidak ada skor; aktivitas tidak mengunci lesson | Empty set: pesan; tidak wajib flip semua untuk completion |
| Matching | 2 kolom pilihan; matched text + icon | Start, validate pair, retry, version | Stale 409 restart; error koneksi retry tanpa salah semu |
| Quick Check | 4 opsi; check, explanation, retry/continue | Practice endpoint, tidak ada nilai formal | Salah tidak mengunci lesson; loading status |
| Interest feedback | 3 pilihan dan Lewati | Opsional; skip no-op | Feedback gagal: retry/skip; tidak mengubah progres |
| Adventure Complete | Piko, summary, complete, pilihan berikut | POST completion; sukses baru update UI | Gagal: pesan + retry idempotent |
| Quiz | Detail, start/resume, 5 pertanyaan, saved/unsaved, review submit | Snapshot backend, autosave, tidak ada kunci pre-submit | 409 refresh; offline unsaved; resume dari server; blank salah; no timer |
| Quiz Results | Skor, review, retake | Snapshot submitted; score bukan minat | Tidak bisa lihat sebelum submitted |
| Assignment | Instruksi, deliverable, teks atau 1 file | PDF/JPEG/PNG 5 MB; preview, submit, status, histori | 422 file invalid; network retry; reopened revisi baru; nilai lama utuh |
| Discovery Map | Peta tiga pulau setara + card eksplorasi | Sinyal eksplisit, edit/hapus, max 3 saran | New / belum feedback / all explored; tidak ada ranking atau persentase bakat |
| Progress / profile | Histori materi/quiz/tugas; nickname terbatas | Own data; reset preference, password | Empty list; 401 login; hapus feedback tidak kembali |
| Admin Overview | KPI current stock + ringkasan period | Active explorer, published worlds, pending grading, completions | No data N/A; tidak pakai hardcode production |
| User management | Table, search/filter/page, form dan actions | Create/reset/deactivate/reactivate/delete; confirmation | No results, conflict, stale, verify guardian |
| Content CRUD | Nested tabs, table dan editor tujuh tahap | Draft/publish/archive; asset/attachment; parent dependency | Validasi per stage; publication blocked detail |
| Activities / assessments | Table/editor flashcard, matching, bank soal, quiz | Preview, configure correct answer admin only | Invalid pairs/quiz count; stale version |
| Grading | Submission preview, rubric per criterion, history | Grade/correct/reopen; private file owner/admin | Invalid rubric, state conflict, reopen reason |
| Reports | Filter world/date, data table, pagination | Actual counts from ReportingService; export P1 | No results, error retry, no ranking |

## Lesson actual C01
1. Hook robot ingin maju satu kotak. 2. Instruksi yang jelas dan perintah yang dikenal. 3. Ilustrasi grid awal/maju/belok. 4. Lima flashcard aktual. 5. Dua soal practice aktual. 6. Refleksi opsional. 7. Ringkasan, complete dan pilihan kembali. File `preview/lesson-1.html` sampai `lesson-7.html`; isi berasal dari LES-C01. C02 matching menggunakan tiga pasangan urutan tas. Semua world detail memuat enam modul dan 12 lesson dari sumber. Lesson lain memiliki preview tahap pertama; template tujuh tahap production mengambil data dari stage JSON, tidak membuat halaman production per lesson.

## States dan batas prototype
Data contoh Nara/Bima dan KPI sintetis. Mockup returning/new tersedia; kondisi semua selesai, no signal, resume server, quiz answer review, grading history lengkap, validasi CRUD, loading dan empty/error lintas halaman dijelaskan sebagai spesifikasi, bukan state demo lengkap. Demo quiz menampilkan soal dan opsi aktual; hasil statis sintetis, tidak mengandung kunci formal. Login demo tidak melakukan autentikasi. Link gallery lintas role hanya untuk review desain. Production harus menerapkan filter dan ownership. CTA admin yang bertanda preview tidak mengubah data.

## Responsive
Desktop 1440, tablet 768, mobile 390; kartu stack, konten lesson single column, matching dua kolom sempit dengan teks wrap (stack bila 360 tidak cukup), admin disclosure, table internal scroll, form satu kolom. Header tidak menutupi konten. Mockup PNG merupakan render statis, bukan screenshot browser runtime. Preview HTML dapat dibuka offline setelah extract dengan fallback font; font v1.1 termuat bila internet tersedia. Tidak ada backend. PNG yang sudah tersedia berasal dari v1.0.
