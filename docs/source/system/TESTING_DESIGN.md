# LearnHub — Testing Design

**v1.0 | Draft desain untuk review | 15 Desember 2026**  
Acuan: PRD v1.1, LEARNING_CONTENT.md v1.0, ZIP konten asli, dan brief Step 03. Tidak ada implementasi atau perubahan sumber. [U] = usulan teknis, [A] = asumsi.

All scenarios below planned, not run. Use synthetic fixtures in isolated MySQL 8.4 test DB, writable/test storage, CI4 feature tests and PHPUnit service units; browser Safari/Chrome manual or E2E automation after implementation. Separate database credentials and no real child data. Unit: recommendation decision table, grade rounding, validators. Integration: transactional MySQL FK/unique/locks, file cleanup. Feature: HTTP filters, DTOs, form validation. E2E: real UI through login, content, progress, admin.

## PRD acceptance coverage
| Test ID | Traceability | Priority | Given / fixture | When / action | Expected result |
| --- | --- | --- | --- | --- | --- |
| TC-01 | AC-01 / FR-01 | P0 | Admin masuk dan permintaan pendamping diperiksa | Admin membuat username unik, nickname dan password sementara | Akun Explorer aktif tersimpan dengan hash dan flag wajib ganti; tidak diminta email/telepon/alamat anak. |
| TC-02 | AC-02 / FR-01/02 | P0 | Username sudah ada atau kredensial salah | Pengguna mengirim form | Pesan aman tampil, akun/session baru tidak tercipta, DB tidak berubah. |
| TC-03 | AC-03 / FR-03 | P0 | Explorer login | Membuka URL admin atau meminta ID milik Explorer lain | 403/404; tidak ada data bocor atau mutasi. |
| TC-04 | AC-04 / FR-22 | P0 | Akun Explorer aktif dan login | Admin menonaktifkan akun | Request protected selanjutnya ditolak; akun tidak dapat login lagi. |
| TC-05 | AC-05 / FR-02/20 | P0 | Explorer sedang login | Mengubah nickname valid lalu logout | Nickname tersimpan, protected route sesudah logout tidak dapat diakses. |
| TC-06 | AC-06 / FR-04 | P0 | Explorer baru | Melewati minat awal dan menyelesaikan onboarding | Dashboard terbuka dan status onboarding tersimpan tanpa preferensi palsu. |
| TC-07 | AC-07 / FR-05 | P0 | Ada world terbit dan draft | Explorer membuka katalog dan world | Hanya world terbit dan materi valid terlihat dari DB; draft tidak dapat diakses langsung. |
| TC-08 | AC-08 / FR-06 | P0 | Belum enrolled | Explorer memilih mulai dua kali | Tepat satu enrollment tersimpan; daftar kelas menunjukkan world tersebut. |
| TC-09 | AC-09 / FR-07 | P0 | Materi publikasi memiliki PDF valid atau belum ada materi | Explorer membuka detail | PDF dapat diakses dengan otorisasi; world kosong menunjukkan pesan yang tepat. |
| TC-10 | AC-10 / FR-08 | P0 | Explorer membuka materi belum selesai | Keluar dan login lagi | Continue Learning menunjuk materi terakhir yang tersedia. |
| TC-11 | AC-11 / FR-09 | P0 | World memiliki 4 materi terbit | Explorer menyelesaikan 1 materi dua kali lalu reload | Satu completion dan 25% progres tetap tersimpan. |
| TC-12 | AC-12 / FR-10 | P0 | Soal practice terbit | Explorer memilih jawaban benar atau salah | Pembahasan langsung tampil, quiz attempt tidak tercipta. |
| TC-13 | AC-13 / FR-11 | P0 | Kuis 5 soal, 3 jawaban benar | Explorer submit dengan nilai palsu pada request | Backend menyimpan nilai 60, attempt/answers konsisten, nilai palsu diabaikan. |
| TC-14 | AC-14 / FR-12 | P0 | Attempt sudah disubmit | Request submit diulang lalu pengguna retake | Attempt lama tidak diduplikasi; retake menciptakan attempt berbeda. |
| TC-15 | AC-15 / FR-12 | P0 | Ada attempt lama dan soal diedit admin | Explorer membuka riwayat | Skor serta pembahasan historis sesuai snapshot awal. |
| TC-16 | AC-16 / FR-14 | P0 | Tugas terbit dan belum dikumpulkan | Explorer kirim jawaban teks atau file valid | Satu submission induk dan versi jawaban tersimpan; status terkirim; revisi sebelum dinilai tidak menghapus versi terdahulu. |
| TC-17 | AC-17 / FR-14/26 | P0 | Form upload tersedia | Explorer mengirim tipe/ukuran tidak valid atau jawaban kosong | Validasi menolak tanpa membuat submission invalid atau file dapat dieksekusi. |
| TC-18 | AC-18 / FR-15/30 | P0 | Submission terkirim | Admin memberi nilai valid dan feedback; Explorer mencoba revisi | Status dinilai, feedback terlihat pada pemilik; revisi ditolak sampai admin reopen; nilai invalid ditolak. |
| TC-19 | AC-19 / FR-17 | P0 | Materi selesai tanpa feedback | Explorer melewati feedback | Tidak ada record minat negatif; progres tetap selesai. |
| TC-20 | AC-20 / FR-18 | P0 | Explorer memilih Coding lalu mengganti preferensi | Membuka map setelah perubahan | Preferensi terbaru tampil, progres dan nilai terpisah, semua world masih dapat dibuka. |
| TC-21 | AC-21 / FR-19 | P0 | Pengguna baru, tiga world terbit | Dashboard dibuka | Satu aktivitas valid per world dengan alasan eksplorasi; tidak ada label bakat. |
| TC-22 | AC-22 / FR-19 | P0 | Feedback positif/negatif, beberapa bidang, atau semua selesai | Rekomendasi dihitung ulang setelah perubahan nilai dan preferensi | Semua skenario §23.3 lulus; perubahan skor saja tidak berpengaruh; jika kosong tersedia CTA katalog. |
| TC-23 | AC-23 / FR-21 | P0 | DB berisi fixture pengguna, world, submission | Admin membuka dashboard | KPI sama dengan hitungan DB; tautan navigasi menuju resource terkait. |
| TC-24 | AC-24 / FR-32 | P0 | Daftar admin berisi 25 record | Admin mencari, filter dan pindah halaman | Hasil cocok dengan query dan pagination; tidak ada data tampil pada pencarian tanpa hasil. |
| TC-25 | AC-25 / FR-23/24/25/26 | P0 | Admin membuat kategori, world, modul dan materi valid | Menyimpan draft lalu publish berurutan | Konten tampil di Explorer tanpa perubahan kode; data tetap setelah reload. |
| TC-26 | AC-26 / FR-23/24/25/26/29 | P0 | Parent memiliki referensi historis atau child | Admin mencoba hapus atau arsip | Orphan tidak terbentuk; operasi ditolak atau diarsip sesuai BR-13. |
| TC-27 | AC-27 / FR-26/29 | P0 | Admin mengisi field wajib kosong atau upload rusak | Submit form | Kesalahan field tampil, tidak ada perubahan data parsial; file invalid ditolak. |
| TC-28 | AC-28 / FR-27/28 | P0 | Soal tidak memiliki satu opsi benar atau kuis kosong | Admin mencoba publish | Publikasi ditolak hingga data valid. |
| TC-29 | AC-29 / FR-27/29 | P0 | Bank soal dan tugas valid | Admin membuat, membaca, mengubah dan menghapus/arsip | Perubahan tersimpan sesuai aturan riwayat dan terlihat hanya jika terbit. |
| TC-30 | AC-30 / FR-31 | P0 | Fixture laporan berisi beberapa world/periode | Admin filter world dan tanggal | Total dan denominators sesuai DB; filter kosong menghasilkan empty state. |
| TC-31 | AC-31 / FR-33 | P0 | Admin mengelola flashcard terbit valid | Explorer klik/tap/Enter | Sisi kartu berubah; data dari DB, reduced-motion tidak menghilangkan fungsi. |
| TC-32 | AC-32 / FR-34 | P0 | Matching telah dipublikasi | Explorer memilih pasangan via klik/tap/keyboard | Feedback dan hasil tervalidasi backend, attempt tersimpan, bukan nilai formal. |
| TC-33 | AC-33 / FR-36 | P1 | Grid challenge tersedia | Explorer memilih instruksi yang valid/invalid | Karakter mengikuti instruksi valid; invalid ditolak; tidak ada eksekusi kode bebas. |
| TC-34 | AC-34 / FR-38/43 | P1 | Explorer menyelesaikan aktivitas dengan P1 aktif | Membuka dashboard dan mengaktifkan reduced-motion | Achievement sesuai completion; confetti/efek lanjutan singkat jika diaktifkan dan dimatikan saat reduced-motion; tidak ada ranking/streak. |
| TC-35 | AC-35 / FR-37 | P0 | Admin memiliki matching draft | Admin membuat, mengubah, publish dan arsip | Matching valid dapat dipakai; payload invalid ditolak; histori tetap utuh; tipe P1 belum tersedia jika tidak diimplementasikan. |
| TC-36 | AC-36 / FR-40 | P1 | Admin menerapkan filter laporan | Admin ekspor CSV dan Explorer mencoba URL yang sama | CSV sesuai filter; akses Explorer ditolak. |
| TC-37 | AC-37 / FR-11/14/30 | P0 | Server gagal saat menyimpan attempt atau submission | Explorer mengirim data valid | Rollback mencegah data parsial; pesan aman dan opsi retry tampil. |
| TC-38 | AC-38 / FR-03/22 | P0 | Request mutasi tanpa token CSRF atau dengan field role/skor tidak diizinkan | Server menerima request | Ditolak atau field diabaikan sesuai validasi; tidak ada eskalasi atau perubahan ilegal. |
| TC-39 | AC-39 / FR-22 | P0 | Permintaan penghapusan data sintetis terotorisasi | Admin mengonfirmasi penghapusan | Akun/session tidak dapat diakses; data pribadi, belajar, interest dan file terkait dihapus, agregat anonim nonidentifiable boleh tersisa; tidak ada orphan. |
| TC-40 | AC-40 / FR-41 | P0 | Akun baru/reset memiliki flag wajib ganti | Login lalu coba buka dashboard; ganti password dengan konfirmasi valid | Hanya password change/logout diizinkan sebelum ganti; login ulang dengan password baru berhasil; password dan session lama tidak berlaku. |
| TC-41 | AC-41 / FR-22/41 | P0 | Explorer nonaktif dengan data belajar | Admin reaktivasi, reset, kemudian Explorer login dan ganti password | Session lama tetap ditolak; data belajar kembali tersedia; reset invalid/tanpa otorisasi ditolak. |
| TC-42 | AC-42 / FR-11/12 | P0 | Attempt in-progress telah memiliki snapshot soal | Admin edit soal/opsi, urutan, atau arsip kuis | Attempt lama tetap dapat resume/submit dengan snapshot; attempt baru hanya memakai versi terbit valid; nilai dan review stabil. |
| TC-43 | AC-43 / FR-11/12 | P0 | Attempt memiliki jawaban draft yang telah dikonfirmasi server | Browser ditutup, login ulang dan buka kuis | Attempt yang sama dilanjutkan dengan draft tersimpan; perubahan yang belum terkonfirmasi mungkin perlu diulang; tidak membuat attempt kedua. |
| TC-44 | AC-44 / FR-09 | P0 | World berisi 4 lesson terbit, 2 selesai | Admin tambah 1 terbit, arsip 1 yang selesai, lalu terbitkan kembali | Progres 2/5, lalu 1/4, lalu 2/5; histori completion lama tetap ada; world tanpa materi tampil belum ada materi tanpa rekomendasi. |
| TC-45 | AC-45 / FR-07/09/10/17 | P0 | Lesson terbit memiliki tujuh tahap dan Quick Check | Explorer menjawab salah, skip feedback, mencapai Adventure Complete dan klik selesai | Pembahasan practice langsung, tidak ada attempt formal, completion tersimpan sekali; nilai salah tidak menghalangi selesai. |
| TC-46 | AC-46 / FR-17/18/19 | P0 | Ada preferensi langsung dan beberapa feedback lama | Explorer mengubah lalu menghapus preferensi/feedback satu per satu atau semua sinyal world | Peta dan rekomendasi menghitung ulang dari sinyal yang masih ada; nilai event yang dihapus tidak muncul kembali; bila semua dihapus status netral dan histori belajar tidak berubah. |
| TC-47 | AC-47 / FR-14/15/30 | P0 | Submission sudah dinilai | Admin reopen, Explorer kirim revisi, admin menilai ulang | Versi lama dan nilainya tetap bisa dilihat pemilik/admin; versi baru berstatus terkirim lalu dinilai; laporan hanya memakai versi aktif. |
| TC-48 | AC-48 / FR-35 | P1 | Ordering tersedia sebagai P1 | Explorer menyusun item melalui tombol/drag | Urutan dinilai backend; attempt tersimpan; fungsi setara keyboard. |
| TC-49 | AC-49 / FR-42 | P0 | Explorer baru, satu world kosong dan dua memiliki lesson | Buka Starter, pilih satu atau lewati | Hanya aktivitas existing yang valid muncul; tidak ada duplikasi konten/enrollment; skip tidak menyimpan sinyal; katalog tetap bebas. |
| TC-50 | AC-50 / FR-39 | P0 | Empat halaman inti tersedia pada desktop/mobile | Evaluator membuka halaman dan mengaktifkan reduced-motion | Checklist §21 terpenuhi, maskot orisinal dan tiga ilustrasi tersedia, token konsisten, animasi dasar memiliki fallback; tidak ada overflow. |
| TC-51 | AC-51 / FR-10/11/27 | P0 | Soal bank sudah dipakai practice dan snapshot kuis | Admin mengedit opsi; practice baru dibuka dan attempt lama disubmit | Practice memakai soal terbit terkini; attempt lama memakai snapshot; tidak ada nilai quiz dari practice. |


## Additional implementation-critical scenarios
| Test ID | Type / trace | Action | Expected |
| --- | --- | --- | --- |
| TC-52 | Integration / BR-07 | Two simultaneous quiz starts different keys | One in_progress; both return same attempt; unique guard tested on MySQL |
| TC-53 | Integration / BR-07 | Two overlapping autosaves with same version | One succeeds, stale returns 409; no silent overwrite |
| TC-54 | Feature / BR-07 | Inspect quiz start/resume response, attempt other user, before submit result | No correct key/explanation; foreign owner 404; results blocked until submitted |
| TC-55 | Unit / BR-07 | Shuffle options deterministic for stored snapshot; resume/review | Order unchanged; grading uses option IDs not array index |
| TC-56 | Integration / BR-15 | Matching duplicate pair and wrong pair; change challenge version mid-attempt | No duplicate matched set; wrong no increment; stale 409 and reload |
| TC-57 | Integration / BR-08 | Reopen, resubmit, grade correction, concurrent grade requests | Append-only events; pointer correct; stale conflict; only active grade report |
| TC-58 | Integration / BR-09/13 | DB failure after file promoted, retry delete, missing file | Compensation removes orphan; deleting blocks access until purge completes |
| TC-59 | Feature / BR-09 | Direct file URL, forged MIME, >5 MiB, foreign revision | No public path; 404 unauthorized; invalid rejected and no orphan |
| TC-60 | Integration / BR-19 | Archive flashcard or practice used in active lesson | Reject or explicitly cascade archive; no invalid published lesson |
| TC-61 | Unit / BR-10/11 | All 15 recommendation cases in System Design | Up to 3 unique worlds; correct reasons; score ignored |
| TC-62 | Integration / BR-10 | Delete feedback then refresh, relogin, delete all signals | No old value resurrection; progress/quiz unchanged |
| TC-63 | Feature / BR-18 | Old cookie after reset, change, deactivate, reactivate | Each denied; first-login limited routes only |
| TC-64 | Integration / BR-13 | Seed same package twice; change fixture record with approval | Same count, stable PK; snapshot unchanged; conflict rollback |
| TC-65 | Feature / BR-01/02 | Tamper role/user_id/score/parent in form or JSON | Server-owned fields ignored/rejected; no escalation |
| TC-66 | Integration / BR-14 | Period WIB boundary at midnight, current active grades and archived quiz | Correct UTC half-open range; no double count; null average if empty |
| TC-67 | Feature / BR-17 | GET all routes with query mutation parameters | No writes through GET; explicit method enforced |
| TC-68 | Integration / BR-13 | Delete account with all child tables and multiple files | FK clean, files removed, account no longer login; retry safe |
| TC-69 | Feature / BR-03 | Published world empty, archived module, unpublished material direct URL | Empty world no CTA, unavailable chain rejected |
| TC-70 | E2E / BR-16/21 | Keyboard-only flashcard/matching/lesson + reduced motion | All actions possible, status not color only; no required drag |


## NFR tests
| Test ID | PRD NFR | Area | Expected / measure |
| --- | --- | --- | --- |
| NT-01 | NFR-01 | Performance | Pada dataset demo (100 akun, 12 materi, 1000 attempt/progress gabungan) dan 5 pengguna simulasi, p95 respons halaman inti ≤2 detik, selain transfer lampiran, dalam uji 30 request per alur; catat perangkat dan jaringan. |
| NT-02 | NFR-02 | Usability | 3 evaluator dewasa dapat login, menemukan world, menyelesaikan materi dan menemukan progres tanpa instruksi tambahan setelah onboarding; catat hambatan. |
| NT-03 | NFR-03 | Accessibility | Semua aksi P0 dapat memakai keyboard; focus terlihat, label form dan alt text tersedia; rasio kontras teks normal ≥4,5:1 dan teks besar ≥3:1; tidak mengandalkan warna saja. |
| NT-04 | NFR-04 | Security | Seluruh kasus unauthorized, CSRF, input berbahaya, upload invalid pada test suite ditolak; password tidak tersimpan plaintext; session ID diperbarui setelah login. |
| NT-05 | NFR-05 | Privacy | Tidak ada field alamat/telepon anak, profil/chat publik, tracker atau iklan pihak ketiga; data demo 100% sintetis. |
| NT-06 | NFR-06 | Reliability | Reload/relogin mempertahankan draft quiz, snapshot, completion dan histori nilai yang berhasil disimpan; transaksi gagal tidak menghasilkan data parsial. |
| NT-07 | NFR-07 | Maintainability | Controller tipis, model/service terpisah, nama konsisten, migrations/seeders dan panduan setup terdokumentasi; review minimal satu anggota lain bila tim tersedia. |
| NT-08 | NFR-08 | Scalability | Admin dapat menambah world/modul/soal tanpa perubahan kode; laporan/list admin memiliki pagination 20 baris default [U]. |
| NT-09 | NFR-09 | Responsive | Uji viewport 360, 768, 1280 px; alur P0 tidak memiliki horizontal overflow halaman; tabel lebar boleh scroll pada kontainernya. |
| NT-10 | NFR-10 | Browser compatibility | Uji Safari dan Chrome versi tersedia di perangkat demo; uji browser mobile atau emulasi dan catat hasil. |
| NT-11 | NFR-11 | Data integrity | FK, unique constraint, transaksi, snapshot, versi submission, arsip dan penghapusan terkontrol mencegah orphan/duplikasi dan resurfacing feedback yang dihapus. |
| NT-12 | NFR-12 | Error handling | Uji 403/404/422 atau respons form ekuivalen dan 500; pesan aman, retry sesuai konteks, detail teknis hanya pada log server tanpa data sensitif. |
| NT-13 | NFR-13 | Reduced motion | Saat prefers-reduced-motion aktif, animasi nonesensial dimatikan; aktivitas tetap dapat diselesaikan. |
| NT-14 | NFR-14 | Visual consistency | Seluruh empat halaman inti memenuhi checklist §21; satu maskot orisinal, tiga ilustrasi world awal, token warna/typography, komponen konsisten dan animasi dasar diuji pada viewport NFR-09. |


Record actual results with environment, fixture version, steps, evidence and defects only after implementation. P0 gate: all P0 scenarios pass, no high severity auth/privacy/data-loss defect, no unresolved critical regression; P1 tests only if enabled.
