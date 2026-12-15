# Product Requirements Document — LearnHub

> **Little explorers, endless possibilities.**  
> Interest Discovery & Interactive Learning Platform for Kids

## 1. Document Information

| Atribut | Keterangan |
|---|---|
| Produk | LearnHub |
| Proyek | Final Project Pemrograman Berbasis Kerangka Kerja (PBKK) |
| Versi | 1.1 — Draft revisi untuk review |
| Tanggal | 15 Desember 2026 |
| Pemilik produk | Tim pengembang LearnHub |
| Status | Perencanaan; belum diimplementasikan atau disetujui |
| Stack | CodeIgniter 4, PHP, MySQL, HTML5, CSS3, Bootstrap 5, JavaScript |

**Dasar dan konvensi:** [B] = keputusan/ketentuan dalam brief pengguna; [D] = ketentuan dosen sebagaimana ditranskripsikan dalam brief, belum diverifikasi independen; [U] = usulan keputusan; [A] = asumsi yang perlu diuji. P0 = wajib MVP; P1 = setelah P0 stabil; P2 = pengembangan berikutnya. Seluruh target, kriteria dan rancangan dalam dokumen ini adalah rencana, bukan bukti implementasi.

**Keterbatasan sumber:** PRD v1.0 asli dibuka dan direvisi langsung. URL [arahan dosen](https://fajarbaskoro.blogspot.com/2026/12/final-project-web-framework-2026.html) kembali tidak dapat diakses pada 15 Desember 2026. Poster asli disebutkan dalam permintaan revisi, tetapi tidak ditemukan di lampiran yang dapat diakses. Ketentuan teknis dan rubrik berasal dari brief v1.0, sedangkan daftar pengumpulan berasal dari arahan pengguna v1.1 [B/D]. Belum ada verifikasi langsung terhadap poster, termasuk format penamaan folder, bobot, tenggat, atau ketentuan lain yang mungkin tercantum. Referensi produk §10 dipertahankan dari v1.0; bukan audit ulang pada revisi ini.

### Revision History

| Versi | Tanggal | Status | Ringkasan |
|---|---|---|---|
| 1.0 | 15 Desember 2026 | Draft awal, telah direview pengguna | Rancangan awal 36 bagian, dua role, tiga world dan recommendation rule-based |
| 1.1 | 15 Desember 2026 | Draft revisi, menunggu persetujuan | Interaktivitas/visual P0, lesson standar, Discovery Starter, lifecycle akun, edge cases, artefak pengumpulan dan traceability |

### Ringkasan perubahan v1.0 → v1.1

| Area | v1.0 | v1.1 |
|---|---|---|
| Interaktivitas | Flashcard dan matching P1 | P0, reusable dan dapat dikelola admin |
| Identitas visual | Maskot/ilustrasi kustom/micro-animation P1 | P0 minimum; efek lanjutan tetap P1 |
| Konten | 12 materi, struktur umum | 12 materi satu konsep inti, tujuh tahap lesson; Quick Check terpisah dari kuis formal |
| Discovery | Saran awal tiga world | Discovery Starter opsional menggunakan konten existing; hapus sinyal tanpa resurfacing event yang telah dihapus |
| Akun | Dibuat/direview admin, reset umum | Account setup, first login, password change/reset, deactivate/reactivate/delete eksplisit |
| Integritas | Snapshot dan arsip umum | Snapshot sejak start, resume quiz, bank soal bersama, perubahan denominator progres, riwayat penilaian versi |
| Pengumpulan | README, laporan, demo umum | Daftar artefak lengkap, gate pengumpulan, folder usulan dan kontribusi tim jika berkelompok |

ID lama dipertahankan; requirement/skenario baru memakai ID lanjutan. ID P1 yang dipindahkan ke P0 tetap menggunakan nomor aslinya. [B] menandai arahan produk yang telah ditegaskan pengguna, [U] keputusan teknis yang diusulkan, [A] asumsi; [D] tetap berarti ketentuan dosen yang dilaporkan pengguna, belum diverifikasi langsung.

## Daftar Isi

- [1. Document Information](#1-document-information)
- [2. Executive Summary](#2-executive-summary)
- [3. Product Background](#3-product-background)
- [4. Problem Statement](#4-problem-statement)
- [5. Product Vision](#5-product-vision)
- [6. Product Objectives](#6-product-objectives)
- [7. Value Proposition](#7-value-proposition)
- [8. Target Audience](#8-target-audience)
- [9. User Personas](#9-user-personas)
- [10. Product References and Competitive Analysis](#10-product-references-and-competitive-analysis)
- [11. Product Scope](#11-product-scope)
- [12. Learning Worlds and Content Overview](#12-learning-worlds-and-content-overview)
- [13. User Roles and Permissions](#13-user-roles-and-permissions)
- [14. Functional Requirements](#14-functional-requirements)
- [15. Non-Functional Requirements](#15-non-functional-requirements)
- [16. User Stories](#16-user-stories)
- [17. Acceptance Criteria](#17-acceptance-criteria)
- [18. Business Rules](#18-business-rules)
- [19. User Journey and User Flow](#19-user-journey-and-user-flow)
- [20. Page Inventory](#20-page-inventory)
- [21. UI/UX Design Direction](#21-uiux-design-direction)
- [22. Animation and Interaction Requirements](#22-animation-and-interaction-requirements)
- [23. Interest Discovery and Recommendation Specification](#23-interest-discovery-and-recommendation-specification)
- [24. System Architecture Overview](#24-system-architecture-overview)
- [25. Backend Requirements](#25-backend-requirements)
- [26. Conceptual Database Model](#26-conceptual-database-model)
- [27. Security, Privacy, and Accessibility](#27-security-privacy-and-accessibility)
- [28. MVP Prioritization](#28-mvp-prioritization)
- [29. Out of Scope](#29-out-of-scope)
- [30. Success Metrics](#30-success-metrics)
- [31. Risks, Assumptions, and Dependencies](#31-risks-assumptions-and-dependencies)
- [32. Testing Requirements](#32-testing-requirements)
- [33. Development Milestones](#33-development-milestones)
- [34. Lecturer Requirements Traceability Matrix](#34-lecturer-requirements-traceability-matrix)
- [35. Open Questions and Decisions Required](#35-open-questions-and-decisions-required)
- [36. Definition of Done](#36-definition-of-done)

## 2. Executive Summary

LearnHub adalah platform web pembelajaran interaktif berbahasa Indonesia untuk anak usia 9–12 tahun (kelas 4–6 SD). Anak dapat mempelajari Coding Adventure, English Adventure, dan Little Scientist melalui materi singkat berstruktur tujuh tahap, flashcard, matching reusable, latihan, kuis, tugas, dan aktivitas interaktif dengan identitas visual orisinal. Anak dapat memberikan feedback ketertarikan secara sukarela. Sistem menyajikan Personal Discovery Map dan rekomendasi rule-based berdasarkan eksplorasi tersebut, tanpa menyimpulkan bakat, kecerdasan atau profesi.

Produk memiliki dua role: Explorer dan Admin/Educator. Explorer belajar dan melihat data pribadi; Admin mengelola akun, kelas, materi, asesmen, penilaian serta laporan. Aplikasi dirancang sebagai satu proyek CodeIgniter 4 berbasis MVC dengan MySQL, bukan prototipe frontend. MVP mengutamakan alur belajar dan pengelolaan konten end-to-end, termasuk Discovery Starter opsional dan standar visual P0. Seluruh alur dapat didemonstrasikan menggunakan data sintetis.

## 3. Product Background

Anak dapat memiliki rasa ingin tahu terhadap beberapa bidang sekaligus. LearnHub mengangkat konteks kelas tambahan atau belajar mandiri dengan pendampingan: seorang pengajar menyiapkan konten dan tugas, anak mengeksplorasi bidang berbeda, lalu pengajar memantau hasil belajar. Platform dirancang untuk menghubungkan katalog, kegiatan, asesmen, dan refleksi minat dalam satu pengalaman. Kebutuhan ini merupakan hipotesis produk, bukan hasil survei pengguna atau klaim bahwa semua platform lain memiliki kekurangan yang sama.

## 4. Problem Statement

| Masalah yang diasumsikan [A] | Dampak potensial | Respons produk |
|---|---|---|
| Anak belum tahu bidang yang ingin dicoba | Sulit memilih pengalaman awal | Katalog tiga Learning Worlds dan opsi coba bidang baru |
| Materi panjang dan abstrak kurang mudah diikuti | Anak kesulitan memahami konsep | Materi visual 5–10 menit tanpa timer wajib |
| Nilai akademik mudah disalahartikan sebagai minat | Eksplorasi dapat terasa menghakimi | Pisahkan skor kuis dari feedback minat |
| Konten, tugas dan hasil tercatat terpisah | Pengajar kesulitan mengelola pembelajaran | Dashboard, CRUD, penilaian, dan laporan terintegrasi |

Pertanyaan validasi: apakah anak dapat memahami navigasi, mengerjakan satu aktivitas tanpa bantuan berlebihan, dan mengerti bahwa rekomendasi adalah pilihan, bukan keputusan tentang dirinya? Validasi awal dilakukan menggunakan walkthrough oleh tim atau pengajar; penelitian dengan anak nyata memerlukan persetujuan dan peninjauan etika/privasi.

## 5. Product Vision

Menjadi ruang eksplorasi belajar yang ramah, menyenangkan, dan memberi anak kebebasan menemukan hal-hal yang ingin dipelajari, sambil menyediakan pengelolaan pembelajaran yang terstruktur bagi pengajar.

Prinsip: eksplorasi sebelum spesialisasi; belajar tanpa tekanan; minat dapat berubah; akses setara ke semua dunia; privasi sejak desain; konten dapat dikelola tanpa mengubah source code.

## 6. Product Objectives

| ID | Tujuan | Indikator rancangan |
|---|---|---|
| OBJ-01 | Mempermudah eksplorasi lintas bidang | Tiga dunia tersedia dan dapat dijelajahi tanpa prasyarat minat |
| OBJ-02 | Mendukung belajar aktif | Tujuh tahap lesson, flashcard, matching, practice, quiz, assignment dan progres terhubung |
| OBJ-03 | Membantu refleksi minat | Feedback opsional, peta eksplorasi dan alasan rekomendasi |
| OBJ-04 | Mempermudah pengelolaan konten | Admin dapat CRUD, publikasi, menilai dan melihat laporan |
| OBJ-05 | Memenuhi rancangan FP PBKK | MVC, RBAC, MySQL, validasi, responsivitas dan pengujian |
| OBJ-06 | Menjaga keamanan anak | Akun didampingi, minim data, tanpa profil/chat publik |

## 7. Value Proposition

- Explorer: bebas mencoba bidang berbeda dengan bahasa sederhana, aktivitas pendek, dan feedback yang membantu.
- Admin/Educator: mengelola konten, kelas, tugas, dan hasil dari satu sistem.
- Pendamping: anak dapat belajar dengan akun yang dikelola secara bertanggung jawab tanpa harus memiliki akun orang tua terpisah pada MVP.

Pembeda yang diusulkan adalah kombinasi eksplorasi lintas bidang, refleksi minat yang eksplisit, dan rekomendasi transparan yang tidak menggunakan nilai sebagai proksi bakat. Ini adalah posisi produk, bukan klaim keunikan absolut di pasar.

## 8. Target Audience

[B] Utama: usia 9–12 tahun, siswa SD kelas 4–6, pemula, dengan kemampuan baca dan preferensi belajar beragam. Bahasa utama Indonesia; istilah English Adventure ditampilkan dengan konteks atau ilustrasi. Sesi 5–10 menit merupakan estimasi, bukan batas waktu. Pendukung: guru, orang tua dan administrator. [A] Akses melalui browser desktop atau mobile dengan koneksi internet; tidak diasumsikan anak memiliki email atau perangkat sendiri.

## 9. User Personas

Persona berikut sintetis untuk perancangan, bukan data anak nyata.

| Persona | Kebutuhan | Hambatan potensial | Implikasi desain |
|---|---|---|---|
| Explorer A, 9 tahun, pemula | Mencoba kegiatan sederhana tanpa takut salah | Instruksi panjang, drag sulit | Satu instruksi per langkah, ikon + label, alternatif tombol |
| Explorer B, 12 tahun, penasaran beberapa bidang | Memilih dan melanjutkan kegiatan sesuai minat | Sulit menemukan riwayat | Continue Learning, filter, Discovery Map |
| Educator, pengelola kelas | Menambah materi/kuis dan menilai tugas | Administrasi berulang | CRUD terpusat, status publikasi, filter laporan |
| Pendamping | Membantu akun dan melindungi informasi anak | Tidak ingin membagikan informasi sensitif | Akun dengan pendampingan, permintaan reset/hapus via admin |

## 10. Product References and Competitive Analysis

Pemeriksaan sumber publik: 15 Desember 2026. Kolom adaptasi adalah usulan LearnHub, bukan klaim fitur identik. Tidak dilakukan audit UI lengkap setelah login atau pengujian langsung terhadap keenam produk.

| Referensi resmi | Fokus yang didukung sumber | Adaptasi LearnHub | Batas adaptasi |
|---|---|---|---|
| [Quizlet — Learn](https://quizlet.com/features/learn), [Study Modes](https://quizlet.com/gb/features/study-modes) | Flashcards dan latihan berbagai jenis pertanyaan | Kartu belajar, mode practice terpisah dari quiz | Tidak menyalin desain/aset; tidak memerlukan AI |
| [CodePolitan](https://www.codepolitan.com/) | Katalog kelas teknologi dan kurikulum terarah | Struktur kelas, modul, materi, navigasi katalog | Hanya konsep coding dasar; tanpa pembayaran atau bootcamp |
| [Duolingo — Teaching Method](https://blog.duolingo.com/duolingo-teaching-method/) | Sesi singkat dan latihan interaktif | Microlearning, feedback ramah | Tanpa streak loss, kompetisi atau dorongan penggunaan berlebihan |
| [Knowt](https://knowt.com/) | Flashcards dan latihan belajar | Satu konten digunakan pada beberapa mode latihan | Tanpa fitur generasi AI atau prediksi ujian |
| [Scratch — About](https://scratch.mit.edu/help/about/) | Pemrograman kreatif untuk cerita, game dan animasi | Mini challenge menyusun instruksi | Tanpa editor bebas, komunitas atau berbagi publik |
| [Code.org](https://code.org/) | Kurikulum digital dan ilmu komputer lintas jenjang | Aktivitas bertahap sesuai usia | Tanpa menyalin kurikulum atau mengembangkan engine besar |

Quizlet dan CodePolitan adalah referensi utama pengalaman belajar dan struktur katalog. Identitas visual LearnHub tetap orisinal. Aset eksternal hanya digunakan bila lisensi mengizinkan; dokumentasikan atribusinya.

## 11. Product Scope

**In scope P0:** akun, login/RBAC, onboarding sederhana, kelas/Learning World dinamis, modul/materi/lampiran, enrollment, latihan pilihan ganda, kuis dan riwayat, tugas dan penilaian, progres, feedback minat, Discovery Map, rekomendasi, admin CRUD dan laporan, validasi serta keamanan.

**Tambahan P0 [B]:** flashcard interaktif, matching reusable beserta CRUD, maskot sederhana orisinal, satu ilustrasi identitas per world, custom visual identity, micro-animation dasar, Discovery Starter opsional dan lifecycle akun lengkap.

**P1:** ordering, coding challenge terbatas, achievement sederhana, confetti, animasi lanjutan dan ekspor CSV. Tidak membuat engine game kompleks. P2 dan pengecualian di §28–29.

[U] Learning World merupakan unit kelas/course yang diikuti anak; tidak ada entitas course terpisah pada MVP. Setiap world berada dalam satu kategori dan memiliki beberapa modul. Jika dosen mengharuskan kelas berupa rombongan belajar dengan anggota, jadwal atau pengajar tertentu, tambahkan entitas class dan class membership pada desain berikutnya setelah verifikasi. Laporan minimum berupa tabel ringkasan dan filter di web; ekspor CSV merupakan P1 kecuali diwajibkan dosen.

## 12. Learning Worlds and Content Overview

[B] Enam modul, dua materi per modul, total sekitar 12 materi (empat per world). Satu lesson berfokus pada satu konsep utama. Durasi estimasi 5–10 menit tanpa timer. Berikut usulan [U] kurikulum inti; detail naskah, visual, soal dan tugas ditentukan pada Content Planning.

| World | Modul | Lesson 1 (konsep) | Lesson 2 (konsep) | Contoh aktivitas P0 |
|---|---|---|---|---|
| Coding Adventure | C1 — Cara komputer bekerja | C01 Instruksi komputer | C02 Algoritma sebagai urutan langkah | Flashcard instruksi; matching langkah dengan gambar |
| Coding Adventure | C2 — Logika dasar | C03 Variabel sebagai tempat menyimpan nilai | C04 Percabangan jika–maka | Matching nama dan nilai; pasangkan kondisi dengan aksi |
| English Adventure | E1 — Hello, world! | E01 Greetings | E02 Colors | Flashcard sapaan dan warna; matching gambar dan kata |
| English Adventure | E2 — My everyday world | E03 Animals | E04 Daily actions | Flashcard hewan; matching aktivitas dan kosakata |
| Little Scientist | S1 — Living things | S01 Bagian tumbuhan | S02 Habitat hewan | Matching bagian tumbuhan; flashcard habitat |
| Little Scientist | S2 — Explore nature | S03 Planet di tata surya | S04 Perubahan wujud benda | Flashcard planet; matching wujud dengan ilustrasi |

[U] Perulangan, angka, objek, kalimat sederhana yang lebih luas, lingkungan dan fenomena alam tetap menjadi backlog pengayaan; contoh sederhana boleh menjadi konteks, bukan konsep inti tambahan. Tidak diperlukan eksperimen fisik berisiko atau eksekusi kode bebas.

### 12.1 Struktur lesson wajib [B]

| Tahap | Tujuan dan pengalaman | Data / aturan minimum |
|---|---|---|
| 1. Let's Discover | Judul, pemantik rasa ingin tahu dan tujuan singkat | Material terbit |
| 2. Learn Something New | Penjelasan satu konsep dalam bahasa sederhana | Konten teks, ilustrasi bila relevan |
| 3. See How It Works | Contoh visual atau demonstrasi statis | Contoh dan alt text |
| 4. Let's Play | Flashcard atau matching yang sesuai konsep | Komponen reusable, data terkait lesson; tidak perlu game baru |
| 5. Quick Check | Minimal 2 soal practice dengan pembahasan langsung | Bank soal, tidak membuat nilai formal |
| 6. How Was It | Seru banget / cukup seru / belum tertarik atau lewati | Feedback sukarela, tidak dipengaruhi benar/salah |
| 7. Adventure Complete | Simpan completion dan tawarkan lanjut atau kembali | Backend menyimpan progres idempoten; pilihan bebas |

[U] Navigasi next/back dan indikator tujuh tahap; tidak ada ambang kelulusan maupun kewajiban memberi feedback. Completion dibuat saat Explorer menekan aksi selesai pada Adventure Complete setelah mencapai tahap akhir; boleh mencoba ulang aktivitas, dan hasil salah tidak mencegah lanjut. Jika feedback disimpan pada tahap 6 tetapi pengguna keluar sebelum tahap 7, feedback tetap sah sebagai refleksi pengalaman, bukan completion. Saat jaringan gagal, tampilkan retry; jangan mengklaim selesai sebelum server sukses. Tidak perlu menyimpan setiap langkah visual; continue membuka lesson terakhir, bukan posisi langkah yang persis.

### 12.2 Practice, kuis dan tugas

| Aspek | Quick Check / practice | Kuis formal | Assignment |
|---|---|---|---|
| Tujuan | Belajar dari kesalahan | Asesmen pemahaman | Penerapan sederhana |
| Feedback | Langsung per jawaban | Setelah submit | Setelah dinilai admin |
| Nilai formal | Tidak ada | 0–100, backend | 0–100, admin |
| Penyimpanan | Completion lesson terpisah; tidak membuat quiz attempt | Attempt, snapshot, jawaban, hasil | Submission dan histori penilaian |
| Akses | Dalam lesson atau tab practice | World, terpisah dari lesson | World, terpisah dari lesson |

[U] Seed: minimal dua practice per lesson (24), satu kuis 5 soal per world (15 soal khusus atau reuse yang sesuai BR-06), satu tugas per world (3). Setiap lesson menyediakan minimal satu aktivitas Let's Play; setiap world memiliki contoh flashcard dan matching (minimal satu masing-masing); satu template untuk setiap tipe. Discovery Starter menunjuk lesson pertama yang siap di setiap world (C01/E01/S01 pada seed) atau aktivitas singkat existing, bukan kurikulum tambahan. Konten lengkap dan jawaban akan dibuat di M1.

## 13. User Roles and Permissions

| Aksi / resource | Publik | Explorer | Admin/Educator |
|---|---|---|---|
| Landing/About, login, account setup | Ya | Ya | Ya |
| Katalog dan materi terbit | Tidak (selain teaser landing) | Baca | Baca, CRUD, publikasi |
| Enrollment, progres, feedback | Tidak | Milik sendiri | Baca untuk keperluan pengelolaan |
| Practice/quiz/challenge | Tidak | Kerjakan sendiri | CRUD konten, baca hasil |
| Tugas/submission | Tidak | Baca, kirim milik sendiri | CRUD tugas, lihat submission, beri nilai |
| Discovery Map/rekomendasi | Tidak | Milik sendiri | Tidak mengubah preferensi anak |
| Pengguna | Tidak | Edit nickname dan password sendiri | Buat, ubah, nonaktifkan, aktifkan kembali, reset akun, hapus sesuai kebijakan |
| Laporan admin | Tidak | Tidak | Ya |

[U] Satu akun memiliki satu role; Admin/Educator digabung untuk demo. Admin pertama dibuat secara aman melalui seeder/config tanpa password default publik. Akun Explorer hanya dibuat oleh admin dengan pendampingan orang tua/pengajar; halaman publik Account Setup menjelaskan cara meminta akun, tanpa self-registration. Role tidak dipilih bebas. Lifecycle §13.1 wajib. Jika kelak ada beberapa lembaga, perlu pemisahan data per lembaga; bukan scope MVP. Otorisasi diperiksa di server untuk setiap request dan kepemilikan resource, bukan hanya menyembunyikan menu.

### 13.1 Account lifecycle [B/U]

| Aksi | Actor dan precondition | Perilaku, data dan hasil |
|---|---|---|
| Account setup | Admin terotorisasi, permintaan pendamping telah diperiksa secara offline [U] | Buat username unik, nickname tidak harus unik, role Explorer, status aktif dan password sementara acak yang diberikan privat kepada pendamping; hash saja disimpan. Tidak ada email/verifikasi email atau akun parent. |
| Login pertama | Explorer dengan password sementara | Regenerasi session, hanya izinkan halaman ganti password/logout; wajib ganti password sebelum onboarding/dashboard. |
| Ganti password | Explorer/Admin pada akun sendiri | Verifikasi password sekarang (termasuk password sementara) dan konfirmasi password baru; aturan panjang minimal 12 karakter [U], izinkan passphrase/paste/password manager; invalidasi session lama dan login ulang. |
| Reset password | Admin memeriksa otorisasi pendamping di luar aplikasi | Generate password sementara baru, wajib ganti saat login; cabut semua session sebelumnya. Admin tidak bisa membaca password lama; tidak ada self-reset email. |
| Nonaktifkan | Admin terotorisasi | Ubah status; cabut semua session, blok login dan akses; data belajar tetap ada. |
| Aktifkan kembali | Admin setelah konfirmasi pendamping | Status aktif kembali; tidak memulihkan session lama. [U] wajib reset password sementara saat reaktivasi; data belajar tetap ada. |
| Hapus data | Admin setelah verifikasi permintaan pendamping dan konfirmasi eksplisit | Proses penghapusan akun dan rekam belajar/feedback/file terkait secara terkontrol (§18/27); tidak dapat diaktifkan kembali. Tidak menyimpan isi data yang telah diminta dihapus dalam audit. |

[U] Tidak menyediakan pengelolaan admin lain dari UI MVP; admin awal dibuat aman dan tidak dapat menonaktifkan/menghapus dirinya melalui Explorer User Management. Password sementara berlaku sampai diganti/reset/nonaktif [U]; batas masa berlaku dapat ditentukan saat desain teknis. Tidak mengirim password melalui log/URL; tampilkan hanya sekali saat dibuat/reset. Kebijakan produksi, verifikasi pendamping, dan retensi backup perlu review sebelum data nyata.

## 14. Functional Requirements

Setiap baris berisi ID, deskripsi, actor, prioritas, business rule (BR) dan acceptance criteria (AC). AC ringkas ditambah skenario Given–When–Then pada §17. E = Explorer, A = Admin/Educator, P = Publik, S = Sistem. Untuk seluruh aksi tulis berlaku validasi server, kontrol hak akses, persistensi database dan pesan gagal yang tidak membocorkan detail internal.

| ID | Requirement | Actor | Prioritas | Business rules | Acceptance criteria |
| --- | --- | --- | --- | --- | --- |
| FR-01 | Account setup: admin membuat akun Explorer dengan pendampingan | P/A | P0 | BR-01, BR-02, BR-18 | Username unik, nickname tidak wajib unik; tidak ada registrasi mandiri; password sementara tersimpan sebagai hash. |
| FR-02 | Login dan logout; hash password, session management | P/E/A/S | P0 | BR-01 | Kredensial valid masuk dashboard sesuai role; invalid ditolak; logout menutup akses. |
| FR-03 | Authorization, protected routes dan kontrol kepemilikan | E/A/S | P0 | BR-01, BR-02 | Explorer tidak dapat membuka URL admin atau data Explorer lain walau ID dimanipulasi. |
| FR-04 | Onboarding: perkenalan, nickname, minat awal opsional, pengantar world | E | P0 | BR-10 | Skip dapat melanjutkan; nickname valid dan status onboarding tetap setelah login ulang. |
| FR-05 | Katalog dan detail world serta modul | E | P0 | BR-03 | Hanya konten terbit tampil dari DB dalam urutan yang ditetapkan; empty state jelas. |
| FR-06 | Enrollment dan penyimpanan kelas yang diikuti | E | P0 | BR-04 | Mulai world membuat satu enrollment; request berulang tidak menambah duplikat. |
| FR-07 | Learning Page tujuh tahap, ilustrasi, lampiran | E | P0 | BR-03, BR-09, BR-19 | Lesson terbit mengikuti tujuh tahap; aktivitas dan lampiran berizin terbuka; draft ditolak. |
| FR-08 | Continue Learning, simpan materi terakhir dibuka | E/S | P0 | BR-04, BR-05 | Dashboard menampilkan materi terakhir yang masih tersedia setelah login ulang. |
| FR-09 | Adventure Complete, perhitungan progres dan histori | E/S | P0 | BR-05, BR-19 | Completion unik; denominator aktif berubah saat publish/archive, histori tetap tersimpan; world kosong bukan 0/0. |
| FR-10 | Quick Check/practice pilihan ganda dari bank soal | E | P0 | BR-06, BR-19 | Jawaban tervalidasi dan pembahasan langsung tanpa quiz attempt; snapshot kuis tidak terpengaruh. |
| FR-11 | Start/resume/submit kuis, snapshot dan grading server | E/S | P0 | BR-06, BR-07 | Snapshot sejak start; draft tersimpan; 3/5 benar = 60; skor palsu diabaikan; submit atomik. |
| FR-12 | Riwayat, resume, review jawaban dan retake kuis | E | P0 | BR-07 | Retake membuat attempt baru jika kuis valid; attempt in-progress termasuk kuis arsip dapat ditemukan melalui My Progress; histori stabil. |
| FR-13 | Daftar tugas dan instruksi | E | P0 | BR-03, BR-08 | Tugas world yang terbit dapat dibaca; status diturunkan dari submission milik pengguna. |
| FR-14 | Pengumpulan tugas teks atau file dan revisi versi | E | P0 | BR-08, BR-09 | Jawaban valid tersimpan; file invalid ditolak; versi dinilai terkunci sampai reopen; setiap resubmission mempertahankan versi lama. |
| FR-15 | Lihat nilai, feedback dan histori penilaian tugas | E | P0 | BR-02, BR-08 | Nilai aktif dan histori terlihat hanya pada pemilik/admin; saat reopen nilai lama tetap terlihat sebagai histori. |
| FR-16 | Dashboard Explorer dan My Progress | E | P0 | BR-05, BR-07, BR-08 | Jumlah selesai, persentase per world, riwayat kuis dan tugas sesuai DB; pengguna baru memiliki empty state. |
| FR-17 | Feedback minat pada How Was It, skip, edit dan hapus | E | P0 | BR-10, BR-19 | Skip tidak menambah sinyal; edit mengganti state; hapus menghilangkan nilai lama dari peta dan rekomendasi. |
| FR-18 | Kelola preferensi langsung, hapus sinyal dan Personal Discovery Map | E | P0 | BR-10, BR-12, BR-20 | Status eksplorasi, progres dan feedback terpisah; preferensi/feedback dapat dihapus sendiri; tidak ada label bakat. |
| FR-19 | Rekomendasi aktivitas berikutnya | E/S | P0 | BR-11 | Maksimal 3 saran valid dan alasan; nilai tidak mengubah saran; kasus §23.3 lulus. |
| FR-20 | Profil pribadi terbatas | E | P0 | BR-01, BR-02 | Nickname valid diperbarui; role dan status tidak dapat diubah sendiri. |
| FR-21 | Dashboard admin | A | P0 | BR-02, BR-14 | Jumlah akun aktif, world terbit, submission menunggu nilai sesuai DB dan link ke pengelolaan. |
| FR-22 | CRUD pengguna, reset, nonaktifkan, aktifkan kembali dan hapus data | A | P0 | BR-01, BR-13, BR-18 | Status dan session konsisten; reset/reaktivasi mewajibkan ganti password; penghapusan terotorisasi tidak orphan. |
| FR-23 | CRUD kategori pembelajaran | A | P0 | BR-03, BR-13 | Kategori valid dapat dibuat, diubah, dibaca, dihapus jika tak terkait; parent berelasi tidak orphan. |
| FR-24 | CRUD learning world/kelas, publish/archive | A | P0 | BR-03, BR-13 | World baru muncul di katalog setelah publish; draft/arsip tidak muncul; relasi valid. |
| FR-25 | CRUD modul dan urutannya | A | P0 | BR-03, BR-13 | Modul tersimpan pada world valid; urutan duplikat ditolak; status publikasi berlaku. |
| FR-26 | CRUD materi tujuh tahap, ilustrasi dan upload lampiran | A | P0 | BR-03, BR-09, BR-13, BR-19 | Draft dapat disimpan; publikasi lesson memerlukan konten, aktivitas dan minimal dua soal Quick Check valid; file invalid ditolak. |
| FR-27 | CRUD bank soal dan opsi jawaban | A | P0 | BR-06, BR-13 | Soal dan opsi valid tersimpan; lebih dari satu atau nol jawaban benar ditolak saat publish. |
| FR-28 | CRUD kuis dan pemilihan soal | A | P0 | BR-06, BR-07, BR-13 | Kuis valid terbit dan dapat dikerjakan; kuis kosong tidak terbit; histori attempt tetap utuh. |
| FR-29 | CRUD tugas dan instruksi | A | P0 | BR-03, BR-08, BR-13 | Tugas valid terkait world dan muncul saat terbit; tugas bereferensi diarsip alih-alih menghapus hasil. |
| FR-30 | Kelola submission, grading dan reopen dengan histori versi | A | P0 | BR-08 | Nilai 0–100; reopen membuka revisi baru; penilaian dan jawaban lama dipertahankan. |
| FR-31 | Laporan pembelajaran | A | P0 | BR-14 | Filter world/periode menghasilkan total sesuai DB; tanpa data tampil empty state; tidak ada ranking minat. |
| FR-32 | Search, filter, pagination dan validasi daftar admin | A | P0 | BR-13, BR-14 | Pencarian/filters bekerja bersama pagination; input invalid diberi pesan; list tidak mengambil seluruh data. |
| FR-33 | Flashcard interaktif dan CRUD kartu | E/A | P0 | BR-03, BR-15 | Admin menambah kartu; Explorer flip via klik/tap/keyboard; data dari DB, fallback reduced-motion. |
| FR-34 | Matching reusable | E/A | P0 | BR-15 | Pasangan dari DB, klik/tap/keyboard; server memvalidasi hasil dan menyimpan attempt tanpa nilai formal. |
| FR-35 | Ordering challenge reusable | E/A | P1 | BR-15 | Admin mengatur urutan; Explorer menyusun via tombol atau drag; hasil dan attempt tervalidasi. |
| FR-36 | Coding mini-game instruksi karakter | E/A | P1 | BR-15 | Instruksi allowlist menggerakkan karakter pada grid terbatas; tidak menjalankan kode bebas; hasil tersimpan. |
| FR-37 | CRUD challenge dan publikasi | A | P0 | BR-03, BR-13, BR-15 | Matching wajib; ordering/grid P1 saja; payload invalid ditolak; arsip menjaga histori. |
| FR-38 | Achievement sederhana | E/S | P1 | BR-16 | Badge penyelesaian diberikan berdasarkan progres aktual tanpa ranking/streak penalty. |
| FR-39 | Custom visual identity, maskot orisinal, ilustrasi per world dan micro-animation dasar | E/P | P0 | BR-16, BR-21 | Empat halaman inti memenuhi §21; satu maskot dan ilustrasi berbeda tiap world; reduced-motion/fallback. |
| FR-40 | Ekspor laporan CSV | A | P1 | BR-02, BR-14 | Ekspor mengikuti filter dan akses admin; pengguna biasa ditolak. |
| FR-41 | Ganti password pertama/mandiri dan cabut session | E/A/S | P0 | BR-18 | Dashboard terkunci sebelum perubahan pertama; password lama/session lama tidak berlaku setelah perubahan. |
| FR-42 | Discovery Starter opsional | E/S | P0 | BR-20 | Pengguna baru melihat maksimal satu kegiatan existing per world yang tersedia; skip langsung membuka katalog/dashboard tanpa minat palsu. |
| FR-43 | Advanced visual effects (confetti, floating, scroll reveal) | E/P | P1 | BR-16, BR-21 | Efek ringan, nonblocking, tidak dijalankan pada reduced-motion. |

## 15. Non-Functional Requirements

Target [U] untuk demo lokal/staging dengan data sintetis, bukan SLA produksi.

| ID | Area | Kebutuhan dan acceptance criteria |
|---|---|---|
| NFR-01 | Performance | Pada dataset demo (100 akun, 12 materi, 1000 attempt/progress gabungan) dan 5 pengguna simulasi, p95 respons halaman inti ≤2 detik, selain transfer lampiran, dalam uji 30 request per alur; catat perangkat dan jaringan. |
| NFR-02 | Usability | 3 evaluator dewasa dapat login, menemukan world, menyelesaikan materi dan menemukan progres tanpa instruksi tambahan setelah onboarding; catat hambatan. |
| NFR-03 | Accessibility | Semua aksi P0 dapat memakai keyboard; focus terlihat, label form dan alt text tersedia; rasio kontras teks normal ≥4,5:1 dan teks besar ≥3:1; tidak mengandalkan warna saja. |
| NFR-04 | Security | Seluruh kasus unauthorized, CSRF, input berbahaya, upload invalid pada test suite ditolak; password tidak tersimpan plaintext; session ID diperbarui setelah login. |
| NFR-05 | Privacy | Tidak ada field alamat/telepon anak, profil/chat publik, tracker atau iklan pihak ketiga; data demo 100% sintetis. |
| NFR-06 | Reliability | Reload/relogin mempertahankan draft quiz, snapshot, completion dan histori nilai yang berhasil disimpan; transaksi gagal tidak menghasilkan data parsial. |
| NFR-07 | Maintainability | Controller tipis, model/service terpisah, nama konsisten, migrations/seeders dan panduan setup terdokumentasi; review minimal satu anggota lain bila tim tersedia. |
| NFR-08 | Scalability | Admin dapat menambah world/modul/soal tanpa perubahan kode; laporan/list admin memiliki pagination 20 baris default [U]. |
| NFR-09 | Responsive | Uji viewport 360, 768, 1280 px; alur P0 tidak memiliki horizontal overflow halaman; tabel lebar boleh scroll pada kontainernya. |
| NFR-10 | Browser compatibility | Uji Safari dan Chrome versi tersedia di perangkat demo; uji browser mobile atau emulasi dan catat hasil. |
| NFR-11 | Data integrity | FK, unique constraint, transaksi, snapshot, versi submission, arsip dan penghapusan terkontrol mencegah orphan/duplikasi dan resurfacing feedback yang dihapus. |
| NFR-12 | Error handling | Uji 403/404/422 atau respons form ekuivalen dan 500; pesan aman, retry sesuai konteks, detail teknis hanya pada log server tanpa data sensitif. |
| NFR-13 | Reduced motion | Saat prefers-reduced-motion aktif, animasi nonesensial dimatikan; aktivitas tetap dapat diselesaikan. |
| NFR-14 | Visual consistency | Seluruh empat halaman inti memenuhi checklist §21; satu maskot orisinal, tiga ilustrasi world awal, token warna/typography, komponen konsisten dan animasi dasar diuji pada viewport NFR-09. |

## 16. User Stories

ID US ditautkan ke FR dan skenario AC di §17. Format sesuai brief, dengan manfaat pengguna dijelaskan dalam kalimat sederhana.

| ID | Prioritas | User story | FR | AC |
| --- | --- | --- | --- | --- |
| US-01 | P0 | As an Admin/Educator, I want to create, reset, deactivate, reactivate and delete an accompanied Explorer account, so that learning data stays appropriately managed. | FR-01, FR-22 | AC-01, AC-02, AC-04, AC-39, AC-41 |
| US-02 | P0 | As an Explorer, I want to log in, change my password and log out safely, so that my learning data stays private. | FR-02, FR-03, FR-20, FR-41 | AC-02, AC-03, AC-05, AC-40 |
| US-03 | P0 | As a Explorer, I want to skip or choose initial interests during onboarding, so that I can explore at my own pace. | FR-04 | AC-06 |
| US-04 | P0 | As a Explorer, I want to browse worlds, enroll and read published materials, so that I can choose what to learn. | FR-05, FR-06, FR-07 | AC-07, AC-08, AC-09 |
| US-05 | P0 | As an Explorer, I want to resume and complete a seven-stage lesson, so that I can see where I left off. | FR-07–09, FR-16 | AC-10, AC-11, AC-44, AC-45 |
| US-06 | P0 | As a Explorer, I want to practice with immediate explanations, so that I can learn from mistakes without a grade. | FR-10 | AC-12, AC-51 |
| US-07 | P0 | As an Explorer, I want to resume, submit and repeat a quiz, so that I can review stable results after interruptions or edits. | FR-11, FR-12 | AC-13–15, AC-42, AC-43 |
| US-08 | P0 | As a Explorer, I want to submit a task and see educator feedback, so that I can improve my work. | FR-13, FR-14, FR-15 | AC-16, AC-17, AC-18 |
| US-09 | P0 | As an Explorer, I want to skip, change or delete interest feedback and preferences, so that I remain in control of my interests. | FR-17, FR-18 | AC-19, AC-20, AC-46 |
| US-10 | P0 | As a Explorer, I want to see my discovery map and suggested activities, so that I can decide what to explore next. | FR-18, FR-19 | AC-20, AC-21, AC-22 |
| US-11 | P0 | As a Admin/Educator, I want to view the dashboard and search/filter lists, so that I can manage learning efficiently. | FR-21, FR-32 | AC-23, AC-24 |
| US-12 | P0 | As a Admin/Educator, I want to manage categories, classes, modules and materials, so that published content is available to learners. | FR-23, FR-24, FR-25, FR-26 | AC-25, AC-26, AC-27 |
| US-13 | P0 | As a Admin/Educator, I want to manage questions, quizzes and assignments, so that learners can complete structured assessments. | FR-27, FR-28, FR-29 | AC-28, AC-29, AC-42, AC-51 |
| US-14 | P0 | As an Admin/Educator, I want to grade or reopen submissions without overwriting earlier reviews and view reports, so that I can monitor learning fairly. | FR-30, FR-31 | AC-18, AC-30, AC-47 |
| US-15 | P0 | As an Explorer, I want to use flashcards and matching activities, so that I can practice concepts interactively. | FR-33, FR-34 | AC-31, AC-32 |
| US-16 | P1 | As an Explorer, I want to solve ordering/coding challenges and see completion achievements, so that I can explore basic logic without pressure. | FR-35, FR-36, FR-38, FR-43 | AC-33, AC-34, AC-48 |
| US-17 | P0 | As an Admin/Educator, I want to manage reusable matching and flashcard content, so that lessons remain editable without code changes. | FR-33, FR-37 | AC-31, AC-35 |
| US-18 | P0 | As a new Explorer, I want to try or skip a short activity from each world, so that I can explore without being assigned an interest. | FR-42 | AC-21, AC-49 |
| US-19 | P0 | As an Explorer, I want a consistent illustrated interface, so that I can navigate confidently. | FR-39 | AC-50 |
| US-20 | P1 | As an Admin/Educator, I want to export filtered reports, so that I can review results offline. | FR-40 | AC-36 |

## 17. Acceptance Criteria

Skenario berikut merupakan kriteria pengujian lintas fitur; seluruh FR juga memiliki AC masing-masing di §14. Skor, data akun dan lampiran pengujian bersifat sintetis.

| ID | Prioritas | Given | When | Then |
| --- | --- | --- | --- | --- |
| AC-01 | P0 | Admin masuk dan permintaan pendamping diperiksa | Admin membuat username unik, nickname dan password sementara | Akun Explorer aktif tersimpan dengan hash dan flag wajib ganti; tidak diminta email/telepon/alamat anak. |
| AC-02 | P0 | Username sudah ada atau kredensial salah | Pengguna mengirim form | Pesan aman tampil, akun/session baru tidak tercipta, DB tidak berubah. |
| AC-03 | P0 | Explorer login | Membuka URL admin atau meminta ID milik Explorer lain | 403/404; tidak ada data bocor atau mutasi. |
| AC-04 | P0 | Akun Explorer aktif dan login | Admin menonaktifkan akun | Request protected selanjutnya ditolak; akun tidak dapat login lagi. |
| AC-05 | P0 | Explorer sedang login | Mengubah nickname valid lalu logout | Nickname tersimpan, protected route sesudah logout tidak dapat diakses. |
| AC-06 | P0 | Explorer baru | Melewati minat awal dan menyelesaikan onboarding | Dashboard terbuka dan status onboarding tersimpan tanpa preferensi palsu. |
| AC-07 | P0 | Ada world terbit dan draft | Explorer membuka katalog dan world | Hanya world terbit dan materi valid terlihat dari DB; draft tidak dapat diakses langsung. |
| AC-08 | P0 | Belum enrolled | Explorer memilih mulai dua kali | Tepat satu enrollment tersimpan; daftar kelas menunjukkan world tersebut. |
| AC-09 | P0 | Materi publikasi memiliki PDF valid atau belum ada materi | Explorer membuka detail | PDF dapat diakses dengan otorisasi; world kosong menunjukkan pesan yang tepat. |
| AC-10 | P0 | Explorer membuka materi belum selesai | Keluar dan login lagi | Continue Learning menunjuk materi terakhir yang tersedia. |
| AC-11 | P0 | World memiliki 4 materi terbit | Explorer menyelesaikan 1 materi dua kali lalu reload | Satu completion dan 25% progres tetap tersimpan. |
| AC-12 | P0 | Soal practice terbit | Explorer memilih jawaban benar atau salah | Pembahasan langsung tampil, quiz attempt tidak tercipta. |
| AC-13 | P0 | Kuis 5 soal, 3 jawaban benar | Explorer submit dengan nilai palsu pada request | Backend menyimpan nilai 60, attempt/answers konsisten, nilai palsu diabaikan. |
| AC-14 | P0 | Attempt sudah disubmit | Request submit diulang lalu pengguna retake | Attempt lama tidak diduplikasi; retake menciptakan attempt berbeda. |
| AC-15 | P0 | Ada attempt lama dan soal diedit admin | Explorer membuka riwayat | Skor serta pembahasan historis sesuai snapshot awal. |
| AC-16 | P0 | Tugas terbit dan belum dikumpulkan | Explorer kirim jawaban teks atau file valid | Satu submission induk dan versi jawaban tersimpan; status terkirim; revisi sebelum dinilai tidak menghapus versi terdahulu. |
| AC-17 | P0 | Form upload tersedia | Explorer mengirim tipe/ukuran tidak valid atau jawaban kosong | Validasi menolak tanpa membuat submission invalid atau file dapat dieksekusi. |
| AC-18 | P0 | Submission terkirim | Admin memberi nilai valid dan feedback; Explorer mencoba revisi | Status dinilai, feedback terlihat pada pemilik; revisi ditolak sampai admin reopen; nilai invalid ditolak. |
| AC-19 | P0 | Materi selesai tanpa feedback | Explorer melewati feedback | Tidak ada record minat negatif; progres tetap selesai. |
| AC-20 | P0 | Explorer memilih Coding lalu mengganti preferensi | Membuka map setelah perubahan | Preferensi terbaru tampil, progres dan nilai terpisah, semua world masih dapat dibuka. |
| AC-21 | P0 | Pengguna baru, tiga world terbit | Dashboard dibuka | Satu aktivitas valid per world dengan alasan eksplorasi; tidak ada label bakat. |
| AC-22 | P0 | Feedback positif/negatif, beberapa bidang, atau semua selesai | Rekomendasi dihitung ulang setelah perubahan nilai dan preferensi | Semua skenario §23.3 lulus; perubahan skor saja tidak berpengaruh; jika kosong tersedia CTA katalog. |
| AC-23 | P0 | DB berisi fixture pengguna, world, submission | Admin membuka dashboard | KPI sama dengan hitungan DB; tautan navigasi menuju resource terkait. |
| AC-24 | P0 | Daftar admin berisi 25 record | Admin mencari, filter dan pindah halaman | Hasil cocok dengan query dan pagination; tidak ada data tampil pada pencarian tanpa hasil. |
| AC-25 | P0 | Admin membuat kategori, world, modul dan materi valid | Menyimpan draft lalu publish berurutan | Konten tampil di Explorer tanpa perubahan kode; data tetap setelah reload. |
| AC-26 | P0 | Parent memiliki referensi historis atau child | Admin mencoba hapus atau arsip | Orphan tidak terbentuk; operasi ditolak atau diarsip sesuai BR-13. |
| AC-27 | P0 | Admin mengisi field wajib kosong atau upload rusak | Submit form | Kesalahan field tampil, tidak ada perubahan data parsial; file invalid ditolak. |
| AC-28 | P0 | Soal tidak memiliki satu opsi benar atau kuis kosong | Admin mencoba publish | Publikasi ditolak hingga data valid. |
| AC-29 | P0 | Bank soal dan tugas valid | Admin membuat, membaca, mengubah dan menghapus/arsip | Perubahan tersimpan sesuai aturan riwayat dan terlihat hanya jika terbit. |
| AC-30 | P0 | Fixture laporan berisi beberapa world/periode | Admin filter world dan tanggal | Total dan denominators sesuai DB; filter kosong menghasilkan empty state. |
| AC-31 | P0 | Admin mengelola flashcard terbit valid | Explorer klik/tap/Enter | Sisi kartu berubah; data dari DB, reduced-motion tidak menghilangkan fungsi. |
| AC-32 | P0 | Matching telah dipublikasi | Explorer memilih pasangan via klik/tap/keyboard | Feedback dan hasil tervalidasi backend, attempt tersimpan, bukan nilai formal. |
| AC-33 | P1 | Grid challenge tersedia | Explorer memilih instruksi yang valid/invalid | Karakter mengikuti instruksi valid; invalid ditolak; tidak ada eksekusi kode bebas. |
| AC-34 | P1 | Explorer menyelesaikan aktivitas dengan P1 aktif | Membuka dashboard dan mengaktifkan reduced-motion | Achievement sesuai completion; confetti/efek lanjutan singkat jika diaktifkan dan dimatikan saat reduced-motion; tidak ada ranking/streak. |
| AC-35 | P0 | Admin memiliki matching draft | Admin membuat, mengubah, publish dan arsip | Matching valid dapat dipakai; payload invalid ditolak; histori tetap utuh; tipe P1 belum tersedia jika tidak diimplementasikan. |
| AC-36 | P1 | Admin menerapkan filter laporan | Admin ekspor CSV dan Explorer mencoba URL yang sama | CSV sesuai filter; akses Explorer ditolak. |
| AC-37 | P0 | Server gagal saat menyimpan attempt atau submission | Explorer mengirim data valid | Rollback mencegah data parsial; pesan aman dan opsi retry tampil. |
| AC-38 | P0 | Request mutasi tanpa token CSRF atau dengan field role/skor tidak diizinkan | Server menerima request | Ditolak atau field diabaikan sesuai validasi; tidak ada eskalasi atau perubahan ilegal. |
| AC-39 | P0 | Permintaan penghapusan data sintetis terotorisasi | Admin mengonfirmasi penghapusan | Akun/session tidak dapat diakses; data pribadi, belajar, interest dan file terkait dihapus, agregat anonim nonidentifiable boleh tersisa; tidak ada orphan. |
| AC-40 | P0 | Akun baru/reset memiliki flag wajib ganti | Login lalu coba buka dashboard; ganti password dengan konfirmasi valid | Hanya password change/logout diizinkan sebelum ganti; login ulang dengan password baru berhasil; password dan session lama tidak berlaku. |
| AC-41 | P0 | Explorer nonaktif dengan data belajar | Admin reaktivasi, reset, kemudian Explorer login dan ganti password | Session lama tetap ditolak; data belajar kembali tersedia; reset invalid/tanpa otorisasi ditolak. |
| AC-42 | P0 | Attempt in-progress telah memiliki snapshot soal | Admin edit soal/opsi, urutan, atau arsip kuis | Attempt lama tetap dapat resume/submit dengan snapshot; attempt baru hanya memakai versi terbit valid; nilai dan review stabil. |
| AC-43 | P0 | Attempt memiliki jawaban draft yang telah dikonfirmasi server | Browser ditutup, login ulang dan buka kuis | Attempt yang sama dilanjutkan dengan draft tersimpan; perubahan yang belum terkonfirmasi mungkin perlu diulang; tidak membuat attempt kedua. |
| AC-44 | P0 | World berisi 4 lesson terbit, 2 selesai | Admin tambah 1 terbit, arsip 1 yang selesai, lalu terbitkan kembali | Progres 2/5, lalu 1/4, lalu 2/5; histori completion lama tetap ada; world tanpa materi tampil belum ada materi tanpa rekomendasi. |
| AC-45 | P0 | Lesson terbit memiliki tujuh tahap dan Quick Check | Explorer menjawab salah, skip feedback, mencapai Adventure Complete dan klik selesai | Pembahasan practice langsung, tidak ada attempt formal, completion tersimpan sekali; nilai salah tidak menghalangi selesai. |
| AC-46 | P0 | Ada preferensi langsung dan beberapa feedback lama | Explorer mengubah lalu menghapus preferensi/feedback satu per satu atau semua sinyal world | Peta dan rekomendasi menghitung ulang dari sinyal yang masih ada; nilai event yang dihapus tidak muncul kembali; bila semua dihapus status netral dan histori belajar tidak berubah. |
| AC-47 | P0 | Submission sudah dinilai | Admin reopen, Explorer kirim revisi, admin menilai ulang | Versi lama dan nilainya tetap bisa dilihat pemilik/admin; versi baru berstatus terkirim lalu dinilai; laporan hanya memakai versi aktif. |
| AC-48 | P1 | Ordering tersedia sebagai P1 | Explorer menyusun item melalui tombol/drag | Urutan dinilai backend; attempt tersimpan; fungsi setara keyboard. |
| AC-49 | P0 | Explorer baru, satu world kosong dan dua memiliki lesson | Buka Starter, pilih satu atau lewati | Hanya aktivitas existing yang valid muncul; tidak ada duplikasi konten/enrollment; skip tidak menyimpan sinyal; katalog tetap bebas. |
| AC-50 | P0 | Empat halaman inti tersedia pada desktop/mobile | Evaluator membuka halaman dan mengaktifkan reduced-motion | Checklist §21 terpenuhi, maskot orisinal dan tiga ilustrasi tersedia, token konsisten, animasi dasar memiliki fallback; tidak ada overflow. |
| AC-51 | P0 | Soal bank sudah dipakai practice dan snapshot kuis | Admin mengedit opsi; practice baru dibuka dan attempt lama disubmit | Practice memakai soal terbit terkini; attempt lama memakai snapshot; tidak ada nilai quiz dari practice. |

## 18. Business Rules

| ID | Aturan |
|---|---|
| BR-01 | Role ditetapkan server/admin; Explorer tidak self-register. Username unik, nickname boleh sama, password di-hash, status dan flag wajib ganti diperiksa setiap akses terlindungi. Lifecycle BR-18. |
| BR-02 | Explorer hanya dapat membaca/mengubah data miliknya; admin mengelola data sesuai mandat. Tidak ada profil publik. |
| BR-03 | Kategori → world/course → modul → materi. World/modul/materi memiliki status draft/published/archived; Explorer hanya melihat rantai publikasi aktif. Urutan modul/materi unik per parent [U]. |
| BR-04 | Enrollment unik per Explorer/world; membuka katalog tidak otomatis dianggap selesai. Tombol mulai mendaftarkan anak, dan pengulangan request tidak menduplikasi data. |
| BR-05 | Completion unik per Explorer/materi. Progres aktif = materi selesai dalam rantai published dibagi semua materi dalam rantai published ×100. Publish baru menaikkan denominator tanpa membatalkan histori; arsip mengeluarkan materi dari numerator/denominator; republish ID sama memulihkan completion. Bila isi berubah substantif, buat lesson baru ber-ID baru [U]. World tanpa materi: tampil belum ada materi, tanpa persen/CTA mulai; histori tetap dapat diakses. Continue Learning mencari lesson terakhir yang masih terbit, atau alternatif lesson valid. |
| BR-06 | Satu bank soal reusable; practice memilih soal berlabel practice terkait materi, quiz menggunakan pivot soal terbit dan snapshot. Soal boleh dipakai keduanya [U]; sebaiknya pilih variasi soal formal agar tidak sekadar menghafal. Practice memberi pembahasan langsung tanpa quiz attempt/nilai formal. Quiz memiliki minimal satu soal valid, satu jawaban benar per soal, bobot sama, tanpa timer wajib. Soal draft/arsip tidak dapat ditambahkan ke attempt baru; kuis dengan daftar soal tidak valid diblokir sampai admin memperbaiki. |
| BR-07 | Start quiz atomik membuat satu attempt in-progress per user/quiz dan snapshot lengkap (urutan, teks, opsi, kunci, pembahasan) sejak start. Edit/arsip soal atau kuis tidak mengubah attempt lama. [U] Attempt in-progress yang sah tetap dapat resume/submit meskipun kuis diarsip, melalui My Progress/riwayat attempt, kecuali akun dinonaktifkan/dihapus. Retake dari attempt historis hanya tersedia bila kuis masih terbit dan valid. Autosave per perubahan jawaban dengan konfirmasi server; setelah browser ditutup login ulang membuka attempt sama; jawaban belum terkonfirmasi dapat hilang. Submit mengunci attempt, jawaban kosong salah, nilai dihitung backend dengan pembulatan dua desimal [U]; submit ulang idempoten, retake hanya setelah submit dan memakai snapshot terbaru yang valid. Kunci/pembahasan tidak dikirim melalui endpoint attempt sebelum submit; practice terpisah. Bila soal yang sama dipakai practice, pembahasan dapat diketahui dari practice; kuis MVP bersifat formatif, bukan ujian berisiko tinggi. |
| BR-08 | Satu submission induk per Explorer/tugas [U], dengan versi jawaban dan catatan penilaian append-only. Sebelum dinilai boleh revisi sebagai versi baru; dinilai mengunci versi aktif. Reopen oleh admin wajib alasan, mencatat waktu dan membuka versi revisi; nilai lama tetap terlihat sebagai histori, bukan nilai aktif. Sebelum resubmit status reopened; setelah kirim status terkirim/menunggu nilai; grading baru 0–100 dan feedback menjadi aktif. Reopen ulang hanya jika sudah dinilai; perubahan nilai menggunakan revisi penilaian dengan alasan, bukan overwrite. Laporan menghitung satu submission dan nilai aktif saja, histori terpisah. |
| BR-09 | Upload hanya tipe dan ukuran yang diizinkan; berkas private, akses via controller berotorisasi, nama acak, tidak executable. |
| BR-10 | Feedback opsional; skip tidak membuat sinyal negatif maupun menghapus feedback lama. Satu feedback efektif per Explorer/materi dan preferensi langsung per Explorer/world. Edit mengganti nilai efektif; delete menghapus seluruh nilai lama untuk target yang dipilih agar tidak resurfacing. Pilihan hapus semua sinyal world menghapus preferensi dan seluruh feedback world. Tidak menghapus completion atau hasil asesmen; hitung ulang rekomendasi §23. |
| BR-11 | Rekomendasi memakai aturan §23; tidak memakai skor kuis, durasi, usia sebagai proksi minat, tidak mengunci world dan tidak memberi label bakat. |
| BR-12 | Discovery Map menunjukkan world belum dicoba/sudah dijelajahi, feedback terakhir dan progres secara terpisah; tidak menampilkan ranking bakat atau perbandingan anak. |
| BR-13 | Hapus konten hanya bila tidak direferensikan; arsipkan bila memiliki histori. Penghapusan akun/data belajar terotorisasi dan terkonfirmasi: cabut session, hapus data anak termasuk feedback, attempt, progress, submission versions dan file; gunakan transaksi DB dan proses pembersihan file yang dapat diulang. Agregat anonim tidak dapat ditautkan boleh tersisa [U]. Audit hanya tindakan minimal tanpa identitas/isi yang dihapus. Kebijakan backup/retensi §27 perlu approval. |
| BR-14 | Laporan mengambil data aktual; filter world dan periode, tanggal disimpan konsisten [U: UTC, tampil WIB], hasil kosong jelas; submission dihitung satu kali dan nilai aktif dipakai, attempt in-progress tidak masuk statistik nilai; tidak membuat ranking minat. |
| BR-15 | Flashcard/matching P0 dan ordering/grid P1 memakai tipe/payload allowlist dan satu renderer per tipe. Matching punya pasangan unik (2–6 pasang [U]), klik/tap/keyboard, tanpa drag wajib, hasil divalidasi server dan disimpan dengan ringkasan konfigurasi saat attempt. Perubahan konten saat aktivitas berjalan: tolak hasil untuk versi berbeda dan tawarkan muat ulang; tidak mengubah histori. Tidak ada eksekusi kode bebas; skor challenge bukan nilai/minat formal. |
| BR-16 | Maskot, ilustrasi dan micro-animation dasar P0; achievement, confetti dan efek lanjutan P1. Tanpa streak penalty, leaderboard, timer menekan, autoplay atau hadiah acak; reduced-motion dan akses keyboard selalu didukung. |
| BR-17 | Data awal berasal dari seeder MySQL; data produksi/demo utama tidak dipalsukan dengan array hardcoded di view. Semua perubahan signifikan memberi feedback sukses/gagal. |
| BR-18 | Akun mengikuti §13.1: admin verifikasi pendamping offline, password sementara acak dan hash, first login terbatas sampai password baru, ganti/reset/nonaktif/reaktivasi mencabut semua session (versi session atau mekanisme setara [U]); nonaktif dapat diaktifkan dengan reset, penghapusan tidak dapat diurungkan. |
| BR-19 | Lesson published harus memiliki tujuh tahap, satu konsep inti, minimal satu flashcard atau matching valid serta dua soal Quick Check valid; completion hanya saat aksi Adventure Complete diterima backend, bukan skor/timer/feedback. Pengarsipan aktivitas yang membuat lesson invalid harus ditolak atau lesson diarsip terkontrol. |
| BR-20 | Starter hanya shortcut ke lesson/aktivitas terbit existing; pengguna baru tanpa completion dapat memilih atau melewati; tidak membuat preferensi otomatis. Setelah skip, tidak dipaksa tampil lagi; katalog tetap dapat dipilih. |
| BR-21 | Empat halaman inti memakai standar visual §21; maskot/ilustrasi orisinal dan alt text; CSS/JS ringan, no game engine atau UI kit tambahan wajib. |

## 19. User Journey and User Flow

**Explorer:** login dengan akun yang didampingi → ganti password pertama jika diwajibkan → onboarding → dashboard / Discovery Starter opsional → pilih world dan enroll → tujuh tahap lesson → completion dan rekomendasi → bebas pilih world. Kuis formal dan tugas berada pada jalur terpisah.

```mermaid
flowchart TD
    A[Login Explorer] --> B{Wajib ganti password?}
    B -- Ya --> C[Ganti password dan login ulang]
    C --> A
    B -- Tidak --> D{Onboarding selesai?}
    D -- Belum --> E[Onboarding dan minat opsional]
    E --> F[Dashboard]
    D -- Sudah --> F
    F --> G{Discovery Starter opsional}
    G -- Pilih --> H[World dan lesson existing]
    G -- Lewati --> I[Explore Worlds]
    I --> H
    H --> J[Let's Discover / Learn Something New / See How It Works]
    J --> K[Let's Play / Quick Check]
    K --> L{How Was It opsional}
    L -- Isi --> M[Simpan feedback]
    L -- Skip --> N[Adventure Complete]
    M --> N
    N --> O[Simpan progres lalu Discovery Map / saran]
    O --> I
    H --> P[Kuis formal atau assignment terpisah]
    P --> Q[Hasil atau feedback pengajar]
    Q --> F
```

**Admin:** login → dashboard → buat kategori dan world → modul dan materi/lampiran → soal dan kuis/tugas → validasi dan publish → Explorer belajar → admin menilai tugas → lihat laporan. Draft kosong ditampilkan dengan CTA tambah konten; error validasi mempertahankan input yang aman.

```mermaid
flowchart TD
    A[Login Admin] --> B[Dashboard]
    B --> C[Kelola world dan modul]
    C --> D[Materi dan asesmen draft]
    D --> E{Valid untuk publikasi?}
    E -- Tidak --> D
    E -- Ya --> F[Publish]
    F --> G[Explorer belajar]
    G --> H[Submission dan hasil kuis]
    H --> I[Penilaian dan laporan]
    B --> J[Kelola pengguna]
```

## 20. Page Inventory

[U] Gunakan shared layout per role dan gabungkan layar sebagai tab/section jika sesuai. Daftar mencakup semua halaman yang diminta; route berikut konseptual, bukan implementasi. P1 layar dapat tidak ditampilkan saat belum tersedia.

| Halaman | Role | Tujuan, isi dan interaksi | Data | Prioritas |
| --- | --- | --- | --- | --- |
| Landing | Publik | Hero, world teaser, cara belajar, CTA masuk | Konten publik, tanpa data anak | P0 |
| About LearnHub | Publik | Tujuan, batas rekomendasi, privasi; bisa section landing | Konten statis | P0 |
| Login | Publik | Form, validasi dan redirect role | Auth/session | P0 |
| Account Setup | Publik/Admin | Instruksi pendamping; admin buat akun dan serahkan password sementara privat | Users/roles | P0 |
| Onboarding | Explorer | Nickname, maskot, perkenalan, minat opsional dan skip setelah ganti password pertama | Users, interest events, worlds | P0 |
| Explorer Dashboard | Explorer | Continue Learning, kartu ilustratif, Discovery Starter opsional, saran dan empty state | Enrollment, progress, recommendation, users | P0 |
| Explore Worlds | Explorer | Katalog, pencarian sederhana, filter kategori, buka detail | Categories, worlds | P0 |
| World Detail | Explorer | Deskripsi, progress, daftar modul, mulai atau lanjut | Worlds, modules, enrollment | P0 |
| Module Detail | Explorer | Tujuan dan daftar materi; gabung accordion world detail | Modules, materials, progress | P0 |
| Learning Page | Explorer | Tujuh tahap, ilustrasi, lampiran, flashcard/matching, Quick Check, feedback opsional dan simpan completion | Materials, flashcards, challenges, questions, progress, interest events | P0 |
| Flashcards | Explorer | Flip dan navigasi klik/tap/keyboard; tab Let's Play | Flashcards | P0 |
| Practice | Explorer | Soal pilihan ganda, feedback langsung; tab learning | Questions, options | P0 |
| Mini Challenge | Explorer | Matching P0; ordering/grid P1; tab Let's Play | Challenges, attempts | P0 (matching); P1 lainnya |
| Quiz | Explorer | Start/resume, autosave, soal snapshot, submit tanpa timer | Quizzes, quiz attempts, answers | P0 |
| Quiz Results | Explorer | Nilai, pembahasan, retake dan kembali | Quiz attempts, answers | P0 |
| Assignment | Explorer | Daftar/instruksi, kirim/revisi, status, feedback dan histori versi | Assignments, submissions, submission revisions | P0 |
| My Progress | Explorer | Completion per world, histori termasuk materi arsip, resume attempt yang belum submit, status dan versi tugas | Progress, attempts, submissions, submission revisions | P0 |
| Personal Discovery Map | Explorer | Kartu ilustratif, status eksplorasi/progres/feedback terpisah, ubah atau hapus sinyal dan CTA | Worlds, interest events, progress | P0 |
| Recommended Activities | Explorer | Saran dan alasan; gabung Discovery Map/dashboard | Recommendation service | P0 |
| My Profile | Explorer | Nickname, ganti password sendiri, edit/hapus preferensi dan feedback | Users, interest events | P0 |
| Admin Dashboard | Admin | KPI, shortcut, submission pending | Users, worlds, submissions | P0 |
| User Management | Admin | Tabel/filter, tambah/edit/nonaktif/reaktivasi/reset/hapus terkonfirmasi | Users, roles | P0 |
| Category Management | Admin | CRUD kategori; tab world management | Categories | P0 |
| Learning World Management | Admin | CRUD kelas/world, urutan, publish, archive | Worlds, categories | P0 |
| Module Management | Admin | CRUD modul; nested di world | Modules | P0 |
| Material Management | Admin | CRUD materi, lampiran, publish; nested modul | Materials | P0 |
| Flashcard Management | Admin | CRUD kartu; tab materi | Flashcards | P0 |
| Question Bank Management | Admin | CRUD soal/opsi dan validasi jawaban | Questions, options | P0 |
| Quiz Management | Admin | CRUD quiz, pilih soal, publish | Quizzes, quiz questions | P0 |
| Mini Challenge Management | Admin | CRUD matching, preview/publish; ordering/grid hanya bila P1 dibuat | Challenges | P0 (matching); P1 lainnya |
| Assignment Management | Admin | CRUD tugas dan instruksi | Assignments | P0 |
| Submission and Grading | Admin | Filter status, buka jawaban/file, nilai/reopen dengan alasan, histori versi | Submissions, submission revisions, assignments | P0 |
| Reports | Admin | Agregasi, filter, pagination; CSV opsional | Enrollments, progress, attempts, submissions, submission revisions | P0 |
| Change Password | Explorer/Admin | Form wajib saat first login/reset; form mandiri di profil | Users/session | P0 |
| Discovery Starter | Explorer | Section dashboard berisi satu shortcut existing per world yang tersedia; pilih/lewati | Users, worlds, materials, progress | P0 |

Penyederhanaan: About sebagai section landing; Module Detail sebagai accordion World Detail; aktivitas sebagai tab Learning Page; rekomendasi di dashboard dan Discovery Map; kategori, modul dan materi pada admin menggunakan navigasi nested; form create/edit memakai template bersama. Semua fungsi tetap tersedia walau tidak memiliki route halaman terpisah.

## 21. UI/UX Design Direction

[B] Playful, whimsical, friendly, colorful, adventure-based, interactive, modern, accessible. Tidak menggunakan tema Bootstrap default tanpa kustomisasi. Bootstrap untuk grid, form, modal dan responsivitas; CSS kustom untuk karakter produk.

| Token | Nilai awal | Penggunaan |
|---|---|---|
| Primary Purple | #7864DB | Aksen utama dan ilustrasi; uji kontras sebelum teks/tombol |
| Lavender | #E8DFFF | Latar kartu Coding |
| Butter Yellow | #FFDA79 | Aksen English |
| Soft Green | #CDEBC3 | Aksen Science |
| Cream | #FAF8F1 | Latar halaman |
| Dark Text | #26233E | Teks utama |

Heading Outfit, body Plus Jakarta Sans; gunakan fallback system sans-serif. [U] Self-host font/aset berlisensi untuk mengurangi request pihak ketiga; tidak menyertakan tracking. Warna final ditentukan lewat pengujian kontras, termasuk hover, focus, disabled dan error. Gunakan warna ungu yang lebih gelap jika primary tidak cukup kontras untuk teks putih.

[U] Design system awal: spacing 4/8/16/24/32 px; radius kartu 16–24 px; target sentuh ideal minimal 44×44 px; body Explorer 16–18 px; ikon dengan label; satu CTA utama per section. Maskot orisinal berupa penjelajah kecil berbentuk bintang/kompas (konsep belum final) dengan ekspresi netral/positif. Tidak meniru identitas Duolingo atau produk lain.

### 21.1 Standar visual minimum (P0) [B/U]

| Halaman | Standar layout dan identitas | Interaksi / acceptance minimum |
|---|---|---|
| Landing Page | Hero ilustratif dengan maskot orisinal, tagline, tiga kartu world berilustrasi unik, cara belajar, informasi privasi, CTA login/account setup | Navigasi jelas, CTA terlihat pada layar mobile, hover/focus dasar, tidak menampilkan data anak |
| Explorer Dashboard | Sapaan nickname, maskot pendamping, kartu world berwarna konsisten, Continue Learning, Starter opsional, rekomendasi dengan alasan, link progres | Kartu dapat dibuka dengan keyboard/tap, progress berlabel, empty state pengguna baru, skip Starter mudah ditemukan |
| Learning Page | Layout fokus, tujuan singkat, indikator tujuh tahap, contoh visual, kartu Let's Play, Quick Check, feedback dan Adventure Complete | Next/back jelas, flashcard dan matching bekerja tanpa drag, error/retry, tidak ada timer wajib, CTA selesai hanya mengklaim sukses setelah server menyimpan |
| Personal Discovery Map | Kartu dunia ilustratif yang bisa bertambah dinamis, label belum dicoba/sedang mulai/sudah dijelajahi, progres dan feedback terpisah, alasan rekomendasi | Ubah/hapus preferensi atau feedback dengan konfirmasi yang jelas; status kosong dan CTA katalog; tidak ada grafik bakat/ranking |

Checklist lintas halaman: satu sistem warna dan typography, custom CSS pada navbar/card/button/input/progress, radius dan spacing konsisten, maskot sederhana orisinal (misalnya SVG statis), minimal satu ilustrasi berbeda tiap world awal, label dan alt text, focus yang jelas, viewport 360/768/1280 px, reduced-motion, feedback sukses/error. Admin tetap konsisten secara visual namun lebih padat: sidebar/drawer, KPI, tabel/filter/form. Empty state menawarkan aksi relevan. Wireframe, high-fidelity, maskot final, ilustrasi final dan design tokens rinci ditentukan M3; PRD bukan desain final.

## 22. Animation and Interaction Requirements

| ID | Interaksi | Prioritas | Perilaku dan fallback |
|---|---|---|---|
| AN-01 | Feedback jawaban benar/salah | P0 | Teks dan ikon segera muncul, tanpa getaran/flash; tetap terbaca tanpa motion |
| AN-02 | Loading/empty state | P0 | Tampilkan status saat request berjalan; tombol submit tidak dapat dikirim berulang; error memberi opsi retry |
| AN-03 | Progress bar | P0 | Angka dan label akurat; perubahan halus opsional, tanpa motion tetap tampil |
| AN-04 | Hover/focus kartu dan tombol | P0 | CSS transition 150–250 ms [U], focus keyboard setara; tanpa motion tetap jelas |
| AN-05 | Flashcard flip | P0 | Klik/tap/Enter; alternatif perubahan langsung tanpa animasi |
| AN-06 | Mascot/floating illustration/scroll reveal | P1 | Ringan, konten tetap terlihat jika JS gagal; hindari loop mengganggu |
| AN-07 | Coding mini-game character | P1 | Gerakan per instruksi, tersedia teks urutan aksi dan kontrol tombol |
| AN-08 | Confetti dan smooth transitions | P1 | Singkat, nonblocking, tidak muncul pada reduced-motion, tidak menghalangi navigasi |
| AN-09 | Matching micro-feedback | P0 | Highlight dan label pasangan benar/salah dengan teks; klik/tap/keyboard, reduced-motion tidak mengubah fungsi |

Gunakan CSS/JS terlebih dahulu; GSAP/Lottie hanya bila diperlukan dan ukuran/lisensi dapat diterima. Tidak ada autoplay audio, animasi berkedip cepat atau mekanisme yang menekan anak untuk terus belajar.

## 23. Interest Discovery and Recommendation Specification

**Tujuan:** memberikan saran kegiatan berikutnya yang dapat dipahami dan diabaikan anak. Bukan tes psikologi, prediksi karier, diagnosis, atau peringkat kemampuan.

### 23.1 Input dan state

| Input | Sumber | Pemakaian |
|---|---|---|
| Minat langsung per world (opsional) | Onboarding/profil/Discovery Map | Pilihan ingin mencoba / belum tertarik atau hapus menjadi netral; terbaru yang dipilih sendiri |
| Feedback materi (opsional) | Setelah materi selesai | Seru banget / cukup seru / belum tertarik; latest state per materi |
| Riwayat eksplorasi | Enrollment dan completion | World sudah/belum dicoba; identifikasi materi selanjutnya |
| Aktivitas yang ingin dilanjutkan | Materi terakhir dibuka atau pilihan lanjut | Continue Learning dan kandidat aktivitas |
| Publikasi dan urutan materi | Admin, MySQL | Hanya rekomendasikan konten aktif, valid, belum selesai |
| Skor kuis | Quiz attempts | Hanya laporan pembelajaran; tidak dikonsumsi recommendation service |

Feedback skip tidak menyimpan nilai negatif; hapus menghilangkan semua nilai lama untuk target yang dipilih, bukan sekadar menyembunyikan event terakhir. [U] Simpan satu state efektif per target; metadata audit minimal tanpa isi sinyal boleh disimpan. Hapus semua sinyal world menghapus preferensi langsung dan seluruh feedback materi world; tidak menghapus hasil belajar. Tidak menggunakan nilai yang sudah dihapus dalam fallback, cache atau laporan minat. World dianggap sudah dijelajahi ketika sedikitnya satu materi pernah diselesaikan, termasuk completion historis materi yang diarsip; progres aktif tetap mengikuti BR-05. World enrolled tanpa completion berstatus sedang mulai. Peta menampilkan jumlah materi selesai dan feedback terakhir (jika ada), serta preferensi langsung sebagai informasi terpisah. Tidak menggunakan persentase minat atau grafik kemampuan.

### 23.2 Algoritme rule-based [U]

1. Ambil world dan materi yang terbit serta hak akses pengguna dari MySQL. Untuk setiap world, pilih materi belum selesai pertama menurut urutan modul/materi. Bila tidak ada, world tidak menjadi kandidat aktivitas baru; tetap tampilkan pada peta dengan opsi review.
2. Tentukan sinyal efektif setiap world dari pilihan minat langsung terbaru atau feedback materi terbaru, berdasarkan waktu event. Hapus preferensi menghapus seluruh nilai preferensi langsung untuk world itu, sehingga hanya feedback yang masih ada dapat menjadi sinyal. Hapus feedback materi menghapus seluruh nilai target itu; fallback hanya ke preferensi atau feedback materi lain yang masih ada. Hapus semua sinyal world membuat state netral. Edit mengganti nilai efektif, bukan menambah sinyal ganda. Jika waktu sama, pilihan langsung diprioritaskan. Tidak ada sinyal bila belum pernah memilih/memberikan feedback. Peta tetap menampilkan sumber sinyal dan membolehkan pengguna mengubahnya.
3. Isi maksimal tiga slot, tanpa mengulang world: (a) **Lanjutkan belajar**, apabila ada materi terakhir dibuka yang belum selesai dan world tidak bersinyal 'belum tertarik'; (b) **Kamu mungkin suka**, dari world bersinyal 'seru banget' atau dipilih langsung, kemudian 'cukup seru', dengan prioritas event terbaru dan urutan katalog bila seri; (c) **Coba sesuatu yang baru**, dari world belum dijelajahi tanpa sinyal negatif. Jika slot kosong, isi dengan kandidat lain bersinyal positif/netral, tetap unik. Untuk pengguna baru, prioritaskan variasi world belum dijelajahi; jika ketiganya tersedia, tampilkan masing-masing satu kandidat. Kandidat negatif tidak masuk rekomendasi otomatis, tetapi tetap dapat dibuka secara manual.
4. Tampilkan alasan berbasis data: 'Kamu memilih ingin mencoba Coding', 'Terakhir kamu bilang materi ini seru', 'Kamu belum mencoba Science', atau 'Lanjutkan materi yang terakhir kamu buka'. Tidak menyebut anak berbakat atau kurang mampu.
5. Hitung ulang ketika dashboard/peta dibuka dan setelah feedback/preferensi diperbarui atau dihapus; tidak perlu cache persisten. Jika materi/world tidak terbit, jangan menyarankan aktivitasnya. Tidak perlu tabel skor rekomendasi maupun ML. Jika semua kandidat selesai, kosong, atau tidak diminati, tampilkan CTA Explore Worlds/ulangi materi secara sukarela.

### 23.3 Contoh dan edge cases

| Kondisi sintetis | Output yang diharapkan |
|---|---|
| Pengguna baru, tanpa pilihan | Saran awal dari tiga world yang memiliki konten; peta belum dijelajahi |
| Coding disukai | Materi Coding berikutnya dengan alasan; tetap tawarkan world baru |
| Coding dan English disukai | Keduanya berkesempatan tampil; world baru tetap mendapat slot |
| Science belum diminati | Tidak didorong otomatis; tetap tersedia di katalog |
| Belum mencoba English | Tawarkan English sebagai eksplorasi jika tidak ada sinyal negatif |
| Preferensi Coding berubah menjadi belum tertarik | Kandidat Coding dikeluarkan dari rekomendasi otomatis pada request berikutnya |
| Nilai kuis Coding rendah/tinggi, feedback sama | Rekomendasi tidak berubah akibat nilai |
| Feedback dilewati | Tidak dibuat sinyal negatif atau label baru |
| Semua materi selesai atau world diarsip | Tidak menyarankan konten tak tersedia; opsi review/katalog |
| Preferensi Coding dihapus, feedback Coding masih ada | Hanya feedback yang masih ada dapat menjadi sinyal; nilai preferensi lama tidak muncul lagi |
| Feedback terakhir dihapus, feedback materi lain masih ada | Hitung dari sinyal yang masih sah; tidak kembali ke versi lama feedback materi yang sama |
| Semua sinyal Coding dihapus | Coding netral; progres/nilai tetap, tidak ada label minat; dapat disarankan sebagai kandidat eksplorasi netral |
| World published tanpa materi valid | Kartu empty state; tidak masuk kandidat rekomendasi atau Starter |
| Starter dilewati | Tidak membuat feedback/preferensi; katalog bebas; tidak memaksa tampil ulang |

### 23.4 Discovery Starter [B/U]

Section opsional dashboard untuk pengguna baru yang belum pernah menyelesaikan lesson. Maksimal satu pilihan singkat per world yang mempunyai lesson terbit: gunakan lesson pertama atau shortcut Let's Play existing di lesson tersebut. Tidak membuat tabel starter, soal baru, atau engine terpisah. [U] Default arahkan ke lesson pertama agar alur tujuh tahap tetap konsisten. Jika world kosong, tidak tampil pada Starter; jika semua kosong, tampilkan empty state katalog. Pengguna dapat memilih salah satu, kembali, mencoba yang lain atau menekan Lewati; tidak ada kewajiban menyelesaikan tiga world. Skip disimpan sebagai flag sederhana pada Users; tidak membuat enrollment, progress atau sinyal minat. Memilih aktivitas mengikuti enrollment normal; menyelesaikan lesson memakai BR-19. Setelah skip atau completion pertama, Starter tidak didorong lagi, tetapi semua aktivitas tetap dapat diakses. Rekomendasi reguler FR-19 tetap tampil sesuai state aktual.

## 24. System Architecture Overview

[B] Monolit MVC: satu project CodeIgniter 4, server-rendered views, JavaScript untuk interaksi dan request asinkron jika membantu. MySQL menjadi sumber data utama; private file storage untuk lampiran. Tidak memerlukan React, Node backend, API microservices atau AI.

```mermaid
flowchart LR
    U[Explorer Browser] --> R[Routes dan Filters]
    A[Admin Browser] --> R
    R --> C[Controllers]
    C --> S[Services dan Validation]
    S --> M[Models]
    M --> DB[(MySQL)]
    S --> FS[Private File Storage]
    C --> V[Views HTML Bootstrap CSS JS]
    V --> U
    V --> A
```

Route/filter memeriksa session, role, CSRF dan kepemilikan; controller mengatur request/response; service memproses aturan lintas entitas; model berinteraksi dengan DB; view hanya presentasi. JavaScript tidak menjadi sumber otoritatif nilai/role/progres. Batas transaksi dan pemisahan tanggung jawab akan dirinci pada System and Database Design.

## 25. Backend Requirements

| ID | Komponen | Tanggung jawab konseptual |
|---|---|---|
| BE-01 | Routing | Kelompok public, explorer, admin; metode HTTP sesuai aksi; tidak ada perubahan data melalui GET |
| BE-02 | Auth/session | Lifecycle §13.1: first login gate, ganti/reset password, session revocation, nonaktif/reaktivasi dan penghapusan akun |
| BE-03 | Filters | Auth, role, CSRF, akses resource; periksa kepemilikan di service/controller untuk setiap objek |
| BE-04 | Controllers | Auth, Explorer Dashboard, World/Learning, Practice/Quiz, Assignment, Discovery, Admin Content, User, Reports |
| BE-05 | Models | Model per entitas utama; allowed fields terbatas, query parameterized dan relasi tervalidasi |
| BE-06 | Views | Layout public/explorer/admin, partial navbar, form, feedback, pagination, error; escape output |
| BE-07 | Services | Enrollment, Progress, Quiz Grading, Submission, Recommendation, Reporting, File Storage, Account Lifecycle |
| BE-08 | Validation | Wajib/opsional, panjang/format, foreign key, role, batas nilai, tipe file, aturan publikasi dan uniqueness |
| BE-09 | Migrations/seeders | Skema reproducible, FK dan index; seed data sintetis dan konten awal, konfigurasi admin aman |
| BE-10 | File uploads | Allowlist PDF/JPEG/PNG [U], max 5 MB [U], cek MIME dan signature, nama acak, simpan di luar public root, download terotorisasi |
| BE-11 | Quiz grading | Snapshot saat start, autosave draft, resume satu attempt, kunci saat submit, hitung server secara atomik, idempotency |
| BE-12 | Progress | Completion unik, denominator materi terbit, histori dan fallback continue; lesson tujuh tahap |
| BE-13 | Interest | State efektif, edit/delete tanpa resurfacing, rekomendasi/Starter sesuai §23; tidak mengambil skor |
| BE-14 | Reporting | Agregasi completion, quiz dan tugas dengan filter; data live dari DB; pagination; CSV P1 |
| BE-15 | Error handling | Status HTTP sesuai konteks, flash message, rollback transaksi dan log terbatas tanpa kredensial/isi tugas |
| BE-16 | Interactive content | CRUD flashcard/matching, renderer reusable, payload/version validation dan challenge attempts; ordering/grid P1 |
| BE-17 | Submission history | Submission induk, versi jawaban/penilaian, reopen reason, file privat, transaksi status/versi aktif dan agregasi laporan |

[U] Gunakan session-based authentication; pilihan library resmi atau implementasi CI4 ditentukan saat desain teknis, dengan memprioritaskan mekanisme framework yang teruji. Simpan kredensial database dan rahasia di konfigurasi lingkungan, bukan repository. Semua endpoint mutasi validasi server meskipun form sudah memiliki validasi HTML/JS. Batasi ukuran request dan upaya login, tanpa mengungkap apakah username terdaftar.

## 26. Conceptual Database Model

[B] Minimal 5 tabel saling berelasi. Rancangan ini mengusulkan 21 entitas P0 (20 entitas lama termasuk flashcards/challenges/attempts yang kini P0, ditambah Submission revisions). Ordering/grid P1 memakai entitas challenge yang sama; tidak membutuhkan tabel game tambahan. Jumlah bukan target wajib; dipertahankan sejauh diperlukan oleh aturan bisnis. Tidak menetapkan atribut, PK/FK lengkap, tipe data atau migration pada PRD.

| Entitas | Prioritas | Fungsi | Relasi |
| --- | --- | --- | --- |
| Roles | P0 | Jenis hak akses | 1:N users |
| Users | P0 | Akun, status, wajib ganti password, session revocation, onboarding/Starter | N:1 roles; 1:N enrollment/attempt/submission/events |
| Categories | P0 | Kategori world | 1:N worlds |
| Learning worlds | P0 | Kelas/course dan status publikasi | N:1 category; 1:N modules/assignments/quizzes |
| Modules | P0 | Kelompok materi | N:1 world; 1:N materials |
| Materials | P0 | Konten tujuh tahap, contoh visual, metadata lampiran | N:1 module; 1:N questions/feedback/flashcards/challenges |
| Enrollments | P0 | Keikutsertaan dan materi terakhir | N:1 user dan world |
| Questions | P0 | Soal reusable untuk practice dan quiz | N:1 material opsional; 1:N options |
| Question options | P0 | Opsi dan kunci jawaban | N:1 question |
| Quizzes | P0 | Definisi asesmen | N:1 world; M:N questions via pivot |
| Quiz questions | P0 | Pemetaan dan urutan soal kuis | N:1 quiz dan question |
| Quiz attempts | P0 | Status in-progress/submitted, snapshot kuis/soal, skor | N:1 quiz dan user; 1:N answers |
| Quiz answers | P0 | Jawaban draft/akhir per soal snapshot | N:1 attempt; referensi identitas soal historis |
| Assignments | P0 | Tugas dan instruksi | N:1 world; 1:N submissions |
| Submissions | P0 | Induk unik per tugas/user, status dan versi aktif | N:1 assignment dan user; 1:N submission revisions |
| Learning progress | P0 | Completion per materi | N:1 user dan material |
| Interest events | P0 | State efektif preferensi/feedback per target; tidak menyimpan nilai lama yang dihapus | N:1 user dan world; material opsional |
| Flashcards | P0 | Pasangan sisi kartu | N:1 material |
| Challenges | P0 | Definisi matching reusable (ordering/grid P1) | N:1 material; world diturunkan dari module/material |
| Challenge attempts | P0 | Hasil percobaan dan ringkasan konfigurasi | N:1 challenge dan user |
| Submission revisions | P0 | Riwayat jawaban/file, penilaian dan reopen append-only; referensi versi jawaban yang dinilai | N:1 submission; referensi admin untuk aksi grading/reopen |

Relasi utama: role 1:N users; kategori 1:N worlds; world 1:N modules; module 1:N materials; users M:N worlds melalui enrollments; users M:N materials melalui progress; quiz M:N questions melalui quiz questions; quiz 1:N attempts; attempt 1:N answers; question 1:N options; world 1:N assignments; assignment 1:N submissions; users 1:N submissions, attempts, interest feedback/events; world dan material terkait events (material opsional untuk preferensi langsung). P0: material 1:N flashcards/challenges; user dan challenge 1:N challenge attempts; submission 1:N submission revisions. P1 memperluas tipe challenge, bukan entitas baru.

[U] Questions dapat terkait materi untuk practice dan digunakan ulang di quiz melalui pivot. Assignment terkait world, modul opsional. Lampiran tunggal per materi dan per versi jawaban submission disimpan sebagai metadata pada entitas terkait; bila multi-file diwajibkan, rancang attachment entity. Preferensi awal dan feedback memakai satu entitas dengan tipe serta target world/material, unique state per target. Penghapusan menghilangkan state lama, bukan menyimpan event berisi nilai yang kemudian bisa muncul kembali. Snapshot quiz disimpan per attempt (struktur serialisasi tervalidasi [U]); draft answers terkait ID soal snapshot, bukan opsi aktif. Submission revisions menyimpan versi jawaban dan event penilaian/reopen dalam satu entitas dengan referensi versi, tanpa tabel workflow terpisah. Progres dan enrollments terpisah agar membuka world tidak disamakan dengan menyelesaikan materi. Status onboarding dan flag Starter disimpan pada user; achievement P1 dapat diturunkan dari progress tanpa tabel terpisah.

Integritas: unique enrollment dan completion, satu submission induk per tugas/Explorer, satu attempt in-progress per quiz/Explorer, satu state minat per target, validasi opsi jawaban milik snapshot, referensi parent valid, transaksi attempt/answers, arsip konten yang telah direferensikan. Detail cardinality opsional, constraint, index, kebijakan cascade dan snapshot ditetapkan pada desain ERD.

## 27. Security, Privacy, and Accessibility

| ID | Kebijakan dan kontrol |
|---|---|
| SEC-01 | Akun anak didampingi; data minimal: username, nickname, hash password, role, status dan rekam belajar yang dibutuhkan. Tidak meminta tanggal lahir lengkap, alamat, telepon, foto atau email anak. |
| SEC-02 | Tidak ada profil/chat publik, iklan, tracking pihak ketiga, atau akses lintas pengguna tanpa otorisasi. Data admin bukan data publik. |
| SEC-03 | Hash password, session regeneration, cookie HttpOnly/SameSite/Secure saat HTTPS, throttling, flag wajib ganti, invalidasi semua session setelah reset/ganti/nonaktif/reaktivasi/hapus. Password sementara hanya diserahkan privat, tidak dicatat. |
| SEC-04 | CSRF untuk request mutasi, escape output, query binding/ORM, validasi server dan allowlist field; tidak mempercayai ID, role atau nilai dari client. |
| SEC-05 | File private, cek tipe/ukuran, tolak executable dan nama path manipulatif, download terotorisasi; edukasi agar tugas tidak memuat foto identitas/alamat anak. |
| SEC-06 | Admin mengoreksi/menghapus setelah verifikasi pendamping dan konfirmasi; Explorer menghapus sinyal minat sendiri. Hapus rekam belajar dan file terkait saat akun dihapus; backup terbatas, penghapusan dipropagasikan saat restore. [U] Kebijakan durasi retensi dan penghapusan backup disepakati sebelum penggunaan nyata; demo sintetis dibersihkan setelah penilaian sesuai keputusan tim. |
| SEC-07 | Tidak mencatat password, jawaban sensitif atau identitas berlebih pada log; akses backup dibatasi; data uji sepenuhnya sintetis. |
| ACC-01 | Bahasa sederhana, feedback konstruktif, tanpa label bakat atau ranking; bebas melewati feedback. |
| ACC-02 | Kontras dan fokus keyboard, label input, alt text, target sentuh nyaman; tidak mengandalkan warna. |
| ACC-03 | prefers-reduced-motion, tidak berkedip, alternatif keyboard/tap untuk drag and drop, tidak ada timer wajib. |

Aplikasi adalah demonstrasi akademik. Tidak boleh dipublikasikan untuk penggunaan anak nyata sebelum pemeriksaan privasi, keamanan, persetujuan pendamping dan ketentuan hukum yang berlaku. PRD tidak mengklaim kepatuhan hukum atau sertifikasi aksesibilitas.

## 28. MVP Prioritization

| Prioritas | Deliverable | Batas implementasi |
|---|---|---|
| P0 | Auth, RBAC, lifecycle akun, onboarding, dashboard | Dua role, akun admin-created; tanpa parent dashboard/email |
| P0 | CRUD pengguna, kategori, world/kelas, modul, materi, lampiran dan publikasi | World = course; satu lampiran per materi |
| P0 | Tiga world, enrollment, tujuh tahap lesson dan practice | 6 modul, 12 materi; satu konsep per lesson, satu bank soal |
| P0 | Bank soal, quiz, attempt, nilai, riwayat | MCQ, snapshot sejak start, autosave/resume, tanpa timer |
| P0 | Assignment, submission, grading | Teks atau satu file per versi; satu induk, reopen dan histori |
| P0 | Progres, feedback, Discovery Map, Starter dan rekomendasi | Kartu status, edit/hapus minat, maksimal 3 saran, Starter reuse |
| P0 | Laporan, search/filter/pagination, keamanan, responsivitas, testing | Laporan web; tidak perlu BI dashboard kompleks |
| P0 | Flashcards dan matching reusable | Dua renderer sederhana dan CRUD; satu aktivitas per lesson; tidak membuat game per world |
| P0 | Maskot sederhana, ilustrasi setiap world, custom identity, micro-animation dasar | SVG/ilustrasi statis orisinal, custom CSS, fallback keyboard/reduced-motion |
| P1 | Ordering dan coding mini-game | Reuse challenge; instruksi terpilih pada grid kecil |
| P1 | Achievement, confetti dan animasi lanjutan | Efek ringan nonblocking; hanya jika P0 stabil |
| P1 | Export CSV [U] | Hanya data yang diperlukan, akses admin |
| P2 | Math Playground, Creative Studio, World Explorer | Tambah world melalui admin |
| P2 | Audio pronunciation, parent dashboard, advanced analytics | Evaluasi kebutuhan dan privasi dahulu |

**Evaluasi kelayakan:** scope awal relatif besar karena menggabungkan LMS dan interaksi edukatif. P0 masih signifikan, terutama autentikasi, CRUD, grading dan konsistensi data. Gunakan vertical slice satu world dahulu, kemudian seed dua world berikutnya tanpa membuat controller per world. Dahulukan semua kriteria dosen yang terkonfirmasi; bila waktu terbatas, potong P1, jangan mengganti backend dengan dummy. Discovery Map dan identitas visual/interaktivitas minimum tetap P0. Dengan 21 entitas konseptual dan kebutuhan histori, scope tetap menantang; simplifikasi melalui satu renderer flashcard dan satu matching, lesson berbasis template, satu attachment per versi, satu submission induk dan snapshot quiz tanpa engine versi konten generik. Uji vertical slice sampai lengkap dengan flashcard/matching, lalu tambah konten via seed/admin. Jangan memangkas P0 baru; prioritaskan reuse dan tunda seluruh P1 bila kapasitas terbatas. Estimasi kapasitas dan deadline belum diketahui; tidak menjanjikan penyelesaian dalam jumlah hari tertentu.

## 29. Out of Scope

AI tutor, verifikasi email/registrasi mandiri anak, rekomendasi ML, multiplayer, chat publik, pembayaran online, marketplace, kelas live, video conference, online compiler, visual programming engine setara Scratch, leaderboard, streak penalty, tracking pihak ketiga, profil publik, aplikasi native dan dukungan multi-tenant. Parent dashboard, audio dan advanced analytics P2, bukan komitmen MVP. Integrasi LMS eksternal dan ekspor PDF bukan kebutuhan P0 yang diketahui.

## 30. Success Metrics

| ID | Metrik | Target demo / pengukuran |
|---|---|---|
| SM-01 | Eksplorasi world | 3/3 world dapat dibuka, 12/12 materi seed tersedia |
| SM-02 | Alur belajar | 3/3 skenario end-to-end (satu per world) berhasil |
| SM-03 | Akurasi nilai | 100% fixture quiz: benar/sebagian/salah, retake, submit ulang, edit saat attempt, resume dan shared bank sesuai snapshot |
| SM-04 | Persistensi progres | 100% kasus completion dan reload/relogin konsisten |
| SM-05 | Feedback dan rekomendasi | Seluruh 14 skenario §23.3 lulus; skip, perubahan/penghapusan sinyal dan Starter berfungsi |
| SM-06 | CRUD/admin | Create/read/update/delete atau archive sesuai aturan untuk seluruh entitas konten P0; hasil terlihat pada DB dan Explorer bila terbit |
| SM-07 | Tugas dan grading | Minimal 1 submission teks dan 1 file sintetis berhasil dinilai; status sesuai |
| SM-08 | RBAC/privasi | 100% kasus negatif role/ownership dan upload yang diuji ditolak; tidak ada data anak nyata |
| SM-09 | Responsivitas | Alur P0 lulus pada viewport dan browser NFR-09/10 |
| SM-10 | Laporan | Total laporan cocok dengan fixture DB pada filter world/periode |
| SM-11 | Kualitas rilis | 100% AC P0 lulus; tidak ada blocker/bug kritis terbuka |
| SM-12 | Interaktivitas dan visual | 12/12 lesson memakai tujuh tahap; setiap world memiliki flashcard dan matching; 4/4 halaman inti memenuhi checklist visual §21 |
| SM-13 | Lifecycle dan histori | Seluruh kasus ganti/reset/nonaktif/reaktivasi/hapus, publish/archive dan reopen lulus tanpa kehilangan histori yang masih sah |
| SM-14 | Pengumpulan | Seluruh artefak §34.2 tersedia dan dapat diperiksa; struktur final diverifikasi terhadap arahan dosen |

Indikator mengukur fungsi dan pengalaman, bukan lamanya anak berada di aplikasi, frekuensi kunjungan, kompetisi atau ketergantungan. Tidak ada klaim peningkatan hasil belajar yang belum diuji.

## 31. Risks, Assumptions, and Dependencies

| ID | Risiko | Peluang / dampak | Mitigasi dan pemilik peran |
|---|---|---|---|
| R-01 | Scope terlalu besar | Tinggi / tinggi | Gate P0, reusable activities, potong P1 — Product/Dev |
| R-02 | Definisi kelas tidak sama dengan ketentuan dosen | Sedang / tinggi | Konfirmasi poster/tautan; tambah class bila perlu — Product |
| R-03 | Ketidaksesuaian versi lingkungan PHP/MySQL/CI4 | Sedang / tinggi | Validasi versi saat setup, lock dependencies, README — Backend |
| R-04 | Kebocoran data/akses lintas akun | Sedang / tinggi | Data sintetis, RBAC per objek, security test — Backend/QA |
| R-05 | Skor atau progres salah setelah edit konten | Sedang / tinggi | Snapshot quiz, transaksi, uniqueness, archive, fixtures — Backend/QA |
| R-06 | Rekomendasi menghakimi atau terlalu sempit | Sedang / tinggi | Feedback opsional, pilihan bebas, test §23, review wording — Product/QA |
| R-07 | Konten tidak sesuai usia/kurang akurat | Sedang / sedang | Review materi dan ilustrasi oleh pengajar/anggota tim — Content |
| R-08 | Desain/animasi menghambat aksesibilitas atau waktu | Sedang / sedang | P0 dua renderer, aset statis dan CSS ringan; reduced motion; efek lanjutan P1 — UI/UX |
| R-09 | Upload berbahaya/berkas hilang | Sedang / tinggi | Allowlist, private storage, negative tests, backup — Backend |
| R-10 | Demo gagal karena DB/deployment | Sedang / tinggi | Seed reproducible, smoke test, demo lokal cadangan — Dev/QA |
| R-11 | Arahan, bobot dan struktur pengumpulan belum terverifikasi | Tinggi / tinggi | Review poster/link sebelum freeze scope; checklist sementara §34 — Product |
| R-12 | Snapshot/draft quiz dan versi submission menambah kompleksitas | Sedang / tinggi | Satu snapshot per attempt, satu tabel revisi, transaksi dan test edge — Backend/QA |
| R-13 | Reset/hapus akun atau feedback tidak konsisten | Sedang / tinggi | Lifecycle, revocation, hapus state per target, uji restore backup — Backend/QA |
| R-14 | Artefak pengumpulan tertunda | Sedang / tinggi | Dokumentasi diagram sejak M2, capture screenshot dan video setelah QA, checklist M10 — Tim |

Asumsi: waktu dan ukuran tim belum diketahui; semua data demo sintetis; koneksi lokal/staging tersedia; bahasa Indonesia sebagai default; Admin/Educator memiliki mandat pengelolaan seluruh data demo. Dependensi: approval PRD, verifikasi rubrik, konten berlisensi, environment kompatibel, browser/perangkat demo, MySQL dan private file storage. Pemilik peran belum berarti penugasan anggota tim.

## 32. Testing Requirements

| ID | Jenis | Cakupan / metode |
|---|---|---|
| T-01 | Unit | Quiz snapshot/grading, progress denominator, recommendation edit/delete, matching validation, account flags; fixture normal dan edge |
| T-02 | Integration | Model/service ke MySQL test terpisah, migration/seed, FK dan transaksi |
| T-03 | Functional/E2E | Account setup/first login → Starter → tujuh tahap lesson/flashcard/matching → quiz formal → feedback/progres; CRUD/admin → publish → submission/reopen → laporan |
| T-04 | Negative/security | Login invalid, first-login gate, role/ownership, CSRF, XSS escaping, injection, upload invalid, session revocation setelah reset/deactivate/delete |
| T-05 | Regression | Edit soal saat quiz, autosave/close browser/resume, shared bank, publish/archive/republish, feedback delete, reopen/grade history, empty world, duplicate submit dan laporan |
| T-06 | UI/accessibility | Empat halaman §21, tiga ilustrasi dan maskot, mobile/desktop, Safari/Chrome, keyboard, focus, kontras, reduced-motion |
| T-07 | Performance | NFR-01, query pagination, catat setup dan hasil |
| T-08 | UAT/demo | Evaluator dewasa menggunakan akun sintetis; walkthrough kebutuhan dosen dan cek artefak |
| T-09 | Submission audit | Fresh clone/setup dari README, restore SQL, cek ERD/use case/activity, PDF BAB I–VI, screenshot, video 5–10 menit, presentasi, struktur dan kontribusi bila tim |

Rencana: gunakan PHPUnit/fitur testing CodeIgniter untuk backend bila sesuai versi; manual test untuk browser dan interaksi, otomatisasi browser opsional. Setiap test case mencatat ID, FR/AC terkait, precondition, input, langkah, expected, actual, pass/fail, bukti dan severity. DB testing terisolasi dari data demo. Gate: seluruh P0 lulus, tidak ada defect kritis/high yang belum ditangani; P1 yang belum selesai disembunyikan dan dilaporkan. Belum ada test yang dieksekusi pada tahap PRD.

### 32.1 Matriks regresi wajib tambahan v1.1

| Test ID | Cakupan | FR / BR | AC |
|---|---|---|---|
| TC-41 | First login/reset, reaktivasi, ganti password, session lama, hapus akun | FR-01/22/41; BR-18 | AC-01/04/39–41 |
| TC-42 | Edit/arsip quiz ketika berlangsung, close browser, resume/retry, shared bank | FR-10–12/27/28; BR-06/07 | AC-12–15/42/43/51 |
| TC-43 | Publish/arsip/republish lesson, world kosong, continue fallback | FR-05/08/09/26; BR-03/05 | AC-09–11/44 |
| TC-44 | Tujuh tahap, aktivitas P0, invalid matching, skip feedback, completion | FR-07/09/10/33/34/37; BR-15/19 | AC-31/32/35/45 |
| TC-45 | Preferensi/feedback edit/delete per target dan all-world, Starter skip/empty | FR-17–19/42; BR-10/11/20 | AC-19–22/46/49 |
| TC-46 | Reopen dan revisi jawaban/nilai, laporan hanya versi aktif, ownership histori | FR-14/15/30/31; BR-08 | AC-16–18/30/47 |
| TC-47 | Identitas visual, keyboard, mobile, reduced-motion | FR-39; NFR-03/09/13/14 | AC-50 |
| TC-48 | Artefak pengumpulan dan restore DB demo | §34.2, §36; T-09 | Checklist setiap D-18–28 |

Tidak ada actual result pada tahap perencanaan; hasil pengujian diisi setelah implementasi.

## 33. Development Milestones

Urutan berbasis deliverable, bukan janji tanggal. Semua tahap setelah M0 memerlukan persetujuan PRD.

| Milestone | Keluaran | Exit criteria |
|---|---|---|
| M0 — Product Planning | PRD v1.1 | Review scope, rubrik, poster/struktur, keputusan terbuka; approval sebelum implementasi |
| M1 — Content Planning | 6 modul/12 lesson tujuh tahap, flashcard, matching, soal, tugas, asset list | Konten awal sesuai usia, Starter reuse dan bank soal terencana |
| M2 — System & DB Design | ERD, Use Case Diagram, Activity Diagram, data dictionary, route map, service logic dan permission matrix | Relasi, lifecycle akun, snapshot/resume, progress, reopen dan rekomendasi tervalidasi di desain |
| M3 — UI/UX | Wireframe/high-fidelity, design system, maskot dan ilustrasi orisinal, empat halaman inti | Review visual P0, interaksi, aksesibilitas dan responsivitas |
| M4 — Environment Setup | CI4, PHP, Composer, MySQL, Git, konfigurasi | Project lokal dan DB test dapat berjalan |
| M5 — Backend vertical slice | Lifecycle auth, admin CRUD, seed/publish satu world, enrollment, flashcard/matching | Data aktual DB, RBAC, validasi, satu lesson end-to-end diuji |
| M6 — Backend core | Practice, snapshot/resume quiz, assignment revisions, progress, discovery/Starter, laporan | Unit/integration P0 dan regresi edge lulus |
| M7 — Frontend + integration | Public, Explorer, admin; 3 worlds, 12 lesson, visual/interactive P0 | E2E P0, data aktual dan checklist visual lulus |
| M8 — Polish P1 | Ordering/grid, achievement, confetti/efek lanjutan, CSV jika kapasitas ada | P0 tetap lulus; P1 yang tidak selesai disembunyikan |
| M9 — QA | Test report, bug fix, accessibility, regression | Release gate §32 terpenuhi |
| M10 — Documentation & demo | GitHub, README/setup, SQL, ERD/use case/activity, screenshot, PDF BAB I–VI, video 5–10 menit, presentasi/demo langsung, folder dan kontribusi jika kelompok | Audit T-09, fresh setup/restore, DoD §36, traceability dan format dosen diperiksa |

M1–M3 dapat overlap setelah persetujuan. Jangan mulai coding/migration/setup dari PRD ini tanpa approval. Jadwal kalender dan penanggung jawab per anggota ditentukan setelah deadline dan kapasitas diketahui.

## 34. Lecturer Requirements Traceability Matrix

Baris D-01–17 dan rubrik bersumber dari brief v1.0; D-18–28 dari persyaratan pengumpulan yang dituliskan pengguna pada revisi v1.1. Seluruhnya belum diverifikasi langsung terhadap poster/halaman dosen. Status 'Dirancang' hanya berarti tercakup di PRD; bukti implementasi dan test masih belum ada.

| ID | Ketentuan [D] | Rancangan/FR | Bukti yang direncanakan | Status |
| --- | --- | --- | --- | --- |
| D-01 | CodeIgniter 4 dan PHP | §24–25, BE-01–17 | M4–M7; cek struktur proyek dan demo server | Dirancang |
| D-02 | HTML5, CSS3, Bootstrap 5, JavaScript | §21–22, §24 | M3/M7; review source dan browser | Dirancang |
| D-03 | MySQL, minimal 5 tabel saling berelasi | §26, NFR-11 | M2/M4–M6; ERD, migrations dan integration test | Dirancang |
| D-04 | MVC dan integrasi full-stack | §24–25, BR-17 | M5–M7; demo CRUD lalu reload DB | Dirancang |
| D-05 | CRUD berbasis database | FR-22–29, FR-32–34, FR-37 | AC-24–29,31–32,35; T-02/T-03 | Dirancang |
| D-06 | Authentication dan authorization | FR-01–03, FR-22, FR-41, BE-02–03 | AC-01–05,38–41; T-04 | Dirancang |
| D-07 | Role-based access control | §13, FR-03 | AC-03; test dua role | Dirancang |
| D-08 | Validasi input | FR-32, BE-08, SEC-04–05 | AC-17, 27–28, 38 | Dirancang |
| D-09 | Dashboard | FR-16, FR-21 | AC-10–11, 21, 23 | Dirancang |
| D-10 | Laporan | FR-31, BE-14 | AC-30; M6/M7 | Dirancang; format perlu verifikasi |
| D-11 | Responsif desktop/mobile | NFR-09–10, §21 | T-06; screenshot dan uji browser | Dirancang |
| D-12 | Studi kasus dunia nyata | §3–9 | Demo skenario pengajar dan anak sintetis | Dirancang; belum validasi pengguna nyata |
| D-13 | Pengelolaan pengguna | FR-22 | AC-01,04,39 | Dirancang |
| D-14 | Pengelolaan kelas | FR-06,24–25, §11 | AC-08,25–26 | Dirancang; definisi kelas belum terverifikasi |
| D-15 | Materi dan upload materi | FR-07,26,33–34,37, BE-10/16 | AC-09,25,27,31–32,35,45 | Dirancang |
| D-16 | Pengumpulan tugas | FR-13–14 | AC-16–17,47 | Dirancang |
| D-17 | Penilaian | FR-11–12,15,30, BR-07/08 | AC-13–15,18,42,47,51 | Dirancang |
| D-18 | Source code lengkap di GitHub | M4–M10, §34.2 | URL repo, commit/tag rilis, fresh clone | Dirancang; belum dibuat |
| D-19 | README.md dan petunjuk instalasi | M10, NFR-07 | README, setup dan smoke test dari clone | Dirancang |
| D-20 | Database MySQL format SQL | M2/M10, §26 | SQL dump sintetis dan uji restore | Dirancang |
| D-21 | ERD | M2/M10, §26 | Diagram final sesuai skema implementasi | Dirancang |
| D-22 | Use Case Diagram | M2/M10, §13–16 | Diagram role dan fungsi sesuai aplikasi | Dirancang |
| D-23 | Activity Diagram | M2/M10, §19 | Diagram proses inti sesuai aplikasi | Dirancang |
| D-24 | Screenshot aplikasi | M7/M10, §21 | Screenshot aktual desktop/mobile dan kedua role | Dirancang |
| D-25 | Laporan final BAB I–VI PDF | M10, §34.2 | PDF lengkap sesuai format dosen | Dirancang; format bab perlu verifikasi |
| D-26 | Video demo 5–10 menit | M10 | Video/link akses yang diuji, durasi 5–10 menit | Dirancang |
| D-27 | Presentasi dan demo langsung | M10, T-08 | Slide, script dan walkthrough dua role | Dirancang |
| D-28 | Struktur folder pengumpulan dan kontribusi anggota jika kelompok | M10, §34.2 | Folder final sesuai poster; kontribusi berdasarkan bukti jika berkelompok | Dirancang; format belum terverifikasi |

### 34.1 Rubrik penilaian berdasarkan brief v1.0 (belum diverifikasi)

| Rubrik | Bobot | Bukti yang direncanakan |
|---|---:|---|
| Fungsionalitas dan CRUD | 25% | Alur Explorer/Admin, test CRUD, demo fitur P0 |
| Backend dan database | 20% | CI4 MVC, ERD, migration/seed, data relasional, grading backend |
| UI/UX dan frontend | 15% | Design system, empat halaman visual P0, flashcard/matching, screenshot, responsive dan accessibility test |
| Authentication, authorization, validasi | 10% | Role matrix, filter dan negative security tests |
| Dokumentasi dan laporan | 10% | PRD, ERD, Use Case/Activity Diagram, README, SQL, screenshot, PDF BAB I–VI dan fitur laporan aplikasi |
| Pengujian | 10% | Test cases, hasil actual, bug log dan regression |
| Presentasi dan demo | 10% | Slide, video 5–10 menit, demo langsung dua role, data seed dan cadangan lokal |
| **Total** | **100%** | Belum dinilai |

### 34.2 Checklist pengumpulan [B/D]

| Artefak | Kriteria penerimaan | Lokasi usulan [U] |
|---|---|---|
| Source code lengkap | GitHub berisi aplikasi CI4, migrations/seeders, aset dan konfigurasi contoh tanpa secret, akses repo sesuai instruksi | Root repo GitHub |
| README.md | Prasyarat/versi, langkah instalasi, konfigurasi DB, migrate/seed atau import SQL, run/test, akun demo sintetis aman, troubleshooting | README.md |
| MySQL SQL | Dump skema dan data demo sintetis; restore bersih berhasil; cocok dengan aplikasi | database/learnhub.sql |
| ERD | Tabel, PK/FK, cardinality sesuai implementasi final | docs/diagrams/ERD.* |
| Use Case Diagram | Aktor dan use case sesuai role/fungsi final | docs/diagrams/Use_Case.* |
| Activity Diagram | Alur proses inti (login/lesson/quiz/tugas dan admin) sesuai implementasi | docs/diagrams/Activity.* |
| Screenshot aplikasi | Bukti aktual public/Explorer/admin, termasuk mobile, tanpa data nyata | docs/screenshots/ |
| Laporan final PDF | BAB I–VI lengkap; struktur/judul bab mengikuti template dosen setelah diperoleh, bukan diasumsikan resmi | docs/Laporan_Final_Project.pdf |
| Video demo | 5–10 menit, memperlihatkan fitur P0 dan integrasi DB, file/link dapat dibuka | demo/ (file atau tautan sesuai instruksi) |
| Presentasi/demo langsung | Slide dan walkthrough kedua role, CRUD aktual, quiz, tugas, progress dan Discovery; cadangan lokal | demo/Presentasi.* |
| Struktur pengumpulan | Cocok dengan poster: folder, penamaan, media pengumpulan dan akses | Belum diketahui; lihat usulan di bawah |
| Kontribusi bila berkelompok | Nama/role/tugas yang benar-benar dilakukan, commit/PR atau bukti lain; tidak mengarang nama/kontribusi | docs/Kontribusi.md (jika kelompok) |

**Struktur sementara [U] — bukan salinan struktur resmi dosen.** Dipakai sebagai checklist internal sampai poster tersedia. Tidak membuat folder/artefak tersebut pada tahap PRD.

```text
LearnHub/                     # root repository / paket pengumpulan usulan
├── app/                     # MVC CodeIgniter 4
├── public/                  # entry point dan aset publik
├── tests/
├── composer.json
├── env                      # contoh konfigurasi tanpa secret
├── README.md
├── database/
│   └── learnhub.sql
├── docs/
│   ├── PRD.md
│   ├── diagrams/            # ERD, Use Case, Activity
│   ├── screenshots/
│   ├── Laporan_Final_Project.pdf
│   ├── Test_Report.md
│   └── Kontribusi.md        # jika kelompok
└── demo/                    # presentasi, video atau link
```

File framework lain tetap mengikuti struktur CI4 aktual. Folder writable/private, .env berisi secret, kredensial, dan data pribadi nyata tidak dikomit. Format penamaan final, format laporan BAB I–VI, akses GitHub, cara penyerahan video, struktur folder dan tenggat harus dicocokkan dengan sumber resmi; tidak ada deadline atau pembagian anggota yang diasumsikan.

## 35. Open Questions and Decisions Required

| ID | Keputusan | Rekomendasi sementara | Status |
|---|---|---|---|
| DEC-01 | Ketentuan dan rubrik resmi dosen | Cocokkan dengan poster/link sebelum freeze | Blocker verifikasi |
| DEC-02 | Definisi kelas | World sebagai kelas/course, tanpa rombel | Perlu persetujuan; cek dosen |
| DEC-03 | Mekanisme akun anak | Admin-created, tanpa email/parent dashboard [B]; metode verifikasi offline, password sementara dan revocation [U] | Mekanisme dasar ditetapkan; detail perlu review |
| DEC-04 | Prioritas aktivitas/visual | Flashcard, matching, maskot/ilustrasi/identity/micro-animation P0; ordering/grid/achievement/confetti/efek lanjutan P1 | Ditetapkan pada revisi pengguna |
| DEC-05 | Konten awal | 6 modul, 12 lesson satu konsep/tujuh tahap [B]; 3 quiz × 5 soal, 24 practice, 3 tugas [U] | Detail silabus/soal perlu review M1 |
| DEC-06 | Penilaian tugas dan upload | 0–100, versi jawaban/nilai dan reopen, PDF/JPEG/PNG max 5 MB | Detail batas file dan revisi nilai perlu review |
| DEC-07 | Rule rekomendasi | Latest remaining signal, maksimal 3 saran, tanpa skor; Starter reuse; hapus per target/all-world | Detail slot/precedence perlu review |
| DEC-08 | Laporan | Web/filter P0, CSV P1; konfirmasi format dosen | Perlu review |
| DEC-09 | Visual/mascot | Palet dan typography brief, konsep bintang/kompas orisinal | Diputuskan M3 |
| DEC-10 | Environment dan deployment | Satu CI4 app; demo lokal dulu, hosting bila diwajibkan | Diputuskan M4 |
| DEC-11 | Tim dan deadline | Susun jadwal setelah kapasitas dan deadline diketahui | Belum diketahui |
| DEC-12 | Retensi, persetujuan dan reset akun | Demo sintetis; review retensi backup, verifikasi pendamping dan kebijakan hapus | Perlu review sebelum data nyata |
| DEC-13 | Authentication library | Pilih mekanisme resmi CI4 yang kompatibel saat desain teknis | Diputuskan M2/M4 |
| DEC-14 | Quiz lifecycle | Snapshot start, autosave, satu in-progress, resume walau kuis diarsip, submit tanpa timer | Usulan untuk approval |
| DEC-15 | Progres berubah | Denominator published aktif, histori retained, republish ID lama pulihkan completion | Usulan untuk approval |
| DEC-16 | Submission history | Satu induk + satu tabel revisions, reopen wajib alasan, laporan versi aktif | Usulan untuk approval |
| DEC-17 | Format pengumpulan | Checklist §34.2 berdasarkan arahan pengguna; folder sementara, judul BAB dan detail penamaan belum diketahui | Blocker verifikasi poster |
| DEC-18 | Starter dan konten interaktif | Starter menunjuk lesson pertama, skip flag, matching 2–6 pasang, satu aktivitas per lesson dan dua tipe per world | Usulan detail minimum untuk approval |

## 36. Definition of Done

### DoD PRD (tahap saat ini)

- [x] 36 bagian PRD v1.1 tersedia, daftar isi, revision history, requirement ID, user stories, AC, diagram konseptual, risiko dan traceability.
- [x] Prioritas visual/interactive P0, tujuh tahap lesson, Starter, lifecycle akun, edge cases, model data dan checklist pengumpulan diperbarui.
- [x] Scope P0/P1/P2, asumsi dan keputusan terbuka dipisahkan.
- [x] Batasan akses sumber dosen dinyatakan; referensi produk dicantumkan.
- [ ] Poster/link dosen dapat diakses dan diverifikasi; bobot, struktur folder, format laporan dan definisi kelas disepakati.
- [ ] Pemilik produk menyetujui PRD sebelum implementasi.

### DoD aplikasi (belum tercapai)

- [ ] CI4 MVC, PHP dan MySQL terhubung; migration/seed reproducible; minimal lima tabel berelasi.
- [ ] Auth, RBAC, session, validasi, keamanan upload dan akses data lulus pengujian.
- [ ] Admin dapat mengelola konten/kelas/pengguna, publish, menilai tugas dan melihat laporan dari data aktual.
- [ ] Explorer dapat menuntaskan 12 lesson tujuh tahap pada tiga worlds; flashcard/matching, Quick Check, quiz formal, tugas, progres, feedback, Discovery Map, Starter dan rekomendasi berfungsi.
- [ ] First login/reset/change/deactivate/reactivate/delete, snapshot/resume quiz, perubahan denominator, hapus sinyal dan reopen history lulus regresi.
- [ ] Empat halaman inti memenuhi visual P0: maskot orisinal, ilustrasi tiap world, custom CSS dan micro-animation dasar.
- [ ] Semua P0 FR/AC dan NFR gate yang disepakati lulus; defect high/critical tidak terbuka.
- [ ] Responsif, navigasi keyboard, kontras dan reduced-motion diperiksa.
- [ ] Konten/aset orisinal atau berlisensi, data demo sintetis, tidak ada tracking atau kredensial di repo.
- [ ] Traceability, test evidence, demo script dan cadangan lengkap.
- [ ] P1 yang disertakan lulus AC; P1/P2 yang tidak dibuat dilabeli di dokumentasi.

### DoD pengumpulan (belum tercapai)

- [ ] Source code lengkap di GitHub dan akses sesuai instruksi; fresh clone berhasil dijalankan mengikuti README.md.
- [ ] Database MySQL format SQL disertakan, restore diuji tanpa data nyata.
- [ ] ERD, Use Case Diagram dan Activity Diagram sesuai implementasi final.
- [ ] Screenshot aplikasi aktual, termasuk kedua role dan responsivitas.
- [ ] Laporan final BAB I–VI dalam PDF sesuai format resmi dosen.
- [ ] Video demo 5–10 menit dapat diputar dan menunjukkan fitur end-to-end.
- [ ] Presentasi dan demo langsung siap; data seed dan cadangan lokal diuji.
- [ ] Struktur/penamaan folder pengumpulan diverifikasi dengan poster dosen.
- [ ] Dokumentasi kontribusi anggota tersedia jika berkelompok; jika individu, tandai tidak berlaku.
- [ ] Seluruh D-01–28 dan rubrik resmi diperiksa dengan bukti aktual; tidak ada klaim implementasi sebelum diuji.

**Titik berhenti:** dokumen ini merupakan draft PRD v1.1 untuk review. Belum dilakukan instalasi, setup framework, migration, implementasi database ataupun penulisan source code aplikasi.
