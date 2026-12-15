# LearnHub — Learning Content Planning

> Little explorers, endless possibilities.
> Step 02 · Konten pembelajaran dan spesifikasi interaksi · Draft siap review


## 1. Document Information

| Atribut | Keterangan |
| --- | --- |
| Versi | 1.0 — Learning Content (mengacu PRD 1.1) |
| Tanggal | 15 Desember 2026 |
| Proyek | Final Project PBKK |
| Status | Perencanaan, belum diimplementasikan |
| Sumber utama | PRD v1.1 lokal, 965 baris; brief Step 02 |
| Bahasa | Indonesia; English untuk kosakata dan identitas produk |
| Audiens | Usia 9–12, SD 4–6 |
| Konvensi | P0 wajib, P1 setelah stabil, P2 backlog; [U] usulan, [A] asumsi; published pada JSON adalah target seed, bukan status rilis aktual. |

### Daftar isi

- [1. Document Information](#1-document-information)
- [2. Executive Summary](#2-executive-summary)
- [3. Learning Design Principles](#3-learning-design-principles)
- [4. Target Learner Profile](#4-target-learner-profile)
- [5. Curriculum Architecture](#5-curriculum-architecture)
- [6. Learning World Specifications](#6-learning-world-specifications)
- [7. Coding Adventure — Full Learning Content](#7-coding-adventure--full-learning-content)
- [8. English Adventure — Full Learning Content](#8-english-adventure--full-learning-content)
- [9. Little Scientist — Full Learning Content](#9-little-scientist--full-learning-content)
- [10. Flashcard Content](#10-flashcard-content)
- [11. Matching Game Content](#11-matching-game-content)
- [12. Quick Check Question Bank](#12-quick-check-question-bank)
- [13. Formal Quiz Bank](#13-formal-quiz-bank)
- [14. Mini Projects and Assignments](#14-mini-projects-and-assignments)
- [15. Discovery Starter](#15-discovery-starter)
- [16. Interest Discovery Content](#16-interest-discovery-content)
- [17. Storytelling and Mascot Integration](#17-storytelling-and-mascot-integration)
- [18. Visual Asset Inventory](#18-visual-asset-inventory)
- [19. Interaction and Animation Storyboard](#19-interaction-and-animation-storyboard)
- [20. Content Data Specification](#20-content-data-specification)
- [21. Content Quality Assurance](#21-content-quality-assurance)
- [22. PRD Traceability Matrix](#22-prd-traceability-matrix)
- [23. Assumptions and Open Decisions](#23-assumptions-and-open-decisions)
- [24. Definition of Done](#24-definition-of-done)
- [25. References](#25-references)

## 2. Executive Summary

LearnHub membantu anak mencoba berbagai bidang pengetahuan, menikmati aktivitas singkat, dan mengenali ketertarikan yang dapat berubah. Bukan alat pengukur bakat, kemampuan psikologis atau pilihan karier. Paket ini menyediakan naskah learner-facing lengkap, aktivitas, asesmen formatif, metadata internal dan spesifikasi aset. Satu template lesson dan dua renderer P0 cukup untuk tiga world. Tidak ada engine permainan baru, compiler, database, migration, seeder executable, atau kode aplikasi.

| Konten | Jumlah |
| --- | --- |
| worlds | 3 |
| modules | 6 |
| lessons | 12 |
| flashcards | 29 |
| questions | 39 |
| quizzes | 3 |
| challenges | 7 |
| assignments | 3 |
| discovery_starter | 3 |
| assets | 42 |
| Quick Check | 24 |
| Soal formal | 15 |
| Pasangan matching | 26 |
| Tahap lesson | 84 |


## 3. Learning Design Principles

| Prinsip | Penerapan konkret |
| --- | --- |
| Learning through play | Satu flashcard atau matching yang berisi konsep inti setiap lesson. |
| Exploration before specialization | Semua world tetap tersedia; Starter dan feedback opsional. |
| Microlearning | 5–10 menit perkiraan, tanpa timer; satu konsep per lesson. |
| Storytelling | Maskot menemukan teka-teki kecil yang diselesaikan anak. |
| Visual learning | Contoh visual dengan label, alt text, narasi teks setara. |
| Active learning | Pilih, balik, cocokkan, jawab dan periksa pemahaman. |
| Positive reinforcement | Feedback spesifik dan kesempatan mencoba lagi; tanpa hukuman. |
| Curiosity-driven | Pertanyaan pembuka dan pilihan langkah berikutnya. |
| Child-friendly | Kalimat singkat, contoh sehari-hari, tidak menguji kecepatan. |
| Accessible and inclusive | Keyboard/tap, tidak wajib drag, teks dan ikon bukan warna saja, reduced motion. |

Satu konsep inti bukan berarti hanya satu kosakata; satu kelompok kosakata merupakan satu tujuan. Tidak ada syarat skor atau feedback untuk completion. Anak dapat kembali, berhenti atau mengulang.


## 4. Target Learner Profile

Anak pemula kelas 4–6 dengan pengalaman digital dan kemampuan baca yang beragam. Tidak diasumsikan sudah memahami sintaks, tata bahasa kompleks, atau istilah sains. Semua contoh memiliki konteks yang dapat dipahami tanpa mengenali gambar atau warna saja. Sesi dipecah menjadi tujuh panel singkat; gunakan istilah sederhana dahulu. Admin/pengajar mengelola konten dan tugas; akun dibuat dengan pendampingan sesuai PRD. Tidak ada profil publik, chat atau permintaan data sensitif.


## 5. Curriculum Architecture

Learning World → Module → Lesson → Learning Activities → Quick Check → Interest Feedback → Completion. Enam modul, dua lesson per modul. Modul dan world bukan jalur yang mengunci akses; urutan merupakan saran. Satu kuis formal dan satu tugas terkait setiap world, terpisah dari lesson.

| World | Modul | Lesson | Konsep/tujuan | Aktivitas P0 |
| --- | --- | --- | --- | --- |
| WORLD-CODING | MOD-C01 | LES-C01 — Instruksi komputer | Aku bisa memilih instruksi yang jelas untuk robot. | flashcard |
| WORLD-CODING | MOD-C01 | LES-C02 — Algoritma: urutan langkah | Aku bisa mengenali urutan langkah untuk menyelesaikan tugas. | matching |
| WORLD-CODING | MOD-C02 | LES-C03 — Variabel: kotak informasi | Aku bisa membaca nilai terbaru dari variabel bernama. | matching |
| WORLD-CODING | MOD-C02 | LES-C04 — Percabangan jika–maka | Aku bisa memilih aksi berdasarkan kondisi benar atau salah. | matching |
| WORLD-ENGLISH | MOD-E01 | LES-E01 — Greetings: sapaan sehari-hari | Aku bisa memilih sapaan bahasa Inggris sesuai situasi. | flashcard |
| WORLD-ENGLISH | MOD-E01 | LES-E02 — Colors: warna di sekitar kita | Aku bisa mengenali lima kosakata warna bahasa Inggris. | matching |
| WORLD-ENGLISH | MOD-E02 | LES-E03 — Animals: kenali hewan | Aku bisa mengenali lima nama hewan dalam bahasa Inggris. | flashcard |
| WORLD-ENGLISH | MOD-E02 | LES-E04 — Daily Actions: kata kerja sehari-hari | Aku bisa menghubungkan kata kerja Inggris dengan aktivitas sehari-hari. | matching |
| WORLD-SCIENCE | MOD-S01 | LES-S01 — Bagian tumbuhan | Aku bisa mencocokkan empat bagian tumbuhan berbunga dengan fungsi utamanya. | matching |
| WORLD-SCIENCE | MOD-S01 | LES-S02 — Habitat hewan | Aku bisa mengenali habitat yang sesuai untuk contoh hewan tertentu. | flashcard |
| WORLD-SCIENCE | MOD-S02 | LES-S03 — Planet di tata surya | Aku bisa mengenali delapan planet dan urutannya dari Matahari. | flashcard |
| WORLD-SCIENCE | MOD-S02 | LES-S04 — Perubahan wujud air | Aku bisa mengenali mencair, membeku, menguap, dan mengembun. | matching |

**P1:** ordering dan coding grid dapat menambah latihan setelah P0 stabil; tidak dibuat sebagai konten wajib. Perulangan, angka, objek, grammar lebih luas dan lingkungan merupakan backlog pengayaan. Tidak ada materi tambahan yang mengubah kurikulum MVP.


## 6. Learning World Specifications

### WORLD-CODING — Coding Adventure

**Display title:** Petualangan Coding  
**Tagline:** Satu langkah, satu penemuan!  
**Course card:** Beri instruksi, susun langkah, dan pecahkan teka-teki logika.  
**World Detail:** Bersama maskot, jelajahi bagaimana komputer mengikuti instruksi, menyusun langkah, menyimpan informasi, dan memilih aksi. Tidak perlu mengetik kode.  
**Level:** Pemula usia 9–12 tahun (SD kelas 4–6)  
**Accent color (usulan):** #7864DB  
**Ilustrasi utama:** Robot bulat, kartu panah, kotak nilai dan jalan bercabang  
**Karakter pendukung:** Maskot LearnHub yang sama; memakai aksesori tematik sederhana.  
**Discovery Starter:** START-C  
**Mini project:** ASG-CODING  
**Alasan eksplorasi minat:** Anak dapat mencoba apakah ia menikmati menyusun langkah dan memecahkan teka-teki.  

**Durasi:** 20–40 menit untuk empat lesson, di luar kuis, tugas dan pengulangan.

**Learning objectives dan outcomes (target, bukan klaim):**
- Mengenali instruksi yang jelas
- Menjelaskan urutan algoritma
- Membaca nilai variabel sederhana
- Memilih aksi berdasarkan kondisi

**Aktivitas:** flashcard dan matching.

| Module ID | Modul | Lesson IDs |
| --- | --- | --- |
| MOD-C01 | Cara Komputer Bekerja | LES-C01, LES-C02 |
| MOD-C02 | Logika Dasar | LES-C03, LES-C04 |

### WORLD-ENGLISH — English Adventure

**Display title:** Petualangan Bahasa Inggris  
**Tagline:** Kata kecil, cerita besar!  
**Course card:** Sapa teman, kenali warna, hewan, dan aktivitas dalam bahasa Inggris.  
**World Detail:** Jelajahi kata dan ungkapan yang sering ditemui sehari-hari melalui gambar, kartu, dan percakapan singkat.  
**Level:** Pemula usia 9–12 tahun (SD kelas 4–6)  
**Accent color (usulan):** #FFDA79  
**Ilustrasi utama:** Gelembung percakapan, pensil warna, hewan dan buku  
**Karakter pendukung:** Maskot LearnHub yang sama; memakai aksesori tematik sederhana.  
**Discovery Starter:** START-E  
**Mini project:** ASG-ENGLISH  
**Alasan eksplorasi minat:** Anak dapat mengeksplorasi rasa ingin tahu terhadap bahasa dan komunikasi.  

**Durasi:** 20–40 menit untuk empat lesson, di luar kuis, tugas dan pengulangan.

**Learning objectives dan outcomes (target, bukan klaim):**
- Memilih sapaan sesuai situasi
- Mengenali lima kata warna
- Mengenali lima nama hewan
- Mengenali kata kerja sehari-hari

**Aktivitas:** flashcard dan matching.

| Module ID | Modul | Lesson IDs |
| --- | --- | --- |
| MOD-E01 | Hello, World! | LES-E01, LES-E02 |
| MOD-E02 | My Everyday World | LES-E03, LES-E04 |

### WORLD-SCIENCE — Little Scientist

**Display title:** Ilmuwan Cilik  
**Tagline:** Amati, tanyakan, temukan!  
**Course card:** Kenali tumbuhan, rumah hewan, planet, dan perubahan wujud air.  
**World Detail:** Lihat dunia dengan rasa ingin tahu: dari tanaman di kebun hingga planet di tata surya dan air di sekitar kita. Semua aktivitas berbasis layar.  
**Level:** Pemula usia 9–12 tahun (SD kelas 4–6)  
**Accent color (usulan):** #CDEBC3  
**Ilustrasi utama:** Tanaman, habitat, planet dan tetesan air  
**Karakter pendukung:** Maskot LearnHub yang sama; memakai aksesori tematik sederhana.  
**Discovery Starter:** START-S  
**Mini project:** ASG-SCIENCE  
**Alasan eksplorasi minat:** Anak dapat melihat apakah ia menikmati mengamati dan menjelaskan fenomena alam.  

**Durasi:** 20–40 menit untuk empat lesson, di luar kuis, tugas dan pengulangan.

**Learning objectives dan outcomes (target, bukan klaim):**
- Menghubungkan bagian tumbuhan dan fungsi
- Mengenali habitat contoh hewan
- Menyebut urutan delapan planet
- Mengenali perubahan wujud air

**Aktivitas:** flashcard dan matching.

| Module ID | Modul | Lesson IDs |
| --- | --- | --- |
| MOD-S01 | Living Things | LES-S01, LES-S02 |
| MOD-S02 | Explore Nature | LES-S03, LES-S04 |


## 7. Coding Adventure — Full Learning Content

### LES-C01 — Instruksi komputer

**Metadata admin:** WORLD-CODING / MOD-C01; urutan 1; 5–10 menit; P0; level pemula; target seed published setelah validasi; rujukan R2; attachment tidak diperlukan.

#### 1. Let's Discover! — learner-facing

**Kalau robot ingin maju satu langkah, apa yang harus kita katakan?**

Maskot menemukan robot kecil di pintu Coding Adventure. Robot hanya bergerak sesuai perintah yang ia kenali. Ayo bantu robot membaca kartu!

Tujuan: Aku bisa memilih instruksi yang jelas untuk robot.

#### 2. Learn Something New — learner-facing

Instruksi adalah perintah untuk melakukan sesuatu. Ketika kita menulis program, kita memberi komputer instruksi yang dapat dimengerti oleh programnya.

Komputer tidak otomatis mengetahui apa yang kita maksud. Perintah perlu jelas dan cocok dengan aturan yang tersedia. Dalam permainan ini, robot mengenal perintah Maju 1 langkah, Belok kanan, Belok kiri, dan Berhenti.

Maju 1 langkah berarti bergerak ke satu kotak di depan robot. Belok berarti mengubah arah hadap, bukan berpindah kotak. Berhenti berarti tidak melanjutkan gerakan. Perintah "Pergi ke sana" belum jelas karena robot belum diberi tahu tujuan.

#### 3. See How It Works — learner-facing dan visual brief

**Robot di jalur kotak**

Robot menghadap atas. Kartu Maju 1 langkah membuat robot berpindah satu kotak ke atas. Kartu Belok kanan membuat robot tetap di kotak yang sama dan menghadap kanan.

Visual: Dua panel grid 3×3 dengan posisi awal dan hasil masing-masing; panah menunjukkan arah hadap.  
Alt text: Robot maju satu kotak pada panel pertama; pada panel kedua robot tetap di kotak dan menghadap kanan.  
Expected understanding: Aku bisa memilih instruksi yang jelas untuk robot.

#### 4. Let's Play! — learner-facing

**Balik kartu: Instruksi komputer** (ACT-C01-FC)

Baca sisi depan. Coba pikirkan jawabannya, lalu pilih Balik kartu. Lihat sisi belakang, lalu pilih Berikutnya. Kamu boleh mengulang kartu.

**Spesifikasi interaksi dan data internal:**

| ID | Sisi depan | Sisi belakang |
| --- | --- | --- |
| FC-C01-01 | Maju 1 langkah | Pindah satu kotak ke depan sesuai arah hadap. |
| FC-C01-02 | Belok kanan | Ubah arah hadap ke kanan tanpa pindah kotak. |
| FC-C01-03 | Belok kiri | Ubah arah hadap ke kiri tanpa pindah kotak. |
| FC-C01-04 | Berhenti | Tidak melanjutkan gerakan. |
| FC-C01-05 | Pergi ke sana | Belum jelas jika tujuan tidak dijelaskan. |

**Tipe:** flashcard  
**Tujuan:** Aku bisa memilih instruksi yang jelas untuk robot.  
**Expected answer:** Lihat sisi belakang setiap kartu; tidak ada skor.  
**Feedback sukses:** Kamu sudah menjelajahi kartu! Boleh mengulang atau lanjut.  
**Feedback retry:** Kamu bisa membalik kartu lagi kapan saja.  
**Kondisi selesai:** Semua kartu telah dibuka minimal sekali untuk indikator aktivitas; tidak mengunci lesson.  
**Perilaku interaksi:** Satu kartu per tampilan, tombol Balik, Sebelumnya, Berikutnya; counter kartu. Reset kunjungan saat Ulangi. Tidak menyimpan skor.  
**Aksesibilitas:** Tombol native, Enter/Space, sisi aktif dibaca screen reader, tanpa animasi saat reduced motion.  

#### 5. Quick Check — learner-facing + kunci internal

Pilih satu jawaban. Baca penjelasan dan coba lagi jika mau. Tidak ada nilai kuis formal.

**Q-C01-01 — Perintah mana yang paling jelas untuk maju satu kotak?**  
- A. Pergi ke sana
- B. Maju 1 langkah
- C. Lakukan sesuatu
- D. Jalan sesukamu

Kunci internal: **B**. Maju 1 langkah menyebut tindakan dan jumlah langkah.  
Feedback salah: Belum tepat. Maju 1 langkah menyebut tindakan dan jumlah langkah. Coba lagi jika mau.  
Level: dasar; lesson: LES-C01; tujuan: Aku bisa memilih instruksi yang jelas untuk robot.

**Q-C01-02 — Apa yang terjadi ketika robot menerima Belok kanan?**  
- A. Pindah dua kotak
- B. Berhenti selamanya
- C. Mengubah arah hadap ke kanan
- D. Menghadap kiri

Kunci internal: **C**. Belok hanya mengubah arah hadap, bukan lokasi.  
Feedback salah: Belum tepat. Belok hanya mengubah arah hadap, bukan lokasi. Coba lagi jika mau.  
Level: dasar; lesson: LES-C01; tujuan: Aku bisa memilih instruksi yang jelas untuk robot.

#### 6. How Was It? — learner-facing

Bagaimana rasanya memberi instruksi yang jelas kepada robot?

Seru banget! / Cukup seru. / Belum tertarik. / Lewati. Pilihan ini sukarela; bukan penilaian.

#### 7. Adventure Complete! — learner-facing

Terima kasih sudah menjelajah! Instruksi yang jelas membantu komputer melakukan tindakan yang dimaksud.

Coba lesson berikutnya jika kamu mau.

Tombol: **Selesaikan materi** → setelah sukses: **Lanjut belajar** (target LES-C02) / **Kembali ke Explore Worlds**.

**Backend/data:** Material tujuh tahap; parent published; referensi aktivitas dan practice valid; feedback per material opsional; completion unik per user/material; no quiz attempt dari practice. Simpan completion saat Selesaikan materi diterima backend; idempoten, tidak bergantung hasil atau feedback. Jika gagal, tampilkan Coba lagi. Konten teks, asset ID, activity ID, question IDs, prompt dan target next ada di lessons.json. Jangan expose metadata jawaban formal.

### LES-C02 — Algoritma: urutan langkah

**Metadata admin:** WORLD-CODING / MOD-C01; urutan 2; 5–10 menit; P0; level pemula; target seed published setelah validasi; rujukan R2; attachment tidak diperlukan.

#### 1. Let's Discover! — learner-facing

**Apa yang terjadi jika kamu menutup tas sebelum memasukkan buku?**

Maskot akan berangkat ke perpustakaan, tetapi kartu petunjuk menyiapkan tas berantakan.

Tujuan: Aku bisa mengenali urutan langkah untuk menyelesaikan tugas.

#### 2. Learn Something New — learner-facing

Algoritma adalah serangkaian langkah yang jelas untuk menyelesaikan suatu tugas. Langkahnya memiliki awal dan akhir.

Urutan bisa penting. Untuk menyiapkan tas yang masih tertutup: buka tas, masukkan buku, lalu tutup tas. Kalau tas ditutup sebelum buku masuk, tugas belum selesai.

Komputer juga dapat menjalankan langkah dalam urutan yang kita tentukan. Tugas yang sama kadang punya lebih dari satu urutan yang berhasil; pilih langkah yang sesuai keadaan awal dan tujuan.

#### 3. See How It Works — learner-facing dan visual brief

**Tiga langkah menyiapkan tas**

Mulai dari tas tertutup dan buku di meja. 1. Buka tas. 2. Masukkan buku. 3. Tutup tas. Hasil: buku berada di dalam tas yang tertutup.

Visual: Tiga panel tas tertutup lalu terbuka, buku masuk, tas ditutup; panah dan angka 1–3.  
Alt text: Langkah pertama buka tas, kedua masukkan buku, ketiga tutup tas.  
Expected understanding: Aku bisa mengenali urutan langkah untuk menyelesaikan tugas.

#### 4. Let's Play! — learner-facing

**Temukan pasangan: Algoritma: urutan langkah** (CH-C02-01)

Pilih satu kartu di kiri, lalu pilih pasangan yang cocok di kanan. Kalau belum cocok, coba pasangan lain. Cocokkan semua kartu jika kamu mau.

**Spesifikasi interaksi dan data internal:**

| Item kiri | Pasangan kanan (kunci internal) |
| --- | --- |
| Langkah 1 | Buka tas |
| Langkah 2 | Masukkan buku |
| Langkah 3 | Tutup tas |

**Tipe:** matching  
**Tujuan:** Aku bisa mengenali urutan langkah untuk menyelesaikan tugas.  
**Expected answer:** Lihat correct_pairs pada challenges.json (internal).  
**Feedback sukses:** Semua pasangan sudah cocok! Kamu boleh lanjut.  
**Feedback retry:** Belum cocok. Baca petunjuk pada kedua kartu, lalu coba lagi.  
**Kondisi selesai:** Seluruh pasangan unik benar, divalidasi server untuk status aktivitas. Tidak menjadi syarat skor atau kunci lesson.  
**Perilaku interaksi:** Acak urutan kanan; pilih/deselect kiri dan kanan; feedback cocok/tidak setelah validasi, pasangan benar ditandai teks dan ikon, bukan warna saja. Tombol Ulangi membuat percobaan baru. Versi challenge berubah: reload.  
**Aksesibilitas:** Klik/tap atau Tab dan Enter/Space; status pasangan diumumkan aria-live; tanpa drag; layout bertumpuk di mobile.  

#### 5. Quick Check — learner-facing + kunci internal

Pilih satu jawaban. Baca penjelasan dan coba lagi jika mau. Tidak ada nilai kuis formal.

**Q-C02-01 — Apa arti algoritma dalam pelajaran ini?**  
- A. Warna komputer
- B. Nama robot
- C. Serangkaian langkah untuk menyelesaikan tugas
- D. Satu gambar tanpa petunjuk

Kunci internal: **C**. Algoritma memuat langkah jelas untuk mencapai tujuan.  
Feedback salah: Belum tepat. Algoritma memuat langkah jelas untuk mencapai tujuan. Coba lagi jika mau.  
Level: dasar; lesson: LES-C02; tujuan: Aku bisa mengenali urutan langkah untuk menyelesaikan tugas.

**Q-C02-02 — Tas masih tertutup. Apa yang dilakukan sebelum memasukkan buku?**  
- A. Buka tas
- B. Tutup tas
- C. Simpan tas di lemari
- D. Hitung warna buku

Kunci internal: **A**. Tas perlu dibuka dahulu agar buku dapat dimasukkan.  
Feedback salah: Belum tepat. Tas perlu dibuka dahulu agar buku dapat dimasukkan. Coba lagi jika mau.  
Level: dasar; lesson: LES-C02; tujuan: Aku bisa mengenali urutan langkah untuk menyelesaikan tugas.

#### 6. How Was It? — learner-facing

Apakah kamu menikmati menyusun langkah?

Seru banget! / Cukup seru. / Belum tertarik. / Lewati. Pilihan ini sukarela; bukan penilaian.

#### 7. Adventure Complete! — learner-facing

Terima kasih sudah menjelajah! Algoritma berisi langkah yang teratur untuk mencapai tujuan.

Coba lesson berikutnya jika kamu mau.

Tombol: **Selesaikan materi** → setelah sukses: **Lanjut belajar** (target LES-C03) / **Kembali ke Explore Worlds**.

**Backend/data:** Material tujuh tahap; parent published; referensi aktivitas dan practice valid; feedback per material opsional; completion unik per user/material; no quiz attempt dari practice. Simpan completion saat Selesaikan materi diterima backend; idempoten, tidak bergantung hasil atau feedback. Jika gagal, tampilkan Coba lagi. Konten teks, asset ID, activity ID, question IDs, prompt dan target next ada di lessons.json. Jangan expose metadata jawaban formal.

### LES-C03 — Variabel: kotak informasi

**Metadata admin:** WORLD-CODING / MOD-C02; urutan 1; 5–10 menit; P0; level pemula; target seed published setelah validasi; rujukan R2; attachment tidak diperlukan.

#### 1. Let's Discover! — learner-facing

**Bagaimana permainan mengingat jumlah bintang yang sudah kamu kumpulkan?**

Maskot mempunyai kotak berlabel bintang, energi, dan nama_robot. Ia ingin mengetahui isi kotak terbaru.

Tujuan: Aku bisa membaca nilai terbaru dari variabel bernama.

#### 2. Learn Something New — learner-facing

Variabel adalah tempat bernama untuk menyimpan suatu nilai dalam program. Bayangkan kotak berlabel yang bisa dibaca komputer. Label adalah nama variabel; isinya adalah nilai.

Contoh: bintang berisi 2, energi berisi 5, dan nama_robot berisi Riko. Ketiganya menyimpan informasi berbeda.

Nilai variabel dapat diganti. Jika bintang berisi 2 lalu diubah menjadi 3, nilai terbarunya adalah 3. Nama kotak tetap bintang. Analogi kotak membantu kita membayangkan nilai, bukan berarti komputer memiliki kotak sungguhan.

#### 3. See How It Works — learner-facing dan visual brief

**Kotak bintang diperbarui**

Panel awal: bintang = 2. Setelah mendapat satu bintang, program mengganti nilai menjadi 3. Saat dibaca lagi, bintang berisi 3; angka lama bukan nilai aktif.

Visual: Tiga kotak berlabel bintang, energi, nama_robot; panel sebelum dan sesudah khusus bintang.  
Alt text: Kotak bintang berubah dari 2 menjadi 3, sementara label bintang tetap sama.  
Expected understanding: Aku bisa membaca nilai terbaru dari variabel bernama.

#### 4. Let's Play! — learner-facing

**Temukan pasangan: Variabel: kotak informasi** (CH-C03-01)

Pilih satu kartu di kiri, lalu pilih pasangan yang cocok di kanan. Kalau belum cocok, coba pasangan lain. Cocokkan semua kartu jika kamu mau.

**Spesifikasi interaksi dan data internal:**

| Item kiri | Pasangan kanan (kunci internal) |
| --- | --- |
| bintang | 3 |
| energi | 5 |
| nama_robot | Riko |

**Tipe:** matching  
**Tujuan:** Aku bisa membaca nilai terbaru dari variabel bernama.  
**Expected answer:** Lihat correct_pairs pada challenges.json (internal).  
**Feedback sukses:** Semua pasangan sudah cocok! Kamu boleh lanjut.  
**Feedback retry:** Belum cocok. Baca petunjuk pada kedua kartu, lalu coba lagi.  
**Kondisi selesai:** Seluruh pasangan unik benar, divalidasi server untuk status aktivitas. Tidak menjadi syarat skor atau kunci lesson.  
**Perilaku interaksi:** Acak urutan kanan; pilih/deselect kiri dan kanan; feedback cocok/tidak setelah validasi, pasangan benar ditandai teks dan ikon, bukan warna saja. Tombol Ulangi membuat percobaan baru. Versi challenge berubah: reload.  
**Aksesibilitas:** Klik/tap atau Tab dan Enter/Space; status pasangan diumumkan aria-live; tanpa drag; layout bertumpuk di mobile.  

#### 5. Quick Check — learner-facing + kunci internal

Pilih satu jawaban. Baca penjelasan dan coba lagi jika mau. Tidak ada nilai kuis formal.

**Q-C03-01 — Pada contoh bintang = 3, apa nama variabelnya?**  
- A. 3
- B. Riko
- C. bintang
- D. energi

Kunci internal: **C**. Nama variabel adalah bintang; 3 adalah nilai.  
Feedback salah: Belum tepat. Nama variabel adalah bintang; 3 adalah nilai. Coba lagi jika mau.  
Level: dasar; lesson: LES-C03; tujuan: Aku bisa membaca nilai terbaru dari variabel bernama.

**Q-C03-02 — Nilai bintang mula-mula 2, kemudian diganti 4. Apa nilai terbaru?**  
- A. 2
- B. 4
- C. 6
- D. bintang

Kunci internal: **B**. Nilai lama diganti dengan 4, bukan dijumlahkan.  
Feedback salah: Belum tepat. Nilai lama diganti dengan 4, bukan dijumlahkan. Coba lagi jika mau.  
Level: dasar; lesson: LES-C03; tujuan: Aku bisa membaca nilai terbaru dari variabel bernama.

#### 6. How Was It? — learner-facing

Bagaimana rasanya mencari isi kotak informasi?

Seru banget! / Cukup seru. / Belum tertarik. / Lewati. Pilihan ini sukarela; bukan penilaian.

#### 7. Adventure Complete! — learner-facing

Terima kasih sudah menjelajah! Variabel memiliki nama dan nilai yang dapat berubah.

Coba lesson berikutnya jika kamu mau.

Tombol: **Selesaikan materi** → setelah sukses: **Lanjut belajar** (target LES-C04) / **Kembali ke Explore Worlds**.

**Backend/data:** Material tujuh tahap; parent published; referensi aktivitas dan practice valid; feedback per material opsional; completion unik per user/material; no quiz attempt dari practice. Simpan completion saat Selesaikan materi diterima backend; idempoten, tidak bergantung hasil atau feedback. Jika gagal, tampilkan Coba lagi. Konten teks, asset ID, activity ID, question IDs, prompt dan target next ada di lessons.json. Jangan expose metadata jawaban formal.

### LES-C04 — Percabangan jika–maka

**Metadata admin:** WORLD-CODING / MOD-C02; urutan 2; 5–10 menit; P0; level pemula; target seed published setelah validasi; rujukan R2; attachment tidak diperlukan.

#### 1. Let's Discover! — learner-facing

**Kalau pintu virtual terbuka, bolehkah robot maju?**

Di ujung jalan, maskot melihat pintu virtual. Robot harus memeriksa keadaannya sebelum bergerak.

Tujuan: Aku bisa memilih aksi berdasarkan kondisi benar atau salah.

#### 2. Learn Something New — learner-facing

Percabangan membantu program memilih tindakan berdasarkan kondisi. Kondisi adalah pertanyaan yang jawabannya bisa benar atau salah.

Contoh aturan: jika pintu terbuka, maka maju. Jika tidak terbuka, maka tunggu. Program memeriksa kondisi sebelum memilih salah satu tindakan.

Kita dapat memakai aturan lain: jika lampu virtual hijau, maka jalan; jika tidak, berhenti. Dalam contoh ini hanya ada dua kemungkinan. Tindakan mengikuti aturan yang kita buat, bukan tebakan robot.

#### 3. See How It Works — learner-facing dan visual brief

**Pintu virtual**

Pada gambar pertama pintu terbuka: kondisi benar, robot maju. Pada gambar kedua pintu tertutup: kondisi salah, robot menunggu.

Visual: Dua panel pintu virtual terbuka dan tertutup, teks kondisi dan hasil.  
Alt text: Pintu terbuka menghasilkan maju; pintu tertutup menghasilkan tunggu.  
Expected understanding: Aku bisa memilih aksi berdasarkan kondisi benar atau salah.

#### 4. Let's Play! — learner-facing

**Temukan pasangan: Percabangan jika–maka** (CH-C04-01)

Pilih satu kartu di kiri, lalu pilih pasangan yang cocok di kanan. Kalau belum cocok, coba pasangan lain. Cocokkan semua kartu jika kamu mau.

**Spesifikasi interaksi dan data internal:**

| Item kiri | Pasangan kanan (kunci internal) |
| --- | --- |
| Pintu terbuka | Maju |
| Pintu tertutup | Tunggu |

**Tipe:** matching  
**Tujuan:** Aku bisa memilih aksi berdasarkan kondisi benar atau salah.  
**Expected answer:** Lihat correct_pairs pada challenges.json (internal).  
**Feedback sukses:** Semua pasangan sudah cocok! Kamu boleh lanjut.  
**Feedback retry:** Belum cocok. Baca petunjuk pada kedua kartu, lalu coba lagi.  
**Kondisi selesai:** Seluruh pasangan unik benar, divalidasi server untuk status aktivitas. Tidak menjadi syarat skor atau kunci lesson.  
**Perilaku interaksi:** Acak urutan kanan; pilih/deselect kiri dan kanan; feedback cocok/tidak setelah validasi, pasangan benar ditandai teks dan ikon, bukan warna saja. Tombol Ulangi membuat percobaan baru. Versi challenge berubah: reload.  
**Aksesibilitas:** Klik/tap atau Tab dan Enter/Space; status pasangan diumumkan aria-live; tanpa drag; layout bertumpuk di mobile.  

#### 5. Quick Check — learner-facing + kunci internal

Pilih satu jawaban. Baca penjelasan dan coba lagi jika mau. Tidak ada nilai kuis formal.

**Q-C04-01 — Kondisi "pintu terbuka" salah. Menurut aturan, robot harus apa?**  
- A. Maju
- B. Belok kiri
- C. Tunggu
- D. Mengganti warna

Kunci internal: **C**. Jika pintu tidak terbuka, aturan memilih tunggu.  
Feedback salah: Belum tepat. Jika pintu tidak terbuka, aturan memilih tunggu. Coba lagi jika mau.  
Level: dasar; lesson: LES-C04; tujuan: Aku bisa memilih aksi berdasarkan kondisi benar atau salah.

**Q-C04-02 — Dalam "jika pintu terbuka, maka maju", mana kondisinya?**  
- A. Maju
- B. Pintu terbuka
- C. Robot
- D. Kotak

Kunci internal: **B**. Pintu terbuka adalah keadaan yang diperiksa.  
Feedback salah: Belum tepat. Pintu terbuka adalah keadaan yang diperiksa. Coba lagi jika mau.  
Level: dasar; lesson: LES-C04; tujuan: Aku bisa memilih aksi berdasarkan kondisi benar atau salah.

#### 6. How Was It? — learner-facing

Apakah memilih tindakan berdasarkan kondisi terasa menarik?

Seru banget! / Cukup seru. / Belum tertarik. / Lewati. Pilihan ini sukarela; bukan penilaian.

#### 7. Adventure Complete! — learner-facing

Terima kasih sudah menjelajah! Percabangan memilih tindakan berdasarkan hasil pemeriksaan kondisi.

Jika ingin, lihat kuis atau tugas world ini, atau jelajahi world lain.

Tombol: **Selesaikan materi** → setelah sukses: **Lanjut belajar** (target detail world) / **Kembali ke Explore Worlds**.

**Backend/data:** Material tujuh tahap; parent published; referensi aktivitas dan practice valid; feedback per material opsional; completion unik per user/material; no quiz attempt dari practice. Simpan completion saat Selesaikan materi diterima backend; idempoten, tidak bergantung hasil atau feedback. Jika gagal, tampilkan Coba lagi. Konten teks, asset ID, activity ID, question IDs, prompt dan target next ada di lessons.json. Jangan expose metadata jawaban formal.


## 8. English Adventure — Full Learning Content

### LES-E01 — Greetings: sapaan sehari-hari

**Metadata admin:** WORLD-ENGLISH / MOD-E01; urutan 1; 5–10 menit; P0; level pemula; target seed published setelah validasi; rujukan R3; attachment tidak diperlukan.

#### 1. Let's Discover! — learner-facing

**Bagaimana menyapa teman di pagi hari dengan bahasa Inggris?**

Maskot bertemu teman baru pada pagi hari, lalu berpisah setelah belajar. Setiap momen punya ungkapan yang cocok.

Tujuan: Aku bisa memilih sapaan bahasa Inggris sesuai situasi.

#### 2. Learn Something New — learner-facing

Greeting adalah sapaan. Hello berarti halo dan bisa digunakan ketika bertemu seseorang. Hi juga berarti hai, biasanya terdengar lebih santai.

Good morning berarti selamat pagi. Good afternoon berarti selamat siang atau sore, sebelum malam. Good evening berarti selamat malam saat menyapa.

Goodbye berarti sampai jumpa ketika berpisah. Good night berarti selamat malam saat akan tidur atau berpisah pada malam hari, bukan sapaan biasa saat baru bertemu.

Contoh: "Good morning!" saat bertemu pagi hari. "Hello, Riko!" saat bertemu teman. "Goodbye!" saat pulang.

#### 3. See How It Works — learner-facing dan visual brief

**Sapa di waktu yang tepat**

Pagi: dua teman bertemu dan berkata Good morning! Malam: baru bertemu dan berkata Good evening! Saat berpisah: Goodbye!

Visual: Tiga panel suasana matahari pagi, langit malam dan lambaian perpisahan; waktu diberi label teks.  
Alt text: Dua anak menyapa di pagi hari, menyapa saat malam, lalu melambaikan tangan saat berpisah.  
Expected understanding: Aku bisa memilih sapaan bahasa Inggris sesuai situasi.

#### 4. Let's Play! — learner-facing

**Balik kartu: Greetings: sapaan sehari-hari** (ACT-E01-FC)

Baca sisi depan. Coba pikirkan jawabannya, lalu pilih Balik kartu. Lihat sisi belakang, lalu pilih Berikutnya. Kamu boleh mengulang kartu.

**Spesifikasi interaksi dan data internal:**

| ID | Sisi depan | Sisi belakang |
| --- | --- | --- |
| FC-E01-01 | Hello / Hi | Halo / Hai, ketika bertemu. |
| FC-E01-02 | Good morning | Selamat pagi. |
| FC-E01-03 | Good afternoon | Selamat siang atau sore. |
| FC-E01-04 | Good evening | Selamat malam saat menyapa. |
| FC-E01-05 | Goodbye | Sampai jumpa saat berpisah. |
| FC-E01-06 | Good night | Selamat malam saat akan tidur atau berpisah pada malam hari. |

**Tipe:** flashcard  
**Tujuan:** Aku bisa memilih sapaan bahasa Inggris sesuai situasi.  
**Expected answer:** Lihat sisi belakang setiap kartu; tidak ada skor.  
**Feedback sukses:** Kamu sudah menjelajahi kartu! Boleh mengulang atau lanjut.  
**Feedback retry:** Kamu bisa membalik kartu lagi kapan saja.  
**Kondisi selesai:** Semua kartu telah dibuka minimal sekali untuk indikator aktivitas; tidak mengunci lesson.  
**Perilaku interaksi:** Satu kartu per tampilan, tombol Balik, Sebelumnya, Berikutnya; counter kartu. Reset kunjungan saat Ulangi. Tidak menyimpan skor.  
**Aksesibilitas:** Tombol native, Enter/Space, sisi aktif dibaca screen reader, tanpa animasi saat reduced motion.  

#### 5. Quick Check — learner-facing + kunci internal

Pilih satu jawaban. Baca penjelasan dan coba lagi jika mau. Tidak ada nilai kuis formal.

**Q-E01-01 — Kamu bertemu teman pada pagi hari. Sapaan khusus yang cocok?**  
- A. Goodbye
- B. Good morning
- C. Good night
- D. Good evening

Kunci internal: **B**. Good morning digunakan untuk menyapa pada pagi hari.  
Feedback salah: Belum tepat. Good morning digunakan untuk menyapa pada pagi hari. Coba lagi jika mau.  
Level: dasar; lesson: LES-E01; tujuan: Aku bisa memilih sapaan bahasa Inggris sesuai situasi.

**Q-E01-02 — Apa ungkapan untuk berpisah setelah belajar?**  
- A. Good morning
- B. Hello
- C. Goodbye
- D. Good afternoon

Kunci internal: **C**. Goodbye berarti sampai jumpa saat berpisah.  
Feedback salah: Belum tepat. Goodbye berarti sampai jumpa saat berpisah. Coba lagi jika mau.  
Level: dasar; lesson: LES-E01; tujuan: Aku bisa memilih sapaan bahasa Inggris sesuai situasi.

#### 6. How Was It? — learner-facing

Bagaimana rasanya mencoba sapaan bahasa Inggris?

Seru banget! / Cukup seru. / Belum tertarik. / Lewati. Pilihan ini sukarela; bukan penilaian.

#### 7. Adventure Complete! — learner-facing

Terima kasih sudah menjelajah! Sapaan bahasa Inggris dapat dipilih sesuai waktu dan situasi.

Coba lesson berikutnya jika kamu mau.

Tombol: **Selesaikan materi** → setelah sukses: **Lanjut belajar** (target LES-E02) / **Kembali ke Explore Worlds**.

**Backend/data:** Material tujuh tahap; parent published; referensi aktivitas dan practice valid; feedback per material opsional; completion unik per user/material; no quiz attempt dari practice. Simpan completion saat Selesaikan materi diterima backend; idempoten, tidak bergantung hasil atau feedback. Jika gagal, tampilkan Coba lagi. Konten teks, asset ID, activity ID, question IDs, prompt dan target next ada di lessons.json. Jangan expose metadata jawaban formal.

### LES-E02 — Colors: warna di sekitar kita

**Metadata admin:** WORLD-ENGLISH / MOD-E01; urutan 2; 5–10 menit; P0; level pemula; target seed published setelah validasi; rujukan R3; attachment tidak diperlukan.

#### 1. Let's Discover! — learner-facing

**Apa nama warna merah dalam bahasa Inggris?**

Maskot menemukan kotak pensil warna. Ayo baca nama setiap warna bersama-sama.

Tujuan: Aku bisa mengenali lima kosakata warna bahasa Inggris.

#### 2. Learn Something New — learner-facing

Colors berarti warna. Red = merah, blue = biru, yellow = kuning, green = hijau, dan purple = ungu.

Kata warna membantu kita menjelaskan benda. Misalnya a red apple berarti sebuah apel merah. A blue bag berarti sebuah tas biru.

Kamu bisa mengatakan "It is green." untuk benda yang berwarna hijau. Pada ilustrasi, nama warna juga ditulis dengan teks supaya kita tidak hanya mengandalkan penglihatan warna.

#### 3. See How It Works — learner-facing dan visual brief

**Kotak pensil warna**

Lima pensil diberi label merah/red, biru/blue, kuning/yellow, hijau/green, ungu/purple. Coba sebutkan nama Inggris pensil hijau: green.

Visual: Lima swatch/pensil dengan label dua bahasa, kontras tinggi dan bentuk sama.  
Alt text: Pensil merah red, biru blue, kuning yellow, hijau green, dan ungu purple.  
Expected understanding: Aku bisa mengenali lima kosakata warna bahasa Inggris.

#### 4. Let's Play! — learner-facing

**Temukan pasangan: Colors: warna di sekitar kita** (CH-E02-01)

Pilih satu kartu di kiri, lalu pilih pasangan yang cocok di kanan. Kalau belum cocok, coba pasangan lain. Cocokkan semua kartu jika kamu mau.

**Spesifikasi interaksi dan data internal:**

| Item kiri | Pasangan kanan (kunci internal) |
| --- | --- |
| Merah | red |
| Biru | blue |
| Kuning | yellow |
| Hijau | green |
| Ungu | purple |

**Tipe:** matching  
**Tujuan:** Aku bisa mengenali lima kosakata warna bahasa Inggris.  
**Expected answer:** Lihat correct_pairs pada challenges.json (internal).  
**Feedback sukses:** Semua pasangan sudah cocok! Kamu boleh lanjut.  
**Feedback retry:** Belum cocok. Baca petunjuk pada kedua kartu, lalu coba lagi.  
**Kondisi selesai:** Seluruh pasangan unik benar, divalidasi server untuk status aktivitas. Tidak menjadi syarat skor atau kunci lesson.  
**Perilaku interaksi:** Acak urutan kanan; pilih/deselect kiri dan kanan; feedback cocok/tidak setelah validasi, pasangan benar ditandai teks dan ikon, bukan warna saja. Tombol Ulangi membuat percobaan baru. Versi challenge berubah: reload.  
**Aksesibilitas:** Klik/tap atau Tab dan Enter/Space; status pasangan diumumkan aria-live; tanpa drag; layout bertumpuk di mobile.  

#### 5. Quick Check — learner-facing + kunci internal

Pilih satu jawaban. Baca penjelasan dan coba lagi jika mau. Tidak ada nilai kuis formal.

**Q-E02-01 — Apa bahasa Inggris untuk kuning?**  
- A. green
- B. red
- C. yellow
- D. purple

Kunci internal: **C**. Yellow berarti kuning.  
Feedback salah: Belum tepat. Yellow berarti kuning. Coba lagi jika mau.  
Level: dasar; lesson: LES-E02; tujuan: Aku bisa mengenali lima kosakata warna bahasa Inggris.

**Q-E02-02 — A blue bag artinya ...**  
- A. Tas hijau
- B. Tas biru
- C. Tas ungu
- D. Tas merah

Kunci internal: **B**. Blue berarti biru, bag berarti tas.  
Feedback salah: Belum tepat. Blue berarti biru, bag berarti tas. Coba lagi jika mau.  
Level: dasar; lesson: LES-E02; tujuan: Aku bisa mengenali lima kosakata warna bahasa Inggris.

#### 6. How Was It? — learner-facing

Apakah kamu ingin mengenal lebih banyak kata warna?

Seru banget! / Cukup seru. / Belum tertarik. / Lewati. Pilihan ini sukarela; bukan penilaian.

#### 7. Adventure Complete! — learner-facing

Terima kasih sudah menjelajah! Lima kata warna: red, blue, yellow, green, purple.

Coba lesson berikutnya jika kamu mau.

Tombol: **Selesaikan materi** → setelah sukses: **Lanjut belajar** (target LES-E03) / **Kembali ke Explore Worlds**.

**Backend/data:** Material tujuh tahap; parent published; referensi aktivitas dan practice valid; feedback per material opsional; completion unik per user/material; no quiz attempt dari practice. Simpan completion saat Selesaikan materi diterima backend; idempoten, tidak bergantung hasil atau feedback. Jika gagal, tampilkan Coba lagi. Konten teks, asset ID, activity ID, question IDs, prompt dan target next ada di lessons.json. Jangan expose metadata jawaban formal.

### LES-E03 — Animals: kenali hewan

**Metadata admin:** WORLD-ENGLISH / MOD-E02; urutan 1; 5–10 menit; P0; level pemula; target seed published setelah validasi; rujukan R3; attachment tidak diperlukan.

#### 1. Let's Discover! — learner-facing

**Kalau kucing disebut cat, apa bahasa Inggris untuk kelinci?**

Maskot mengunjungi galeri hewan dengan lima gambar. Semua hewan adalah ilustrasi, bukan hewan yang perlu kita dekati.

Tujuan: Aku bisa mengenali lima nama hewan dalam bahasa Inggris.

#### 2. Learn Something New — learner-facing

Animals berarti hewan. Cat berarti kucing, dog berarti anjing, bird berarti burung, fish berarti ikan, dan rabbit berarti kelinci.

Kamu bisa memakai "This is a cat." untuk mengatakan "Ini seekor kucing." Contoh lain: "This is a bird." berarti "Ini seekor burung."

Lihat ciri pada ilustrasi: rabbit punya telinga panjang pada contoh ini, bird punya sayap, fish hidup di air pada contoh ini. Kita belajar nama hewan, bukan menghafal semua ciri hewan.

#### 3. See How It Works — learner-facing dan visual brief

**Galeri hewan**

Lima gambar dengan label cat, dog, bird, fish, rabbit. Maskot menunjuk gambar ikan dan berkata "This is a fish."

Visual: Lima kartu hewan vektor dengan label Indonesia dan Inggris; karakter sederhana tanpa stereotip.  
Alt text: Kucing cat, anjing dog, burung bird, ikan fish, kelinci rabbit.  
Expected understanding: Aku bisa mengenali lima nama hewan dalam bahasa Inggris.

#### 4. Let's Play! — learner-facing

**Balik kartu: Animals: kenali hewan** (ACT-E03-FC)

Baca sisi depan. Coba pikirkan jawabannya, lalu pilih Balik kartu. Lihat sisi belakang, lalu pilih Berikutnya. Kamu boleh mengulang kartu.

**Spesifikasi interaksi dan data internal:**

| ID | Sisi depan | Sisi belakang |
| --- | --- | --- |
| FC-E03-01 | Kucing | cat |
| FC-E03-02 | Anjing | dog |
| FC-E03-03 | Burung | bird |
| FC-E03-04 | Ikan | fish |
| FC-E03-05 | Kelinci | rabbit |

**Tipe:** flashcard  
**Tujuan:** Aku bisa mengenali lima nama hewan dalam bahasa Inggris.  
**Expected answer:** Lihat sisi belakang setiap kartu; tidak ada skor.  
**Feedback sukses:** Kamu sudah menjelajahi kartu! Boleh mengulang atau lanjut.  
**Feedback retry:** Kamu bisa membalik kartu lagi kapan saja.  
**Kondisi selesai:** Semua kartu telah dibuka minimal sekali untuk indikator aktivitas; tidak mengunci lesson.  
**Perilaku interaksi:** Satu kartu per tampilan, tombol Balik, Sebelumnya, Berikutnya; counter kartu. Reset kunjungan saat Ulangi. Tidak menyimpan skor.  
**Aksesibilitas:** Tombol native, Enter/Space, sisi aktif dibaca screen reader, tanpa animasi saat reduced motion.  

#### 5. Quick Check — learner-facing + kunci internal

Pilih satu jawaban. Baca penjelasan dan coba lagi jika mau. Tidak ada nilai kuis formal.

**Q-E03-01 — Apa bahasa Inggris kelinci?**  
- A. fish
- B. cat
- C. dog
- D. rabbit

Kunci internal: **D**. Rabbit berarti kelinci.  
Feedback salah: Belum tepat. Rabbit berarti kelinci. Coba lagi jika mau.  
Level: dasar; lesson: LES-E03; tujuan: Aku bisa mengenali lima nama hewan dalam bahasa Inggris.

**Q-E03-02 — This is a bird. artinya ...**  
- A. Ini seekor ikan.
- B. Ini seekor burung.
- C. Ini seekor kucing.
- D. Ini seekor anjing.

Kunci internal: **B**. Bird berarti burung.  
Feedback salah: Belum tepat. Bird berarti burung. Coba lagi jika mau.  
Level: dasar; lesson: LES-E03; tujuan: Aku bisa mengenali lima nama hewan dalam bahasa Inggris.

#### 6. How Was It? — learner-facing

Apakah kamu suka mengenali nama hewan dalam bahasa Inggris?

Seru banget! / Cukup seru. / Belum tertarik. / Lewati. Pilihan ini sukarela; bukan penilaian.

#### 7. Adventure Complete! — learner-facing

Terima kasih sudah menjelajah! Kita mengenal cat, dog, bird, fish, dan rabbit.

Coba lesson berikutnya jika kamu mau.

Tombol: **Selesaikan materi** → setelah sukses: **Lanjut belajar** (target LES-E04) / **Kembali ke Explore Worlds**.

**Backend/data:** Material tujuh tahap; parent published; referensi aktivitas dan practice valid; feedback per material opsional; completion unik per user/material; no quiz attempt dari practice. Simpan completion saat Selesaikan materi diterima backend; idempoten, tidak bergantung hasil atau feedback. Jika gagal, tampilkan Coba lagi. Konten teks, asset ID, activity ID, question IDs, prompt dan target next ada di lessons.json. Jangan expose metadata jawaban formal.

### LES-E04 — Daily Actions: kata kerja sehari-hari

**Metadata admin:** WORLD-ENGLISH / MOD-E02; urutan 2; 5–10 menit; P0; level pemula; target seed published setelah validasi; rujukan R3; attachment tidak diperlukan.

#### 1. Let's Discover! — learner-facing

**Bagaimana mengatakan membaca dalam bahasa Inggris?**

Maskot punya lima kartu kegiatan sehari-hari: makan, minum, membaca, menulis, dan tidur.

Tujuan: Aku bisa menghubungkan kata kerja Inggris dengan aktivitas sehari-hari.

#### 2. Learn Something New — learner-facing

Daily actions berarti kegiatan sehari-hari. Eat = makan, drink = minum, read = membaca, write = menulis, sleep = tidur.

Kata kerja menyatakan tindakan. Kita bisa mengatakan "I read." yang berarti "Aku membaca." "I drink water." berarti "Aku minum air."

Kata I berarti aku. Untuk menyatakan kegiatan sederhana pada contoh ini, gunakan I diikuti kata kerja: I eat, I write, I sleep. Kamu tidak perlu mempelajari perubahan kata kerja yang lebih rumit sekarang.

#### 3. See How It Works — learner-facing dan visual brief

**Kegiatan maskot**

Maskot membaca buku: I read. Maskot menulis di kertas: I write. Maskot minum air: I drink water.

Visual: Tiga panel maskot membaca buku, menulis dan minum; label kegiatan dengan teks.  
Alt text: Maskot membaca buku, menulis di kertas, lalu minum air.  
Expected understanding: Aku bisa menghubungkan kata kerja Inggris dengan aktivitas sehari-hari.

#### 4. Let's Play! — learner-facing

**Temukan pasangan: Daily Actions: kata kerja sehari-hari** (CH-E04-01)

Pilih satu kartu di kiri, lalu pilih pasangan yang cocok di kanan. Kalau belum cocok, coba pasangan lain. Cocokkan semua kartu jika kamu mau.

**Spesifikasi interaksi dan data internal:**

| Item kiri | Pasangan kanan (kunci internal) |
| --- | --- |
| Makan | eat |
| Minum | drink |
| Membaca | read |
| Menulis | write |
| Tidur | sleep |

**Tipe:** matching  
**Tujuan:** Aku bisa menghubungkan kata kerja Inggris dengan aktivitas sehari-hari.  
**Expected answer:** Lihat correct_pairs pada challenges.json (internal).  
**Feedback sukses:** Semua pasangan sudah cocok! Kamu boleh lanjut.  
**Feedback retry:** Belum cocok. Baca petunjuk pada kedua kartu, lalu coba lagi.  
**Kondisi selesai:** Seluruh pasangan unik benar, divalidasi server untuk status aktivitas. Tidak menjadi syarat skor atau kunci lesson.  
**Perilaku interaksi:** Acak urutan kanan; pilih/deselect kiri dan kanan; feedback cocok/tidak setelah validasi, pasangan benar ditandai teks dan ikon, bukan warna saja. Tombol Ulangi membuat percobaan baru. Versi challenge berubah: reload.  
**Aksesibilitas:** Klik/tap atau Tab dan Enter/Space; status pasangan diumumkan aria-live; tanpa drag; layout bertumpuk di mobile.  

#### 5. Quick Check — learner-facing + kunci internal

Pilih satu jawaban. Baca penjelasan dan coba lagi jika mau. Tidak ada nilai kuis formal.

**Q-E04-01 — Apa bahasa Inggris untuk membaca?**  
- A. sleep
- B. read
- C. write
- D. drink

Kunci internal: **B**. Read berarti membaca.  
Feedback salah: Belum tepat. Read berarti membaca. Coba lagi jika mau.  
Level: dasar; lesson: LES-E04; tujuan: Aku bisa menghubungkan kata kerja Inggris dengan aktivitas sehari-hari.

**Q-E04-02 — I write. berarti ...**  
- A. Aku menulis.
- B. Aku makan.
- C. Aku tidur.
- D. Aku minum.

Kunci internal: **A**. Write berarti menulis.  
Feedback salah: Belum tepat. Write berarti menulis. Coba lagi jika mau.  
Level: dasar; lesson: LES-E04; tujuan: Aku bisa menghubungkan kata kerja Inggris dengan aktivitas sehari-hari.

#### 6. How Was It? — learner-facing

Bagaimana rasanya mengenali kata kerja sehari-hari?

Seru banget! / Cukup seru. / Belum tertarik. / Lewati. Pilihan ini sukarela; bukan penilaian.

#### 7. Adventure Complete! — learner-facing

Terima kasih sudah menjelajah! Kata kerja eat, drink, read, write, sleep menyatakan tindakan.

Jika ingin, lihat kuis atau tugas world ini, atau jelajahi world lain.

Tombol: **Selesaikan materi** → setelah sukses: **Lanjut belajar** (target detail world) / **Kembali ke Explore Worlds**.

**Backend/data:** Material tujuh tahap; parent published; referensi aktivitas dan practice valid; feedback per material opsional; completion unik per user/material; no quiz attempt dari practice. Simpan completion saat Selesaikan materi diterima backend; idempoten, tidak bergantung hasil atau feedback. Jika gagal, tampilkan Coba lagi. Konten teks, asset ID, activity ID, question IDs, prompt dan target next ada di lessons.json. Jangan expose metadata jawaban formal.


## 9. Little Scientist — Full Learning Content

### LES-S01 — Bagian tumbuhan

**Metadata admin:** WORLD-SCIENCE / MOD-S01; urutan 1; 5–10 menit; P0; level pemula; target seed published setelah validasi; rujukan R4; attachment tidak diperlukan.

#### 1. Let's Discover! — learner-facing

**Bagian mana dari tanaman yang mengambil air dari tanah?**

Maskot melihat tanaman berbunga di kebun ilustrasi. Mari kenali bagian-bagiannya tanpa mencabut tanaman.

Tujuan: Aku bisa mencocokkan empat bagian tumbuhan berbunga dengan fungsi utamanya.

#### 2. Learn Something New — learner-facing

Tumbuhan berbunga mempunyai bagian yang bekerja bersama. Pada contoh tanaman ini, akar berada di tanah. Akar menyerap air dan mineral serta membantu tanaman tetap kokoh.

Batang menopang tumbuhan dan menyalurkan air ke bagian lain. Daun biasanya menangkap cahaya; dengan cahaya, air dan karbon dioksida, daun dapat membuat makanan berupa gula.

Bunga membantu tumbuhan berbunga berkembang biak, antara lain dalam pembentukan biji setelah proses yang sesuai. Tidak semua tumbuhan punya bunga, dan tidak semua akar berada di bawah tanah. Kita memakai contoh tanaman berbunga yang umum.

#### 3. See How It Works — learner-facing dan visual brief

**Tanaman dalam empat label**

Lihat tanaman berbunga. Akar di tanah menyerap air. Batang membawa air ke atas. Daun memanfaatkan cahaya untuk membuat makanan. Bunga berperan dalam pembentukan biji.

Visual: Diagram potongan tanaman berbunga di tanah dengan empat garis penunjuk; panah air dari akar ke batang.  
Alt text: Akar di bawah tanah, batang tegak, daun di sisi batang, bunga di ujung.  
Expected understanding: Aku bisa mencocokkan empat bagian tumbuhan berbunga dengan fungsi utamanya.

#### 4. Let's Play! — learner-facing

**Temukan pasangan: Bagian tumbuhan** (CH-S01-01)

Pilih satu kartu di kiri, lalu pilih pasangan yang cocok di kanan. Kalau belum cocok, coba pasangan lain. Cocokkan semua kartu jika kamu mau.

**Spesifikasi interaksi dan data internal:**

| Item kiri | Pasangan kanan (kunci internal) |
| --- | --- |
| Akar | Menyerap air dan mineral dari tanah |
| Batang | Menopang dan menyalurkan air |
| Daun | Memanfaatkan cahaya untuk membuat makanan |
| Bunga | Membantu proses pembentukan biji |

**Tipe:** matching  
**Tujuan:** Aku bisa mencocokkan empat bagian tumbuhan berbunga dengan fungsi utamanya.  
**Expected answer:** Lihat correct_pairs pada challenges.json (internal).  
**Feedback sukses:** Semua pasangan sudah cocok! Kamu boleh lanjut.  
**Feedback retry:** Belum cocok. Baca petunjuk pada kedua kartu, lalu coba lagi.  
**Kondisi selesai:** Seluruh pasangan unik benar, divalidasi server untuk status aktivitas. Tidak menjadi syarat skor atau kunci lesson.  
**Perilaku interaksi:** Acak urutan kanan; pilih/deselect kiri dan kanan; feedback cocok/tidak setelah validasi, pasangan benar ditandai teks dan ikon, bukan warna saja. Tombol Ulangi membuat percobaan baru. Versi challenge berubah: reload.  
**Aksesibilitas:** Klik/tap atau Tab dan Enter/Space; status pasangan diumumkan aria-live; tanpa drag; layout bertumpuk di mobile.  

#### 5. Quick Check — learner-facing + kunci internal

Pilih satu jawaban. Baca penjelasan dan coba lagi jika mau. Tidak ada nilai kuis formal.

**Q-S01-01 — Bagian yang menyerap air dan mineral dari tanah pada contoh?**  
- A. Daun
- B. Bunga
- C. Akar
- D. Batang

Kunci internal: **C**. Akar pada tanaman contoh menyerap air dan mineral.  
Feedback salah: Belum tepat. Akar pada tanaman contoh menyerap air dan mineral. Coba lagi jika mau.  
Level: dasar; lesson: LES-S01; tujuan: Aku bisa mencocokkan empat bagian tumbuhan berbunga dengan fungsi utamanya.

**Q-S01-02 — Bagian mana yang biasanya menggunakan cahaya untuk membuat makanan?**  
- A. Batang
- B. Akar
- C. Bunga
- D. Daun

Kunci internal: **D**. Daun biasanya menjadi tempat utama tumbuhan membuat gula dengan bantuan cahaya.  
Feedback salah: Belum tepat. Daun biasanya menjadi tempat utama tumbuhan membuat gula dengan bantuan cahaya. Coba lagi jika mau.  
Level: dasar; lesson: LES-S01; tujuan: Aku bisa mencocokkan empat bagian tumbuhan berbunga dengan fungsi utamanya.

#### 6. How Was It? — learner-facing

Apakah kamu menikmati mengamati bagian tumbuhan?

Seru banget! / Cukup seru. / Belum tertarik. / Lewati. Pilihan ini sukarela; bukan penilaian.

#### 7. Adventure Complete! — learner-facing

Terima kasih sudah menjelajah! Akar, batang, daun, dan bunga memiliki fungsi berbeda yang saling mendukung.

Coba lesson berikutnya jika kamu mau.

Tombol: **Selesaikan materi** → setelah sukses: **Lanjut belajar** (target LES-S02) / **Kembali ke Explore Worlds**.

**Backend/data:** Material tujuh tahap; parent published; referensi aktivitas dan practice valid; feedback per material opsional; completion unik per user/material; no quiz attempt dari practice. Simpan completion saat Selesaikan materi diterima backend; idempoten, tidak bergantung hasil atau feedback. Jika gagal, tampilkan Coba lagi. Konten teks, asset ID, activity ID, question IDs, prompt dan target next ada di lessons.json. Jangan expose metadata jawaban formal.

### LES-S02 — Habitat hewan

**Metadata admin:** WORLD-SCIENCE / MOD-S01; urutan 2; 5–10 menit; P0; level pemula; target seed published setelah validasi; rujukan R5; attachment tidak diperlukan.

#### 1. Let's Discover! — learner-facing

**Mengapa ikan karang dan unta hidup di tempat berbeda?**

Maskot membuka peta tiga lingkungan: laut, padang rumput, dan gurun. Setiap tempat mempunyai kondisi berbeda.

Tujuan: Aku bisa mengenali habitat yang sesuai untuk contoh hewan tertentu.

#### 2. Learn Something New — learner-facing

Habitat adalah lingkungan tempat makhluk hidup tinggal dan memperoleh kebutuhan seperti makanan, air, ruang, dan perlindungan. Habitat bukan hanya rumah atau sarang.

Contoh: ikan badut dapat hidup di terumbu karang di laut; ia berasosiasi dengan anemon laut. Jerapah banyak hidup di sabana atau padang rumput berpohon, tempat ia dapat mencari daun. Unta dromedari mampu hidup di lingkungan gurun yang kering.

Satu jenis lingkungan dapat dihuni banyak hewan. Seekor hewan juga dapat menggunakan lebih dari satu habitat yang sesuai. Jangan memindahkan atau mendekati hewan liar untuk mencoba pelajaran ini; cukup gunakan gambar.

#### 3. See How It Works — learner-facing dan visual brief

**Tiga tempat tinggal**

Ikan badut berada di lingkungan terumbu karang laut. Jerapah mencari daun di sabana berpohon. Unta dromedari berada di gurun. Perhatikan perbedaan lingkungan, bukan sekadar bentuk hewannya.

Visual: Tiga panel habitat laut dengan anemon, sabana dengan pohon, gurun kering; label tiap habitat dan hewan.  
Alt text: Ikan badut di laut berkarang, jerapah di sabana berpohon, unta dromedari di gurun.  
Expected understanding: Aku bisa mengenali habitat yang sesuai untuk contoh hewan tertentu.

#### 4. Let's Play! — learner-facing

**Balik kartu: Habitat hewan** (ACT-S02-FC)

Baca sisi depan. Coba pikirkan jawabannya, lalu pilih Balik kartu. Lihat sisi belakang, lalu pilih Berikutnya. Kamu boleh mengulang kartu.

**Spesifikasi interaksi dan data internal:**

| ID | Sisi depan | Sisi belakang |
| --- | --- | --- |
| FC-S02-01 | Habitat | Lingkungan tempat makhluk hidup memenuhi kebutuhan hidupnya. |
| FC-S02-02 | Ikan badut | Terumbu karang di laut. |
| FC-S02-03 | Jerapah | Sabana atau padang rumput berpohon. |
| FC-S02-04 | Unta dromedari | Lingkungan gurun yang kering. |
| FC-S02-05 | Kebutuhan habitat | Makanan, air, ruang dan perlindungan. |

**Tipe:** flashcard  
**Tujuan:** Aku bisa mengenali habitat yang sesuai untuk contoh hewan tertentu.  
**Expected answer:** Lihat sisi belakang setiap kartu; tidak ada skor.  
**Feedback sukses:** Kamu sudah menjelajahi kartu! Boleh mengulang atau lanjut.  
**Feedback retry:** Kamu bisa membalik kartu lagi kapan saja.  
**Kondisi selesai:** Semua kartu telah dibuka minimal sekali untuk indikator aktivitas; tidak mengunci lesson.  
**Perilaku interaksi:** Satu kartu per tampilan, tombol Balik, Sebelumnya, Berikutnya; counter kartu. Reset kunjungan saat Ulangi. Tidak menyimpan skor.  
**Aksesibilitas:** Tombol native, Enter/Space, sisi aktif dibaca screen reader, tanpa animasi saat reduced motion.  

#### 5. Quick Check — learner-facing + kunci internal

Pilih satu jawaban. Baca penjelasan dan coba lagi jika mau. Tidak ada nilai kuis formal.

**Q-S02-01 — Apa yang dimaksud habitat?**  
- A. Nama makanan hewan
- B. Lingkungan tempat makhluk hidup tinggal
- C. Warna hewan
- D. Ukuran hewan

Kunci internal: **B**. Habitat adalah lingkungan yang menyediakan kebutuhan hidup.  
Feedback salah: Belum tepat. Habitat adalah lingkungan yang menyediakan kebutuhan hidup. Coba lagi jika mau.  
Level: dasar; lesson: LES-S02; tujuan: Aku bisa mengenali habitat yang sesuai untuk contoh hewan tertentu.

**Q-S02-02 — Contoh habitat ikan badut pada materi adalah ...**  
- A. Gurun
- B. Sabana
- C. Terumbu karang laut
- D. Puncak gunung bersalju

Kunci internal: **C**. Ikan badut pada contoh hidup di lingkungan terumbu karang laut.  
Feedback salah: Belum tepat. Ikan badut pada contoh hidup di lingkungan terumbu karang laut. Coba lagi jika mau.  
Level: dasar; lesson: LES-S02; tujuan: Aku bisa mengenali habitat yang sesuai untuk contoh hewan tertentu.

#### 6. How Was It? — learner-facing

Apakah kamu tertarik mencari tahu tentang tempat hidup hewan?

Seru banget! / Cukup seru. / Belum tertarik. / Lewati. Pilihan ini sukarela; bukan penilaian.

#### 7. Adventure Complete! — learner-facing

Terima kasih sudah menjelajah! Habitat menyediakan kondisi dan kebutuhan yang sesuai bagi makhluk hidup.

Coba lesson berikutnya jika kamu mau.

Tombol: **Selesaikan materi** → setelah sukses: **Lanjut belajar** (target LES-S03) / **Kembali ke Explore Worlds**.

**Backend/data:** Material tujuh tahap; parent published; referensi aktivitas dan practice valid; feedback per material opsional; completion unik per user/material; no quiz attempt dari practice. Simpan completion saat Selesaikan materi diterima backend; idempoten, tidak bergantung hasil atau feedback. Jika gagal, tampilkan Coba lagi. Konten teks, asset ID, activity ID, question IDs, prompt dan target next ada di lessons.json. Jangan expose metadata jawaban formal.

### LES-S03 — Planet di tata surya

**Metadata admin:** WORLD-SCIENCE / MOD-S02; urutan 1; 5–10 menit; P0; level pemula; target seed published setelah validasi; rujukan R6; attachment tidak diperlukan.

#### 1. Let's Discover! — learner-facing

**Planet apa yang paling dekat dengan Matahari?**

Maskot membuka peta luar angkasa. Peta menunjukkan planet-planet yang mengelilingi Matahari.

Tujuan: Aku bisa mengenali delapan planet dan urutannya dari Matahari.

#### 2. Learn Something New — learner-facing

Matahari adalah bintang. Planet mengelilingi Matahari pada jalur yang disebut orbit. Bumi adalah salah satu planet dan tempat kita tinggal.

Tata surya memiliki delapan planet. Dari yang paling dekat ke Matahari: Merkurius, Venus, Bumi, Mars, Jupiter, Saturnus, Uranus, Neptunus.

Merkurius paling dekat dan Neptunus paling jauh dari Matahari di antara delapan planet. Jupiter adalah planet terbesar. Saturnus terkenal dengan cincin yang tampak jelas. Pluto adalah planet katai, bukan satu dari delapan planet utama.

Gambar urutan planet hanya membantu mengenali posisi; ukuran planet dan jaraknya tidak mengikuti skala sebenarnya.

#### 3. See How It Works — learner-facing dan visual brief

**Peta delapan planet**

Baca urutan dari Matahari ke luar. Bumi berada pada urutan ke-3; Mars ke-4. Setelah Jupiter adalah Saturnus. Gunakan daftar berangka jika gambar terlalu kecil.

Visual: Matahari di kiri; delapan planet berjajar berlabel nomor 1–8; catatan tidak berskala; hindari orbit yang tampak saling bertabrakan.  
Alt text: Urutan: Merkurius, Venus, Bumi, Mars, Jupiter, Saturnus, Uranus, Neptunus.  
Expected understanding: Aku bisa mengenali delapan planet dan urutannya dari Matahari.

#### 4. Let's Play! — learner-facing

**Balik kartu: Planet di tata surya** (ACT-S03-FC)

Baca sisi depan. Coba pikirkan jawabannya, lalu pilih Balik kartu. Lihat sisi belakang, lalu pilih Berikutnya. Kamu boleh mengulang kartu.

**Spesifikasi interaksi dan data internal:**

| ID | Sisi depan | Sisi belakang |
| --- | --- | --- |
| FC-S03-01 | Planet ke-1 | Merkurius |
| FC-S03-02 | Planet ke-2 | Venus |
| FC-S03-03 | Planet ke-3 | Bumi |
| FC-S03-04 | Planet ke-4 | Mars |
| FC-S03-05 | Planet ke-5 | Jupiter |
| FC-S03-06 | Planet ke-6 | Saturnus |
| FC-S03-07 | Planet ke-7 | Uranus |
| FC-S03-08 | Planet ke-8 | Neptunus |

**Tipe:** flashcard  
**Tujuan:** Aku bisa mengenali delapan planet dan urutannya dari Matahari.  
**Expected answer:** Lihat sisi belakang setiap kartu; tidak ada skor.  
**Feedback sukses:** Kamu sudah menjelajahi kartu! Boleh mengulang atau lanjut.  
**Feedback retry:** Kamu bisa membalik kartu lagi kapan saja.  
**Kondisi selesai:** Semua kartu telah dibuka minimal sekali untuk indikator aktivitas; tidak mengunci lesson.  
**Perilaku interaksi:** Satu kartu per tampilan, tombol Balik, Sebelumnya, Berikutnya; counter kartu. Reset kunjungan saat Ulangi. Tidak menyimpan skor.  
**Aksesibilitas:** Tombol native, Enter/Space, sisi aktif dibaca screen reader, tanpa animasi saat reduced motion.  

#### 5. Quick Check — learner-facing + kunci internal

Pilih satu jawaban. Baca penjelasan dan coba lagi jika mau. Tidak ada nilai kuis formal.

**Q-S03-01 — Planet ke-3 dari Matahari adalah ...**  
- A. Mars
- B. Bumi
- C. Venus
- D. Jupiter

Kunci internal: **B**. Bumi berada setelah Merkurius dan Venus.  
Feedback salah: Belum tepat. Bumi berada setelah Merkurius dan Venus. Coba lagi jika mau.  
Level: dasar; lesson: LES-S03; tujuan: Aku bisa mengenali delapan planet dan urutannya dari Matahari.

**Q-S03-02 — Ada berapa planet utama di tata surya?**  
- A. 7
- B. 9
- C. 10
- D. 8

Kunci internal: **D**. Ada delapan planet utama; Pluto termasuk planet katai.  
Feedback salah: Belum tepat. Ada delapan planet utama; Pluto termasuk planet katai. Coba lagi jika mau.  
Level: dasar; lesson: LES-S03; tujuan: Aku bisa mengenali delapan planet dan urutannya dari Matahari.

#### 6. How Was It? — learner-facing

Apakah kamu menikmati menjelajahi peta planet?

Seru banget! / Cukup seru. / Belum tertarik. / Lewati. Pilihan ini sukarela; bukan penilaian.

#### 7. Adventure Complete! — learner-facing

Terima kasih sudah menjelajah! Tata surya memiliki delapan planet dengan urutan tertentu dari Matahari.

Coba lesson berikutnya jika kamu mau.

Tombol: **Selesaikan materi** → setelah sukses: **Lanjut belajar** (target LES-S04) / **Kembali ke Explore Worlds**.

**Backend/data:** Material tujuh tahap; parent published; referensi aktivitas dan practice valid; feedback per material opsional; completion unik per user/material; no quiz attempt dari practice. Simpan completion saat Selesaikan materi diterima backend; idempoten, tidak bergantung hasil atau feedback. Jika gagal, tampilkan Coba lagi. Konten teks, asset ID, activity ID, question IDs, prompt dan target next ada di lessons.json. Jangan expose metadata jawaban formal.

### LES-S04 — Perubahan wujud air

**Metadata admin:** WORLD-SCIENCE / MOD-S02; urutan 2; 5–10 menit; P0; level pemula; target seed published setelah validasi; rujukan R7; R8; attachment tidak diperlukan.

#### 1. Let's Discover! — learner-facing

**Ke mana perginya es ketika mencair?**

Maskot melihat gambar es, gelas air, dan tetes air di bagian luar gelas dingin. Semua perubahan dapat dipelajari dari ilustrasi.

Tujuan: Aku bisa mengenali mencair, membeku, menguap, dan mengembun.

#### 2. Learn Something New — learner-facing

Air dapat berbentuk padat (es), cair (air), dan gas (uap air). Uap air tidak terlihat; kabut yang tampak terdiri dari tetes air kecil. Pada perubahan wujud, zatnya tetap air.

Mencair berarti padat menjadi cair, misalnya es berubah menjadi air ketika menerima panas. Membeku berarti cair menjadi padat, misalnya air berubah menjadi es ketika didinginkan cukup jauh.

Menguap berarti cair menjadi gas, misalnya air pada kain basah berkurang saat mengering. Menguap dapat terjadi tanpa mendidih. Mengembun berarti gas menjadi cair, misalnya uap air dari udara membentuk tetesan di luar gelas dingin.

Tidak perlu memanaskan air atau menyentuh benda panas. Kita cukup mengamati ilustrasi.

#### 3. See How It Works — learner-facing dan visual brief

**Empat perubahan**

Es → air: mencair. Air → es: membeku. Air → uap air: menguap. Uap air → tetesan air: mengembun. Tetes luar gelas dingin berasal dari uap air di udara, bukan air yang menembus gelas.

Visual: Diagram tiga wujud dengan empat panah berlabel; uap air digambarkan sebagai ikon garis putus-putus dengan catatan tidak terlihat.  
Alt text: Es menjadi air dan sebaliknya; air menjadi uap air dan sebaliknya.  
Expected understanding: Aku bisa mengenali mencair, membeku, menguap, dan mengembun.

#### 4. Let's Play! — learner-facing

**Temukan pasangan: Perubahan wujud air** (CH-S04-01)

Pilih satu kartu di kiri, lalu pilih pasangan yang cocok di kanan. Kalau belum cocok, coba pasangan lain. Cocokkan semua kartu jika kamu mau.

**Spesifikasi interaksi dan data internal:**

| Item kiri | Pasangan kanan (kunci internal) |
| --- | --- |
| Padat → cair | Mencair |
| Cair → padat | Membeku |
| Cair → gas | Menguap |
| Gas → cair | Mengembun |

**Tipe:** matching  
**Tujuan:** Aku bisa mengenali mencair, membeku, menguap, dan mengembun.  
**Expected answer:** Lihat correct_pairs pada challenges.json (internal).  
**Feedback sukses:** Semua pasangan sudah cocok! Kamu boleh lanjut.  
**Feedback retry:** Belum cocok. Baca petunjuk pada kedua kartu, lalu coba lagi.  
**Kondisi selesai:** Seluruh pasangan unik benar, divalidasi server untuk status aktivitas. Tidak menjadi syarat skor atau kunci lesson.  
**Perilaku interaksi:** Acak urutan kanan; pilih/deselect kiri dan kanan; feedback cocok/tidak setelah validasi, pasangan benar ditandai teks dan ikon, bukan warna saja. Tombol Ulangi membuat percobaan baru. Versi challenge berubah: reload.  
**Aksesibilitas:** Klik/tap atau Tab dan Enter/Space; status pasangan diumumkan aria-live; tanpa drag; layout bertumpuk di mobile.  

#### 5. Quick Check — learner-facing + kunci internal

Pilih satu jawaban. Baca penjelasan dan coba lagi jika mau. Tidak ada nilai kuis formal.

**Q-S04-01 — Es berubah menjadi air cair. Perubahannya disebut ...**  
- A. Menguap
- B. Mengembun
- C. Membeku
- D. Mencair

Kunci internal: **D**. Mencair adalah perubahan dari padat menjadi cair.  
Feedback salah: Belum tepat. Mencair adalah perubahan dari padat menjadi cair. Coba lagi jika mau.  
Level: dasar; lesson: LES-S04; tujuan: Aku bisa mengenali mencair, membeku, menguap, dan mengembun.

**Q-S04-02 — Tetes air terbentuk dari uap air di udara pada permukaan gelas dingin. Ini disebut ...**  
- A. Mengembun
- B. Membeku
- C. Mencair
- D. Menguap

Kunci internal: **A**. Mengembun adalah perubahan gas menjadi cair.  
Feedback salah: Belum tepat. Mengembun adalah perubahan gas menjadi cair. Coba lagi jika mau.  
Level: dasar; lesson: LES-S04; tujuan: Aku bisa mengenali mencair, membeku, menguap, dan mengembun.

#### 6. How Was It? — learner-facing

Apakah kamu tertarik memahami perubahan air di sekitar kita?

Seru banget! / Cukup seru. / Belum tertarik. / Lewati. Pilihan ini sukarela; bukan penilaian.

#### 7. Adventure Complete! — learner-facing

Terima kasih sudah menjelajah! Air dapat berubah wujud melalui mencair, membeku, menguap, dan mengembun.

Jika ingin, lihat kuis atau tugas world ini, atau jelajahi world lain.

Tombol: **Selesaikan materi** → setelah sukses: **Lanjut belajar** (target detail world) / **Kembali ke Explore Worlds**.

**Backend/data:** Material tujuh tahap; parent published; referensi aktivitas dan practice valid; feedback per material opsional; completion unik per user/material; no quiz attempt dari practice. Simpan completion saat Selesaikan materi diterima backend; idempoten, tidak bergantung hasil atau feedback. Jika gagal, tampilkan Coba lagi. Konten teks, asset ID, activity ID, question IDs, prompt dan target next ada di lessons.json. Jangan expose metadata jawaban formal.


## 10. Flashcard Content

Flashcard bersifat latihan tanpa nilai, sisi belakang adalah jawaban edukatif yang boleh ditampilkan saat balik. Ilustrasi contoh dipakai ulang, bukan satu file baru untuk tiap kartu. Semua kartu tersedia di lesson terkait.

| ID | World / lesson | Front | Back | Aset contoh | Tujuan |
| --- | --- | --- | --- | --- | --- |
| FC-C01-01 | WORLD-CODING / LES-C01 | Maju 1 langkah | Pindah satu kotak ke depan sesuai arah hadap. | ASSET-C01 | Aku bisa memilih instruksi yang jelas untuk robot. |
| FC-C01-02 | WORLD-CODING / LES-C01 | Belok kanan | Ubah arah hadap ke kanan tanpa pindah kotak. | ASSET-C01 | Aku bisa memilih instruksi yang jelas untuk robot. |
| FC-C01-03 | WORLD-CODING / LES-C01 | Belok kiri | Ubah arah hadap ke kiri tanpa pindah kotak. | ASSET-C01 | Aku bisa memilih instruksi yang jelas untuk robot. |
| FC-C01-04 | WORLD-CODING / LES-C01 | Berhenti | Tidak melanjutkan gerakan. | ASSET-C01 | Aku bisa memilih instruksi yang jelas untuk robot. |
| FC-C01-05 | WORLD-CODING / LES-C01 | Pergi ke sana | Belum jelas jika tujuan tidak dijelaskan. | ASSET-C01 | Aku bisa memilih instruksi yang jelas untuk robot. |
| FC-E01-01 | WORLD-ENGLISH / LES-E01 | Hello / Hi | Halo / Hai, ketika bertemu. | ASSET-E01 | Aku bisa memilih sapaan bahasa Inggris sesuai situasi. |
| FC-E01-02 | WORLD-ENGLISH / LES-E01 | Good morning | Selamat pagi. | ASSET-E01 | Aku bisa memilih sapaan bahasa Inggris sesuai situasi. |
| FC-E01-03 | WORLD-ENGLISH / LES-E01 | Good afternoon | Selamat siang atau sore. | ASSET-E01 | Aku bisa memilih sapaan bahasa Inggris sesuai situasi. |
| FC-E01-04 | WORLD-ENGLISH / LES-E01 | Good evening | Selamat malam saat menyapa. | ASSET-E01 | Aku bisa memilih sapaan bahasa Inggris sesuai situasi. |
| FC-E01-05 | WORLD-ENGLISH / LES-E01 | Goodbye | Sampai jumpa saat berpisah. | ASSET-E01 | Aku bisa memilih sapaan bahasa Inggris sesuai situasi. |
| FC-E01-06 | WORLD-ENGLISH / LES-E01 | Good night | Selamat malam saat akan tidur atau berpisah pada malam hari. | ASSET-E01 | Aku bisa memilih sapaan bahasa Inggris sesuai situasi. |
| FC-E03-01 | WORLD-ENGLISH / LES-E03 | Kucing | cat | ASSET-E03 | Aku bisa mengenali lima nama hewan dalam bahasa Inggris. |
| FC-E03-02 | WORLD-ENGLISH / LES-E03 | Anjing | dog | ASSET-E03 | Aku bisa mengenali lima nama hewan dalam bahasa Inggris. |
| FC-E03-03 | WORLD-ENGLISH / LES-E03 | Burung | bird | ASSET-E03 | Aku bisa mengenali lima nama hewan dalam bahasa Inggris. |
| FC-E03-04 | WORLD-ENGLISH / LES-E03 | Ikan | fish | ASSET-E03 | Aku bisa mengenali lima nama hewan dalam bahasa Inggris. |
| FC-E03-05 | WORLD-ENGLISH / LES-E03 | Kelinci | rabbit | ASSET-E03 | Aku bisa mengenali lima nama hewan dalam bahasa Inggris. |
| FC-S02-01 | WORLD-SCIENCE / LES-S02 | Habitat | Lingkungan tempat makhluk hidup memenuhi kebutuhan hidupnya. | ASSET-S02 | Aku bisa mengenali habitat yang sesuai untuk contoh hewan tertentu. |
| FC-S02-02 | WORLD-SCIENCE / LES-S02 | Ikan badut | Terumbu karang di laut. | ASSET-S02 | Aku bisa mengenali habitat yang sesuai untuk contoh hewan tertentu. |
| FC-S02-03 | WORLD-SCIENCE / LES-S02 | Jerapah | Sabana atau padang rumput berpohon. | ASSET-S02 | Aku bisa mengenali habitat yang sesuai untuk contoh hewan tertentu. |
| FC-S02-04 | WORLD-SCIENCE / LES-S02 | Unta dromedari | Lingkungan gurun yang kering. | ASSET-S02 | Aku bisa mengenali habitat yang sesuai untuk contoh hewan tertentu. |
| FC-S02-05 | WORLD-SCIENCE / LES-S02 | Kebutuhan habitat | Makanan, air, ruang dan perlindungan. | ASSET-S02 | Aku bisa mengenali habitat yang sesuai untuk contoh hewan tertentu. |
| FC-S03-01 | WORLD-SCIENCE / LES-S03 | Planet ke-1 | Merkurius | ASSET-S03 | Aku bisa mengenali delapan planet dan urutannya dari Matahari. |
| FC-S03-02 | WORLD-SCIENCE / LES-S03 | Planet ke-2 | Venus | ASSET-S03 | Aku bisa mengenali delapan planet dan urutannya dari Matahari. |
| FC-S03-03 | WORLD-SCIENCE / LES-S03 | Planet ke-3 | Bumi | ASSET-S03 | Aku bisa mengenali delapan planet dan urutannya dari Matahari. |
| FC-S03-04 | WORLD-SCIENCE / LES-S03 | Planet ke-4 | Mars | ASSET-S03 | Aku bisa mengenali delapan planet dan urutannya dari Matahari. |
| FC-S03-05 | WORLD-SCIENCE / LES-S03 | Planet ke-5 | Jupiter | ASSET-S03 | Aku bisa mengenali delapan planet dan urutannya dari Matahari. |
| FC-S03-06 | WORLD-SCIENCE / LES-S03 | Planet ke-6 | Saturnus | ASSET-S03 | Aku bisa mengenali delapan planet dan urutannya dari Matahari. |
| FC-S03-07 | WORLD-SCIENCE / LES-S03 | Planet ke-7 | Uranus | ASSET-S03 | Aku bisa mengenali delapan planet dan urutannya dari Matahari. |
| FC-S03-08 | WORLD-SCIENCE / LES-S03 | Planet ke-8 | Neptunus | ASSET-S03 | Aku bisa mengenali delapan planet dan urutannya dari Matahari. |

| World | Jumlah |
| --- | --- |
| Coding Adventure | 5 |
| English Adventure | 11 |
| Little Scientist | 13 |

Gunakan frame visual ASSET-CARD-{kode lesson} (bisa berupa CSS). Teks selalu terbaca; tidak perlu drag atau timer.


## 11. Matching Game Content

Satu renderer matching dengan 2–6 pasangan, payload item terpisah dari kunci. Untuk prototipe, semua pasangan memiliki label teks yang mandiri; gambar adalah pendukung.

### CH-C02-01 — Temukan pasangan: Algoritma: urutan langkah

**Lesson:** LES-C02  
**Instruksi:** Pilih satu kartu di kiri, lalu pilih pasangan yang cocok di kanan. Kalau belum cocok, coba pasangan lain. Cocokkan semua kartu jika kamu mau.  
**Sukses:** Semua pasangan sudah cocok! Kamu boleh lanjut.  
**Retry:** Belum cocok. Baca petunjuk pada kedua kartu, lalu coba lagi.  
**Ilustrasi:** Teks selalu tersedia. Contoh visual lesson ASSET-C02 menjadi petunjuk sebelum bermain; kartu teks dengan ikon dekoratif opsional.  
**Selesai:** Seluruh pasangan unik benar, divalidasi server untuk status aktivitas. Tidak menjadi syarat skor atau kunci lesson.  
**Perilaku:** Acak urutan kanan; pilih/deselect kiri dan kanan; feedback cocok/tidak setelah validasi, pasangan benar ditandai teks dan ikon, bukan warna saja. Tombol Ulangi membuat percobaan baru. Versi challenge berubah: reload.  
**Aksesibilitas:** Klik/tap atau Tab dan Enter/Space; status pasangan diumumkan aria-live; tanpa drag; layout bertumpuk di mobile.  

| Left item ID | Label kiri | Right item ID | Label kanan (kunci) |
| --- | --- | --- | --- |
| CH-C02-01-L01 | Langkah 1 | CH-C02-01-R01 | Buka tas |
| CH-C02-01-L02 | Langkah 2 | CH-C02-01-R02 | Masukkan buku |
| CH-C02-01-L03 | Langkah 3 | CH-C02-01-R03 | Tutup tas |

### CH-C03-01 — Temukan pasangan: Variabel: kotak informasi

**Lesson:** LES-C03  
**Instruksi:** Pilih satu kartu di kiri, lalu pilih pasangan yang cocok di kanan. Kalau belum cocok, coba pasangan lain. Cocokkan semua kartu jika kamu mau.  
**Sukses:** Semua pasangan sudah cocok! Kamu boleh lanjut.  
**Retry:** Belum cocok. Baca petunjuk pada kedua kartu, lalu coba lagi.  
**Ilustrasi:** Teks selalu tersedia. Contoh visual lesson ASSET-C03 menjadi petunjuk sebelum bermain; kartu teks dengan ikon dekoratif opsional.  
**Selesai:** Seluruh pasangan unik benar, divalidasi server untuk status aktivitas. Tidak menjadi syarat skor atau kunci lesson.  
**Perilaku:** Acak urutan kanan; pilih/deselect kiri dan kanan; feedback cocok/tidak setelah validasi, pasangan benar ditandai teks dan ikon, bukan warna saja. Tombol Ulangi membuat percobaan baru. Versi challenge berubah: reload.  
**Aksesibilitas:** Klik/tap atau Tab dan Enter/Space; status pasangan diumumkan aria-live; tanpa drag; layout bertumpuk di mobile.  

| Left item ID | Label kiri | Right item ID | Label kanan (kunci) |
| --- | --- | --- | --- |
| CH-C03-01-L01 | bintang | CH-C03-01-R01 | 3 |
| CH-C03-01-L02 | energi | CH-C03-01-R02 | 5 |
| CH-C03-01-L03 | nama_robot | CH-C03-01-R03 | Riko |

### CH-C04-01 — Temukan pasangan: Percabangan jika–maka

**Lesson:** LES-C04  
**Instruksi:** Pilih satu kartu di kiri, lalu pilih pasangan yang cocok di kanan. Kalau belum cocok, coba pasangan lain. Cocokkan semua kartu jika kamu mau.  
**Sukses:** Semua pasangan sudah cocok! Kamu boleh lanjut.  
**Retry:** Belum cocok. Baca petunjuk pada kedua kartu, lalu coba lagi.  
**Ilustrasi:** Teks selalu tersedia. Contoh visual lesson ASSET-C04 menjadi petunjuk sebelum bermain; kartu teks dengan ikon dekoratif opsional.  
**Selesai:** Seluruh pasangan unik benar, divalidasi server untuk status aktivitas. Tidak menjadi syarat skor atau kunci lesson.  
**Perilaku:** Acak urutan kanan; pilih/deselect kiri dan kanan; feedback cocok/tidak setelah validasi, pasangan benar ditandai teks dan ikon, bukan warna saja. Tombol Ulangi membuat percobaan baru. Versi challenge berubah: reload.  
**Aksesibilitas:** Klik/tap atau Tab dan Enter/Space; status pasangan diumumkan aria-live; tanpa drag; layout bertumpuk di mobile.  

| Left item ID | Label kiri | Right item ID | Label kanan (kunci) |
| --- | --- | --- | --- |
| CH-C04-01-L01 | Pintu terbuka | CH-C04-01-R01 | Maju |
| CH-C04-01-L02 | Pintu tertutup | CH-C04-01-R02 | Tunggu |

### CH-E02-01 — Temukan pasangan: Colors: warna di sekitar kita

**Lesson:** LES-E02  
**Instruksi:** Pilih satu kartu di kiri, lalu pilih pasangan yang cocok di kanan. Kalau belum cocok, coba pasangan lain. Cocokkan semua kartu jika kamu mau.  
**Sukses:** Semua pasangan sudah cocok! Kamu boleh lanjut.  
**Retry:** Belum cocok. Baca petunjuk pada kedua kartu, lalu coba lagi.  
**Ilustrasi:** Teks selalu tersedia. Contoh visual lesson ASSET-E02 menjadi petunjuk sebelum bermain; kartu teks dengan ikon dekoratif opsional.  
**Selesai:** Seluruh pasangan unik benar, divalidasi server untuk status aktivitas. Tidak menjadi syarat skor atau kunci lesson.  
**Perilaku:** Acak urutan kanan; pilih/deselect kiri dan kanan; feedback cocok/tidak setelah validasi, pasangan benar ditandai teks dan ikon, bukan warna saja. Tombol Ulangi membuat percobaan baru. Versi challenge berubah: reload.  
**Aksesibilitas:** Klik/tap atau Tab dan Enter/Space; status pasangan diumumkan aria-live; tanpa drag; layout bertumpuk di mobile.  

| Left item ID | Label kiri | Right item ID | Label kanan (kunci) |
| --- | --- | --- | --- |
| CH-E02-01-L01 | Merah | CH-E02-01-R01 | red |
| CH-E02-01-L02 | Biru | CH-E02-01-R02 | blue |
| CH-E02-01-L03 | Kuning | CH-E02-01-R03 | yellow |
| CH-E02-01-L04 | Hijau | CH-E02-01-R04 | green |
| CH-E02-01-L05 | Ungu | CH-E02-01-R05 | purple |

### CH-E04-01 — Temukan pasangan: Daily Actions: kata kerja sehari-hari

**Lesson:** LES-E04  
**Instruksi:** Pilih satu kartu di kiri, lalu pilih pasangan yang cocok di kanan. Kalau belum cocok, coba pasangan lain. Cocokkan semua kartu jika kamu mau.  
**Sukses:** Semua pasangan sudah cocok! Kamu boleh lanjut.  
**Retry:** Belum cocok. Baca petunjuk pada kedua kartu, lalu coba lagi.  
**Ilustrasi:** Teks selalu tersedia. Contoh visual lesson ASSET-E04 menjadi petunjuk sebelum bermain; kartu teks dengan ikon dekoratif opsional.  
**Selesai:** Seluruh pasangan unik benar, divalidasi server untuk status aktivitas. Tidak menjadi syarat skor atau kunci lesson.  
**Perilaku:** Acak urutan kanan; pilih/deselect kiri dan kanan; feedback cocok/tidak setelah validasi, pasangan benar ditandai teks dan ikon, bukan warna saja. Tombol Ulangi membuat percobaan baru. Versi challenge berubah: reload.  
**Aksesibilitas:** Klik/tap atau Tab dan Enter/Space; status pasangan diumumkan aria-live; tanpa drag; layout bertumpuk di mobile.  

| Left item ID | Label kiri | Right item ID | Label kanan (kunci) |
| --- | --- | --- | --- |
| CH-E04-01-L01 | Makan | CH-E04-01-R01 | eat |
| CH-E04-01-L02 | Minum | CH-E04-01-R02 | drink |
| CH-E04-01-L03 | Membaca | CH-E04-01-R03 | read |
| CH-E04-01-L04 | Menulis | CH-E04-01-R04 | write |
| CH-E04-01-L05 | Tidur | CH-E04-01-R05 | sleep |

### CH-S01-01 — Temukan pasangan: Bagian tumbuhan

**Lesson:** LES-S01  
**Instruksi:** Pilih satu kartu di kiri, lalu pilih pasangan yang cocok di kanan. Kalau belum cocok, coba pasangan lain. Cocokkan semua kartu jika kamu mau.  
**Sukses:** Semua pasangan sudah cocok! Kamu boleh lanjut.  
**Retry:** Belum cocok. Baca petunjuk pada kedua kartu, lalu coba lagi.  
**Ilustrasi:** Teks selalu tersedia. Contoh visual lesson ASSET-S01 menjadi petunjuk sebelum bermain; kartu teks dengan ikon dekoratif opsional.  
**Selesai:** Seluruh pasangan unik benar, divalidasi server untuk status aktivitas. Tidak menjadi syarat skor atau kunci lesson.  
**Perilaku:** Acak urutan kanan; pilih/deselect kiri dan kanan; feedback cocok/tidak setelah validasi, pasangan benar ditandai teks dan ikon, bukan warna saja. Tombol Ulangi membuat percobaan baru. Versi challenge berubah: reload.  
**Aksesibilitas:** Klik/tap atau Tab dan Enter/Space; status pasangan diumumkan aria-live; tanpa drag; layout bertumpuk di mobile.  

| Left item ID | Label kiri | Right item ID | Label kanan (kunci) |
| --- | --- | --- | --- |
| CH-S01-01-L01 | Akar | CH-S01-01-R01 | Menyerap air dan mineral dari tanah |
| CH-S01-01-L02 | Batang | CH-S01-01-R02 | Menopang dan menyalurkan air |
| CH-S01-01-L03 | Daun | CH-S01-01-R03 | Memanfaatkan cahaya untuk membuat makanan |
| CH-S01-01-L04 | Bunga | CH-S01-01-R04 | Membantu proses pembentukan biji |

### CH-S04-01 — Temukan pasangan: Perubahan wujud air

**Lesson:** LES-S04  
**Instruksi:** Pilih satu kartu di kiri, lalu pilih pasangan yang cocok di kanan. Kalau belum cocok, coba pasangan lain. Cocokkan semua kartu jika kamu mau.  
**Sukses:** Semua pasangan sudah cocok! Kamu boleh lanjut.  
**Retry:** Belum cocok. Baca petunjuk pada kedua kartu, lalu coba lagi.  
**Ilustrasi:** Teks selalu tersedia. Contoh visual lesson ASSET-S04 menjadi petunjuk sebelum bermain; kartu teks dengan ikon dekoratif opsional.  
**Selesai:** Seluruh pasangan unik benar, divalidasi server untuk status aktivitas. Tidak menjadi syarat skor atau kunci lesson.  
**Perilaku:** Acak urutan kanan; pilih/deselect kiri dan kanan; feedback cocok/tidak setelah validasi, pasangan benar ditandai teks dan ikon, bukan warna saja. Tombol Ulangi membuat percobaan baru. Versi challenge berubah: reload.  
**Aksesibilitas:** Klik/tap atau Tab dan Enter/Space; status pasangan diumumkan aria-live; tanpa drag; layout bertumpuk di mobile.  

| Left item ID | Label kiri | Right item ID | Label kanan (kunci) |
| --- | --- | --- | --- |
| CH-S04-01-L01 | Padat → cair | CH-S04-01-R01 | Mencair |
| CH-S04-01-L02 | Cair → padat | CH-S04-01-R02 | Membeku |
| CH-S04-01-L03 | Cair → gas | CH-S04-01-R03 | Menguap |
| CH-S04-01-L04 | Gas → cair | CH-S04-01-R04 | Mengembun |


## 12. Quick Check Question Bank

Bank Quick Check lengkap sudah ditampilkan per lesson pada §7–9. Berikut indeks untuk admin. Seluruh opsi, kunci, pembahasan, feedback salah, difficulty dan objective ada pada record questions.json. Practice tidak membuat attempt kuis; jawaban salah tidak menghalangi penyelesaian lesson.

| ID | Lesson | Soal | Kunci internal | Level |
| --- | --- | --- | --- | --- |
| Q-C01-01 | LES-C01 | Perintah mana yang paling jelas untuk maju satu kotak? | Maju 1 langkah | dasar |
| Q-C01-02 | LES-C01 | Apa yang terjadi ketika robot menerima Belok kanan? | Mengubah arah hadap ke kanan | dasar |
| Q-C02-01 | LES-C02 | Apa arti algoritma dalam pelajaran ini? | Serangkaian langkah untuk menyelesaikan tugas | dasar |
| Q-C02-02 | LES-C02 | Tas masih tertutup. Apa yang dilakukan sebelum memasukkan buku? | Buka tas | dasar |
| Q-C03-01 | LES-C03 | Pada contoh bintang = 3, apa nama variabelnya? | bintang | dasar |
| Q-C03-02 | LES-C03 | Nilai bintang mula-mula 2, kemudian diganti 4. Apa nilai terbaru? | 4 | dasar |
| Q-C04-01 | LES-C04 | Kondisi "pintu terbuka" salah. Menurut aturan, robot harus apa? | Tunggu | dasar |
| Q-C04-02 | LES-C04 | Dalam "jika pintu terbuka, maka maju", mana kondisinya? | Pintu terbuka | dasar |
| Q-E01-01 | LES-E01 | Kamu bertemu teman pada pagi hari. Sapaan khusus yang cocok? | Good morning | dasar |
| Q-E01-02 | LES-E01 | Apa ungkapan untuk berpisah setelah belajar? | Goodbye | dasar |
| Q-E02-01 | LES-E02 | Apa bahasa Inggris untuk kuning? | yellow | dasar |
| Q-E02-02 | LES-E02 | A blue bag artinya ... | Tas biru | dasar |
| Q-E03-01 | LES-E03 | Apa bahasa Inggris kelinci? | rabbit | dasar |
| Q-E03-02 | LES-E03 | This is a bird. artinya ... | Ini seekor burung. | dasar |
| Q-E04-01 | LES-E04 | Apa bahasa Inggris untuk membaca? | read | dasar |
| Q-E04-02 | LES-E04 | I write. berarti ... | Aku menulis. | dasar |
| Q-S01-01 | LES-S01 | Bagian yang menyerap air dan mineral dari tanah pada contoh? | Akar | dasar |
| Q-S01-02 | LES-S01 | Bagian mana yang biasanya menggunakan cahaya untuk membuat makanan? | Daun | dasar |
| Q-S02-01 | LES-S02 | Apa yang dimaksud habitat? | Lingkungan tempat makhluk hidup tinggal | dasar |
| Q-S02-02 | LES-S02 | Contoh habitat ikan badut pada materi adalah ... | Terumbu karang laut | dasar |
| Q-S03-01 | LES-S03 | Planet ke-3 dari Matahari adalah ... | Bumi | dasar |
| Q-S03-02 | LES-S03 | Ada berapa planet utama di tata surya? | 8 | dasar |
| Q-S04-01 | LES-S04 | Es berubah menjadi air cair. Perubahannya disebut ... | Mencair | dasar |
| Q-S04-02 | LES-S04 | Tetes air terbentuk dari uap air di udara pada permukaan gelas dingin. Ini disebut ... | Mengembun | dasar |


## 13. Formal Quiz Bank

Asesmen formatif, satu kuis per world, lima soal × 20. Tidak ada batas lulus yang mengunci akses. Kunci internal tidak dikirim sebelum submit. Soal formal terpisah dari practice pada seed ini meskipun bank soal secara konsep sama. Snapshot dibuat saat start, autosave jawaban terkonfirmasi, resume bila browser ditutup, submit idempoten, retake setelah submit.

### QUIZ-CODING — Coding Adventure Quiz

Coba lima pertanyaan berdasarkan empat lesson yang sudah tersedia.
Pilih satu jawaban per soal. Tidak ada timer. Kamu boleh kembali memeriksa jawaban sebelum Kirim kuis. Jawaban yang kosong dihitung salah. Pembahasan muncul setelah kirim.

Tujuan: Mengenali instruksi yang jelas; Menjelaskan urutan algoritma; Membaca nilai variabel sederhana; Memilih aksi berdasarkan kondisi

**QF-C01-01 — Robot menghadap atas dan menerima Maju 1 langkah. Di mana robot berada?**  
- A. Satu kotak di atas posisi awal
- B. Satu kotak di bawah
- C. Di kotak sama menghadap kanan
- D. Dua kotak di atas

Kunci internal: **A**. Maju mengikuti arah hadap sebanyak satu kotak.  
Feedback salah: Belum tepat. Maju mengikuti arah hadap sebanyak satu kotak.  
Level: dasar; lesson: LES-C01; tujuan: Aku bisa memilih instruksi yang jelas untuk robot.

**QF-C01-02 — Robot harus tetap di tempat tetapi menghadap ke kiri dari arah awal. Pilih perintah.**  
- A. Maju 1 langkah
- B. Berhenti
- C. Belok kanan
- D. Belok kiri

Kunci internal: **D**. Belok kiri mengubah arah hadap tanpa pindah kotak.  
Feedback salah: Belum tepat. Belok kiri mengubah arah hadap tanpa pindah kotak.  
Level: dasar; lesson: LES-C01; tujuan: Aku bisa memilih instruksi yang jelas untuk robot.

**QF-C02-01 — Tas tertutup dan buku di meja. Urutan mana yang mencapai tujuan buku di tas tertutup?**  
- A. Masukkan buku, tutup, buka
- B. Tutup, masukkan, buka
- C. Buka, tutup, masukkan
- D. Buka, masukkan, tutup

Kunci internal: **D**. Urutan ini membuat tas terbuka saat buku dimasukkan lalu menutupnya.  
Feedback salah: Belum tepat. Urutan ini membuat tas terbuka saat buku dimasukkan lalu menutupnya.  
Level: dasar; lesson: LES-C02; tujuan: Aku bisa mengenali urutan langkah untuk menyelesaikan tugas.

**QF-C03-01 — Energi berisi 5. Program menggantinya menjadi 1. Apa yang dibaca sekarang?**  
- A. 5
- B. 6
- C. energi
- D. 1

Kunci internal: **D**. Variabel menyimpan nilai terbaru, yaitu 1.  
Feedback salah: Belum tepat. Variabel menyimpan nilai terbaru, yaitu 1.  
Level: dasar; lesson: LES-C03; tujuan: Aku bisa membaca nilai terbaru dari variabel bernama.

**QF-C04-01 — Aturan lampu virtual: jika hijau, jalan; jika tidak, berhenti. Lampu merah. Aksinya?**  
- A. Jalan
- B. Ganti lampu
- C. Belok
- D. Berhenti

Kunci internal: **D**. Lampu merah bukan hijau, sehingga cabang jika tidak adalah berhenti.  
Feedback salah: Belum tepat. Lampu merah bukan hijau, sehingga cabang jika tidak adalah berhenti.  
Level: dasar; lesson: LES-C04; tujuan: Aku bisa memilih aksi berdasarkan kondisi benar atau salah.

**Penilaian:** 20 poin per jawaban benar; penilaian backend pada submit, snapshot saat start; tidak dipakai untuk minat atau mengunci akses.

### QUIZ-ENGLISH — English Adventure Quiz

Coba lima pertanyaan berdasarkan empat lesson yang sudah tersedia.
Pilih satu jawaban per soal. Tidak ada timer. Kamu boleh kembali memeriksa jawaban sebelum Kirim kuis. Jawaban yang kosong dihitung salah. Pembahasan muncul setelah kirim.

Tujuan: Memilih sapaan sesuai situasi; Mengenali lima kata warna; Mengenali lima nama hewan; Mengenali kata kerja sehari-hari

**QF-E01-01 — Kamu baru bertemu teman pada malam hari. Sapaan yang tepat?**  
- A. Good evening
- B. Good night
- C. Good morning
- D. Goodbye

Kunci internal: **A**. Good evening menyapa orang saat malam; good night biasanya untuk tidur atau berpisah.  
Feedback salah: Belum tepat. Good evening menyapa orang saat malam; good night biasanya untuk tidur atau berpisah.  
Level: dasar; lesson: LES-E01; tujuan: Aku bisa memilih sapaan bahasa Inggris sesuai situasi.

**QF-E01-02 — Ungkapan umum untuk menyapa teman tanpa menyebut waktu adalah ...**  
- A. Good night
- B. Goodbye
- C. Hello
- D. Good morning

Kunci internal: **C**. Hello dapat digunakan ketika bertemu tanpa menentukan waktu.  
Feedback salah: Belum tepat. Hello dapat digunakan ketika bertemu tanpa menentukan waktu.  
Level: dasar; lesson: LES-E01; tujuan: Aku bisa memilih sapaan bahasa Inggris sesuai situasi.

**QF-E02-01 — Sebuah pensil diberi label ungu. Pilih kata Inggris yang cocok.**  
- A. red
- B. green
- C. blue
- D. purple

Kunci internal: **D**. Purple berarti ungu.  
Feedback salah: Belum tepat. Purple berarti ungu.  
Level: dasar; lesson: LES-E02; tujuan: Aku bisa mengenali lima kosakata warna bahasa Inggris.

**QF-E03-01 — Kartu bertuliskan dog. Gambar mana yang cocok?**  
- A. Anjing
- B. Kucing
- C. Kelinci
- D. Ikan

Kunci internal: **A**. Dog berarti anjing.  
Feedback salah: Belum tepat. Dog berarti anjing.  
Level: dasar; lesson: LES-E03; tujuan: Aku bisa mengenali lima nama hewan dalam bahasa Inggris.

**QF-E04-01 — Maskot akan tidur. Kata kerja yang sesuai?**  
- A. eat
- B. read
- C. sleep
- D. write

Kunci internal: **C**. Sleep berarti tidur.  
Feedback salah: Belum tepat. Sleep berarti tidur.  
Level: dasar; lesson: LES-E04; tujuan: Aku bisa menghubungkan kata kerja Inggris dengan aktivitas sehari-hari.

**Penilaian:** 20 poin per jawaban benar; penilaian backend pada submit, snapshot saat start; tidak dipakai untuk minat atau mengunci akses.

### QUIZ-SCIENCE — Little Scientist Quiz

Coba lima pertanyaan berdasarkan empat lesson yang sudah tersedia.
Pilih satu jawaban per soal. Tidak ada timer. Kamu boleh kembali memeriksa jawaban sebelum Kirim kuis. Jawaban yang kosong dihitung salah. Pembahasan muncul setelah kirim.

Tujuan: Menghubungkan bagian tumbuhan dan fungsi; Mengenali habitat contoh hewan; Menyebut urutan delapan planet; Mengenali perubahan wujud air

**QF-S01-01 — Bagian apa yang menopang tanaman dan menyalurkan air dari akar?**  
- A. Bunga
- B. Batang
- C. Daun
- D. Biji

Kunci internal: **B**. Batang menopang tumbuhan dan menyalurkan air.  
Feedback salah: Belum tepat. Batang menopang tumbuhan dan menyalurkan air.  
Level: dasar; lesson: LES-S01; tujuan: Aku bisa mencocokkan empat bagian tumbuhan berbunga dengan fungsi utamanya.

**QF-S02-01 — Hewan contoh yang cocok dengan sabana berpohon adalah ...**  
- A. Ikan badut
- B. Unta dromedari
- C. Kucing rumah
- D. Jerapah

Kunci internal: **D**. Jerapah mencari daun di sabana berpohon, sesuai contoh materi.  
Feedback salah: Belum tepat. Jerapah mencari daun di sabana berpohon, sesuai contoh materi.  
Level: dasar; lesson: LES-S02; tujuan: Aku bisa mengenali habitat yang sesuai untuk contoh hewan tertentu.

**QF-S03-01 — Planet mana yang berada tepat setelah Jupiter dalam urutan dari Matahari?**  
- A. Saturnus
- B. Mars
- C. Bumi
- D. Neptunus

Kunci internal: **A**. Jupiter urutan ke-5, Saturnus ke-6.  
Feedback salah: Belum tepat. Jupiter urutan ke-5, Saturnus ke-6.  
Level: dasar; lesson: LES-S03; tujuan: Aku bisa mengenali delapan planet dan urutannya dari Matahari.

**QF-S03-02 — Manakah yang paling jauh dari Matahari di antara delapan planet?**  
- A. Merkurius
- B. Bumi
- C. Neptunus
- D. Venus

Kunci internal: **C**. Neptunus adalah planet kedelapan dan terjauh dari Matahari di antara delapan planet.  
Feedback salah: Belum tepat. Neptunus adalah planet kedelapan dan terjauh dari Matahari di antara delapan planet.  
Level: dasar; lesson: LES-S03; tujuan: Aku bisa mengenali delapan planet dan urutannya dari Matahari.

**QF-S04-01 — Kain basah mengering karena sebagian air berubah menjadi uap air. Ini disebut ...**  
- A. Membeku
- B. Menguap
- C. Mengembun
- D. Mencair

Kunci internal: **B**. Menguap adalah perubahan air cair menjadi gas dan dapat terjadi tanpa mendidih.  
Feedback salah: Belum tepat. Menguap adalah perubahan air cair menjadi gas dan dapat terjadi tanpa mendidih.  
Level: dasar; lesson: LES-S04; tujuan: Aku bisa mengenali mencair, membeku, menguap, dan mengembun.

**Penilaian:** 20 poin per jawaban benar; penilaian backend pada submit, snapshot saat start; tidak dipakai untuk minat atau mengunci akses.


## 14. Mini Projects and Assignments

Satu tugas per world, dinilai admin 0–100. Teks cukup; opsi satu file sesuai batas usulan PRD. Histori versi submission, reopen, feedback dan grading mengikuti BR-08, bukan tabel terpisah untuk setiap jenis tugas. Contoh jawaban adalah internal/panduan pengajar; jika ditampilkan untuk anak, label sebagai contoh dan jangan diwajibkan disalin.

### ASG-CODING — Petunjuk untuk robot perpustakaan

**World:** WORLD-CODING  
**Deskripsi:** Buat algoritma untuk robot fiktif yang hendak memasukkan buku ke tas virtual.  
**Tujuan:** Menulis langkah yang jelas, berurutan, dan aturan kondisi sederhana.  
**Hasil yang dikumpulkan:** Tiga langkah dan satu aturan jika–maka dengan alternatif; boleh teks atau diagram berlabel.  

**Instruksi anak:**

1. Bayangkan tas tertutup dan buku di meja.
2. Tulis tiga instruksi berurutan agar buku masuk ke tas yang tertutup.
3. Tambahkan satu aturan jika tas terkunci, maka robot menunggu; jika tidak terkunci, maka robot boleh mulai.
4. Periksa apakah robot bisa mengikuti petunjuk tanpa menebak.

Format: Tulis langsung pada kolom jawaban. Satu PDF, JPEG, atau PNG; maksimal 5 MB (usulan PRD). Gambar boleh berupa ilustrasi buatan sendiri tanpa data pribadi.

Contoh jawaban: Jika tas terkunci, tunggu; jika tidak terkunci, mulai. 1. Buka tas. 2. Masukkan buku. 3. Tutup tas.

| Kriteria | Maks | Penuh | Sebagian | Nol |
| --- | --- | --- | --- | --- |
| Kejelasan instruksi | 30 | Tiga instruksi menyebut tindakan jelas. | 15: sebagian jelas. | 0: tidak ada instruksi yang dapat dipahami. |
| Urutan algoritma | 35 | Urutan mencapai tujuan. | 18: satu langkah salah/hilang. | 0: tidak ada urutan yang relevan. |
| Kondisi dan aksi | 25 | Kondisi dan dua aksi sesuai. | 12: kondisi atau satu aksi saja sesuai. | 0: tidak ada aturan yang sesuai. |
| Keterbacaan | 10 | Langkah dapat diikuti. | 5: perlu sedikit penjelasan. | 0: tidak dapat dibaca. |

**Contoh feedback:**
- Langkahmu sudah berurutan dengan jelas.
- Coba periksa apakah tas sudah dibuka sebelum buku masuk.

**Privasi dan keselamatan:** Gunakan tokoh atau benda fiktif. Jangan menyertakan nama lengkap, wajah, alamat, lokasi, informasi sekolah atau kontak. Tidak wajib melakukan aktivitas fisik; jawaban teks sudah cukup. Nilai bukan label bakat.

### ASG-ENGLISH — Kartu cerita lima kata

**World:** WORLD-ENGLISH  
**Deskripsi:** Buat lima baris kosakata atau kartu mini dalam bahasa Inggris.  
**Tujuan:** Menggunakan kosakata yang telah dipelajari dalam konteks sederhana.  
**Hasil yang dikumpulkan:** Lima pasangan kata/arti dan satu kalimat sederhana.  

**Instruksi anak:**

1. Pilih satu sapaan, satu warna, satu hewan, dan dua kata kerja dari lesson.
2. Tulis masing-masing kata atau ungkapan Inggris dengan arti Indonesia.
3. Buat satu kalimat contoh dari lesson menggunakan salah satu kata (misalnya I read.).
4. Boleh menambahkan gambar fiktif, tetapi tidak wajib.

Format: Tulis langsung pada kolom jawaban. Satu PDF, JPEG, atau PNG; maksimal 5 MB (usulan PRD). Gambar boleh berupa ilustrasi buatan sendiri tanpa data pribadi.

Contoh jawaban: Hello = halo; blue = biru; cat = kucing; read = membaca; sleep = tidur. Kalimat: I read.

| Kriteria | Maks | Penuh | Sebagian | Nol |
| --- | --- | --- | --- | --- |
| Lima pasangan kosakata | 60 | 12 poin untuk setiap pasangan yang benar. | Jumlah pasangan benar × 12. | 0 jika tidak ada pasangan benar. |
| Kategori yang diminta | 20 | Empat kategori hadir; dua kata kerja. | 4 poin per slot kategori yang terpenuhi (maksimal 20). | 0 jika tidak ada kategori sesuai. |
| Kalimat sederhana | 15 | Kalimat dapat dipahami dan memakai kata lesson. | 8: makna dapat dipahami tetapi ada kesalahan kecil. | 0: tidak ada kalimat relevan. |
| Keterbacaan | 5 | Semua dapat dibaca. | 3: sebagian dapat dibaca. | 0: tidak dapat dibaca. |

**Contoh feedback:**
- Kata dan artinya sudah cocok.
- Coba lihat lagi perbedaan read dan write.

**Privasi dan keselamatan:** Gunakan tokoh atau benda fiktif. Jangan menyertakan nama lengkap, wajah, alamat, lokasi, informasi sekolah atau kontak. Tidak wajib melakukan aktivitas fisik; jawaban teks sudah cukup. Nilai bukan label bakat.

### ASG-SCIENCE — Peta tiga wujud air

**World:** WORLD-SCIENCE  
**Deskripsi:** Buat peta mini perubahan wujud air menggunakan contoh ilustrasi, bukan eksperimen.  
**Tujuan:** Menghubungkan tiga wujud air dengan empat perubahan wujud yang tepat.  
**Hasil yang dikumpulkan:** Tiga wujud, empat perubahan berarah, dan dua contoh yang benar.  

**Instruksi anak:**

1. Tulis tiga wujud air: padat, cair, gas.
2. Tulis atau gambar empat panah perubahan: mencair, membeku, menguap, mengembun.
3. Tambahkan satu contoh sehari-hari untuk dua perubahan pilihanmu.
4. Gunakan kata-kata sendiri; tidak perlu memanaskan air atau menyentuh benda panas.

Format: Tulis langsung pada kolom jawaban. Satu PDF, JPEG, atau PNG; maksimal 5 MB (usulan PRD). Gambar boleh berupa ilustrasi buatan sendiri tanpa data pribadi.

Contoh jawaban: Es (padat) → air (cair): mencair; air → es: membeku; air → uap air (gas): menguap; uap air → air: mengembun. Contoh: es mencair; kain basah mengering.

| Kriteria | Maks | Penuh | Sebagian | Nol |
| --- | --- | --- | --- | --- |
| Tiga wujud | 15 | 5 poin per wujud benar. | Jumlah wujud benar × 5. | 0 jika tidak ada yang benar. |
| Arah dan nama perubahan | 60 | 15 poin per panah benar beserta nama. | Jumlah panah bernama benar × 15. | 0 jika tidak ada panah benar. |
| Contoh | 20 | 10 poin per contoh benar. | 10 jika satu contoh benar. | 0 jika tidak ada contoh benar. |
| Keterbacaan | 5 | Teks atau diagram jelas. | 3: sebagian jelas. | 0: tidak dapat dibaca. |

**Contoh feedback:**
- Arah panahmu membantu menjelaskan perubahan.
- Periksa lagi apakah mengembun berarti gas menjadi cair.

**Privasi dan keselamatan:** Gunakan tokoh atau benda fiktif. Jangan menyertakan nama lengkap, wajah, alamat, lokasi, informasi sekolah atau kontak. Tidak wajib melakukan aktivitas fisik; jawaban teks sudah cukup. Nilai bukan label bakat.


## 15. Discovery Starter

Copy: “Mau mencoba satu petualangan kecil? Pilih dunia mana saja, atau lewati dulu.” Tombol Coba / Explore Worlds / Lewati. Tidak membuat sinyal, enrollment atau progress saat sekadar melihat preview atau skip. Setelah memilih lesson, enrollment normal berlaku; satu kali skip tersimpan dan Starter tidak didorong ulang. Tidak membuat kurikulum atau tabel Starter baru.

### START-C — Kenalan dengan robot

**World:** WORLD-CODING  
**Existing lesson:** LES-C01  
**Existing activity:** ACT-C01-FC  
**Deskripsi:** Kalau robot ingin maju satu langkah, apa yang harus kita katakan?  
**Preview:** Tampilkan kartu world dan ilustrasi lesson; tombol Coba membuka lesson pertama dari tahap 1, dengan aktivitas yang sama pada tahap 4. Tidak ada attempt atau sinyal hanya karena preview.  
**Refleksi:** Bagaimana rasanya memberi instruksi yang jelas kepada robot?  
**Recommendation behavior:** Hanya feedback yang dipilih eksplisit menjadi sinyal; completion mengikuti BR-19; setelah skip atau completion pertama Starter tidak didorong lagi; rekomendasi normal tetap tersedia.  
**Aset:** ASSET-C01  

Durasi: 5–10 menit, tanpa timer. Kembali atau berhenti kapan saja.

### START-E — Sapa teman baru

**World:** WORLD-ENGLISH  
**Existing lesson:** LES-E01  
**Existing activity:** ACT-E01-FC  
**Deskripsi:** Bagaimana menyapa teman di pagi hari dengan bahasa Inggris?  
**Preview:** Tampilkan kartu world dan ilustrasi lesson; tombol Coba membuka lesson pertama dari tahap 1, dengan aktivitas yang sama pada tahap 4. Tidak ada attempt atau sinyal hanya karena preview.  
**Refleksi:** Bagaimana rasanya mencoba sapaan bahasa Inggris?  
**Recommendation behavior:** Hanya feedback yang dipilih eksplisit menjadi sinyal; completion mengikuti BR-19; setelah skip atau completion pertama Starter tidak didorong lagi; rekomendasi normal tetap tersedia.  
**Aset:** ASSET-E01  

Durasi: 5–10 menit, tanpa timer. Kembali atau berhenti kapan saja.

### START-S — Kenali bagian tanaman

**World:** WORLD-SCIENCE  
**Existing lesson:** LES-S01  
**Existing activity:** CH-S01-01  
**Deskripsi:** Bagian mana dari tanaman yang mengambil air dari tanah?  
**Preview:** Tampilkan kartu world dan ilustrasi lesson; tombol Coba membuka lesson pertama dari tahap 1, dengan aktivitas yang sama pada tahap 4. Tidak ada attempt atau sinyal hanya karena preview.  
**Refleksi:** Apakah kamu menikmati mengamati bagian tumbuhan?  
**Recommendation behavior:** Hanya feedback yang dipilih eksplisit menjadi sinyal; completion mengikuti BR-19; setelah skip atau completion pertama Starter tidak didorong lagi; rekomendasi normal tetap tersedia.  
**Aset:** ASSET-S01  

Durasi: 5–10 menit, tanpa timer. Kembali atau berhenti kapan saja.


## 16. Interest Discovery Content

Minat = pilihan atau feedback eksplisit; progres = penyelesaian materi aktif; evaluasi = hasil kuis/tugas. Tiga hal itu ditampilkan terpisah, tidak diringkas menjadi ranking atau persentase minat.

| Situasi | Copy learner-facing | Tindakan |
| --- | --- | --- |
| Onboarding | Dunia mana yang ingin kamu coba? Boleh pilih beberapa, atau lewati. | Ingin mencoba / Belum tertarik / Lewati |
| Feedback lesson | Bagaimana pengalamanmu tadi? Pilih yang paling sesuai, atau lewati. | Seru banget! / Cukup seru. / Belum tertarik. / Lewati |
| Pengguna baru | Peta petualanganmu masih kosong. Kamu boleh mulai dari dunia mana saja. | Explore Worlds |
| Belum eksplorasi | Belum dijelajahi. Mau melihat isi dunia ini? | Lihat world |
| Sedang mulai | Kamu sudah mulai menjelajah. Lanjutkan kapan saja. | Lanjut belajar |
| Sudah eksplorasi | Kamu sudah menyelesaikan materi di dunia ini. | Lihat progres |
| World disukai | Terakhir kamu bilang aktivitas ini seru. Mau melihat materi lain? | Lihat materi |
| World belum diminati | Saat ini kamu belum tertarik. Dunia ini tetap tersedia kalau kamu ingin mencoba nanti. | Explore Worlds / Ubah minat |
| Ubah preferensi | Pilihanmu boleh berubah. Mau memperbaruinya? | Simpan / Batal |
| Hapus pilihan langsung | Hapus pilihan minat untuk dunia ini? Feedback materi yang masih ada tetap dapat digunakan. | Hapus / Batal |
| Hapus feedback | Hapus feedback materi ini? Progres dan hasil kuis tetap ada. | Hapus / Batal |
| Hapus semua sinyal world | Hapus semua pilihan dan feedback minat di dunia ini? Progres dan hasil belajar tetap ada. | Hapus semua / Batal |
| Setelah hapus | Pilihan berhasil dihapus. Saran akan memakai pilihan lain yang masih ada, jika ada. | Lihat peta |
| Rekomendasi | Kamu bisa lanjut belajar, mencoba sesuatu yang baru, atau memilih sendiri. | Pilih aktivitas / Explore Worlds |
| Semua selesai | Semua materi yang tersedia sudah kamu jelajahi. Boleh mengulang atau kembali kapan saja. | Ulangi materi / Explore Worlds |
| World kosong | Belum ada materi di dunia ini. Kamu bisa melihat dunia lain. | Explore Worlds |
| Gagal menyimpan | Pilihan belum tersimpan. Coba lagi atau kembali. | Coba lagi / Kembali |

### Contoh rekomendasi berbasis PRD §23.2–23.3

| State sintetis | Contoh keluaran valid |
| --- | --- |
| Baru, tidak ada sinyal | LES-C01, LES-E01, LES-S01: “Kamu belum mencoba dunia ini.” |
| Coding C01 selesai, love terbaru | LES-C02: “Kamu bilang materi Coding tadi seru.” LES-E01 dan LES-S01 untuk eksplorasi baru. |
| Coding dan English disukai; C01/E01 selesai | LES-C02, LES-E02, LES-S01 jika semua terbit; urutan mengikuti event/slot PRD. |
| Science belum tertarik | Jangan rekomendasikan Science otomatis; tetap tersedia di katalog. |
| English belum dicoba dan netral | LES-E01: “Kamu belum mencoba English.” |
| Coding terbaru berubah negatif | Hilangkan kandidat otomatis Coding; manual tetap bisa. |
| Skor kuis berubah, sinyal sama | Rekomendasi tidak berubah akibat skor. |
| Feedback dilewati | Tidak membuat sinyal baru atau menghapus state lama. |
| Semua selesai atau tidak tersedia | Tidak ada saran aktivitas baru; tawarkan review/katalog. |
| Pilihan langsung dihapus, feedback masih ada | Gunakan hanya feedback yang masih ada dan sah; pilihan lama tidak muncul kembali. |
| Feedback terakhir dihapus | Gunakan sinyal lain yang masih sah, bukan versi lama feedback pada lesson tersebut. |
| Semua sinyal Coding dihapus | Coding netral; progress/score tidak berubah, kandidat sesuai riwayat dan ketersediaan. |
| World kosong | Tidak muncul di saran atau Starter; tampil empty state. |
| Starter dilewati | Tidak membuat sinyal; tidak memaksa Starter muncul ulang. |

Saran maksimal tiga world berbeda. Continue Learning kandidat pertama jika unfinished dan tidak negatif; kemudian sinyal positif, lalu world baru dan fallback netral. Alasan merujuk data yang benar; jangan klaim anak suka jika belum memberikan sinyal. Recompute saat dashboard/peta dibuka dan setelah edit/delete, sesuai PRD. Tidak merancang algoritma baru.


## 17. Storytelling and Mascot Integration

**Konsep narasi [U]:** kompas kecil bernama sementara “Piko” (nama belum final) membawa peta tiga dunia. Kompas membantu membaca petunjuk dan menemukan hal baru; bukan teman yang meminta anak terus hadir. Identitas visual tunggal, aksesori world sederhana (kartu panah, gelembung kata, daun). Orisinalitas desain harus diperiksa saat finalisasi aset.

| Situasi | Tone dan contoh copy |
| --- | --- |
| Pembuka | “Ada sesuatu yang menarik di sini. Mau melihatnya?” |
| Instruksi | “Pilih satu kartu di kiri, lalu cari pasangannya.” |
| Petunjuk | “Lihat lagi contoh di atas. Apa yang sama?” |
| Benar | “Cocok! Akar membantu menyerap air.” |
| Salah | “Belum cocok. Coba baca kedua kartu, lalu pilih lagi.” |
| Selesai | “Terima kasih sudah menjelajah. Kamu bisa lanjut atau kembali.” |
| Dunia lain | “Kalau ingin, ada dunia lain yang bisa kamu lihat.” |
| Skip/berhenti | “Tidak apa-apa untuk melewati ini. Kamu bisa kembali kapan saja.” |
| Jaringan gagal | “Belum tersimpan. Coba lagi jika sudah siap.” |

Tidak ada ekspresi kecewa, guilt trip, streak penalty, reward acak, atau ajakan menekan anak. Maskot tidak meminta nama lengkap, rahasia, atau hubungan eksklusif.


## 18. Visual Asset Inventory

Inventaris ini adalah brief aset, bukan gambar final. Prioritas P0 semua aset inti; frame kartu dapat diwujudkan CSS dan ikon reuse sehingga tidak perlu memproduksi 42 gambar berbeda. SVG statis disarankan; sanitasi SVG atau gunakan PNG/WebP yang telah diperiksa saat publikasi. Jangan upload SVG tidak tepercaya. Teks edukatif tetap HTML, gambar tidak menggantikan label. Aset orisinal atau berlisensi sesuai; dokumentasi lisensi pada tahap UI/UX.

| Asset ID / file | Related | Tujuan | Deskripsi & komposisi | Teks yang diperlukan | Alt text | P / reuse |
| --- | --- | --- | --- | --- | --- | --- |
| ASSET-WORLD-C / world-coding.svg | WORLD-CODING | Hero world dan kartu katalog | Robot bulat, kartu panah, kotak nilai dan jalan bercabang Ilustrasi vektor terpusat, latar lembut, ruang judul di luar gambar | Tidak ada teks wajib di gambar; label HTML. | Robot bulat, kartu panah, kotak nilai dan jalan bercabang | P0 / Landing, dashboard, katalog, detail, Discovery Map |
| ASSET-MOD-C01 / module-c1.svg | MOD-C01 | Kartu modul | Robot dan kartu langkah Dua ikon konsep dalam panel horizontal | Tidak ada teks wajib di gambar; label HTML. | Robot dan kartu langkah | P0 / Kartu modul dan navigasi lesson |
| ASSET-MOD-C02 / module-c2.svg | MOD-C02 | Kartu modul | Kotak nilai dan percabangan Dua ikon konsep dalam panel horizontal | Tidak ada teks wajib di gambar; label HTML. | Kotak nilai dan percabangan | P0 / Kartu modul dan navigasi lesson |
| ASSET-WORLD-E / world-english.svg | WORLD-ENGLISH | Hero world dan kartu katalog | Gelembung percakapan, pensil warna, hewan dan buku Ilustrasi vektor terpusat, latar lembut, ruang judul di luar gambar | Tidak ada teks wajib di gambar; label HTML. | Gelembung percakapan, pensil warna, hewan dan buku | P0 / Landing, dashboard, katalog, detail, Discovery Map |
| ASSET-MOD-E01 / module-e1.svg | MOD-E01 | Kartu modul | Dua tokoh menyapa dengan palet warna Dua ikon konsep dalam panel horizontal | Tidak ada teks wajib di gambar; label HTML. | Dua tokoh menyapa dengan palet warna | P0 / Kartu modul dan navigasi lesson |
| ASSET-MOD-E02 / module-e2.svg | MOD-E02 | Kartu modul | Hewan dan kegiatan sehari-hari Dua ikon konsep dalam panel horizontal | Tidak ada teks wajib di gambar; label HTML. | Hewan dan kegiatan sehari-hari | P0 / Kartu modul dan navigasi lesson |
| ASSET-WORLD-S / world-science.svg | WORLD-SCIENCE | Hero world dan kartu katalog | Tanaman, habitat, planet dan tetesan air Ilustrasi vektor terpusat, latar lembut, ruang judul di luar gambar | Tidak ada teks wajib di gambar; label HTML. | Tanaman, habitat, planet dan tetesan air | P0 / Landing, dashboard, katalog, detail, Discovery Map |
| ASSET-MOD-S01 / module-s1.svg | MOD-S01 | Kartu modul | Tumbuhan berbunga dan hewan di habitat Dua ikon konsep dalam panel horizontal | Tidak ada teks wajib di gambar; label HTML. | Tumbuhan berbunga dan hewan di habitat | P0 / Kartu modul dan navigasi lesson |
| ASSET-MOD-S02 / module-s2.svg | MOD-S02 | Kartu modul | Planet dan tiga wujud air Dua ikon konsep dalam panel horizontal | Tidak ada teks wajib di gambar; label HTML. | Planet dan tiga wujud air | P0 / Kartu modul dan navigasi lesson |
| ASSET-C01 / coding-c01-example.svg | LES-C01 | Contoh visual lesson | Dua panel grid 3×3 dengan posisi awal dan hasil masing-masing; panah menunjukkan arah hadap. Panel berlabel, urutan baca kiri ke kanan; gunakan teks HTML untuk label | Tidak ada teks wajib di gambar; label HTML. | Robot maju satu kotak pada panel pertama; pada panel kedua robot tetap di kotak dan menghadap kanan. | P0 / Contoh lesson, kartu lesson dan preview Starter bila lesson pertama |
| ASSET-C02 / coding-c02-example.svg | LES-C02 | Contoh visual lesson | Tiga panel tas tertutup lalu terbuka, buku masuk, tas ditutup; panah dan angka 1–3. Panel berlabel, urutan baca kiri ke kanan; gunakan teks HTML untuk label | Tidak ada teks wajib di gambar; label HTML. | Langkah pertama buka tas, kedua masukkan buku, ketiga tutup tas. | P0 / Contoh lesson, kartu lesson dan preview Starter bila lesson pertama |
| ASSET-C03 / coding-c03-example.svg | LES-C03 | Contoh visual lesson | Tiga kotak berlabel bintang, energi, nama_robot; panel sebelum dan sesudah khusus bintang. Panel berlabel, urutan baca kiri ke kanan; gunakan teks HTML untuk label | Tidak ada teks wajib di gambar; label HTML. | Kotak bintang berubah dari 2 menjadi 3, sementara label bintang tetap sama. | P0 / Contoh lesson, kartu lesson dan preview Starter bila lesson pertama |
| ASSET-C04 / coding-c04-example.svg | LES-C04 | Contoh visual lesson | Dua panel pintu virtual terbuka dan tertutup, teks kondisi dan hasil. Panel berlabel, urutan baca kiri ke kanan; gunakan teks HTML untuk label | Tidak ada teks wajib di gambar; label HTML. | Pintu terbuka menghasilkan maju; pintu tertutup menghasilkan tunggu. | P0 / Contoh lesson, kartu lesson dan preview Starter bila lesson pertama |
| ASSET-E01 / english-e01-example.svg | LES-E01 | Contoh visual lesson | Tiga panel suasana matahari pagi, langit malam dan lambaian perpisahan; waktu diberi label teks. Panel berlabel, urutan baca kiri ke kanan; gunakan teks HTML untuk label | Tidak ada teks wajib di gambar; label HTML. | Dua anak menyapa di pagi hari, menyapa saat malam, lalu melambaikan tangan saat berpisah. | P0 / Contoh lesson, kartu lesson dan preview Starter bila lesson pertama |
| ASSET-E02 / english-e02-example.svg | LES-E02 | Contoh visual lesson | Lima swatch/pensil dengan label dua bahasa, kontras tinggi dan bentuk sama. Panel berlabel, urutan baca kiri ke kanan; gunakan teks HTML untuk label | Tidak ada teks wajib di gambar; label HTML. | Pensil merah red, biru blue, kuning yellow, hijau green, dan ungu purple. | P0 / Contoh lesson, kartu lesson dan preview Starter bila lesson pertama |
| ASSET-E03 / english-e03-example.svg | LES-E03 | Contoh visual lesson | Lima kartu hewan vektor dengan label Indonesia dan Inggris; karakter sederhana tanpa stereotip. Panel berlabel, urutan baca kiri ke kanan; gunakan teks HTML untuk label | Tidak ada teks wajib di gambar; label HTML. | Kucing cat, anjing dog, burung bird, ikan fish, kelinci rabbit. | P0 / Contoh lesson, kartu lesson dan preview Starter bila lesson pertama |
| ASSET-E04 / english-e04-example.svg | LES-E04 | Contoh visual lesson | Tiga panel maskot membaca buku, menulis dan minum; label kegiatan dengan teks. Panel berlabel, urutan baca kiri ke kanan; gunakan teks HTML untuk label | Tidak ada teks wajib di gambar; label HTML. | Maskot membaca buku, menulis di kertas, lalu minum air. | P0 / Contoh lesson, kartu lesson dan preview Starter bila lesson pertama |
| ASSET-S01 / science-s01-example.svg | LES-S01 | Contoh visual lesson | Diagram potongan tanaman berbunga di tanah dengan empat garis penunjuk; panah air dari akar ke batang. Panel berlabel, urutan baca kiri ke kanan; gunakan teks HTML untuk label | Tidak ada teks wajib di gambar; label HTML. | Akar di bawah tanah, batang tegak, daun di sisi batang, bunga di ujung. | P0 / Contoh lesson, kartu lesson dan preview Starter bila lesson pertama |
| ASSET-S02 / science-s02-example.svg | LES-S02 | Contoh visual lesson | Tiga panel habitat laut dengan anemon, sabana dengan pohon, gurun kering; label tiap habitat dan hewan. Panel berlabel, urutan baca kiri ke kanan; gunakan teks HTML untuk label | Tidak ada teks wajib di gambar; label HTML. | Ikan badut di laut berkarang, jerapah di sabana berpohon, unta dromedari di gurun. | P0 / Contoh lesson, kartu lesson dan preview Starter bila lesson pertama |
| ASSET-S03 / science-s03-example.svg | LES-S03 | Contoh visual lesson | Matahari di kiri; delapan planet berjajar berlabel nomor 1–8; catatan tidak berskala; hindari orbit yang tampak saling bertabrakan. Panel berlabel, urutan baca kiri ke kanan; gunakan teks HTML untuk label | Tidak ada teks wajib di gambar; label HTML. | Urutan: Merkurius, Venus, Bumi, Mars, Jupiter, Saturnus, Uranus, Neptunus. | P0 / Contoh lesson, kartu lesson dan preview Starter bila lesson pertama |
| ASSET-S04 / science-s04-example.svg | LES-S04 | Contoh visual lesson | Diagram tiga wujud dengan empat panah berlabel; uap air digambarkan sebagai ikon garis putus-putus dengan catatan tidak terlihat. Panel berlabel, urutan baca kiri ke kanan; gunakan teks HTML untuk label | Tidak ada teks wajib di gambar; label HTML. | Es menjadi air dan sebaliknya; air menjadi uap air dan sebaliknya. | P0 / Contoh lesson, kartu lesson dan preview Starter bila lesson pertama |
| ASSET-MASCOT-BASE / mascot-base.svg | LEARNHUB | Maskot utama | Kompas kecil berwajah ramah, badan bulat seperti bintang empat arah, tanpa menyerupai maskot produk lain. Komposisi sederhana, latar transparan, tidak memasukkan teks penting dalam SVG | Tidak ada teks wajib di gambar; label HTML. | Maskot kompas berbentuk bintang empat arah. | P0 / Semua halaman inti |
| ASSET-MASCOT-WAVE / mascot-wave.svg | LEARNHUB | Sambutan | Kompas melambaikan tangan, postur terbuka. Komposisi sederhana, latar transparan, tidak memasukkan teks penting dalam SVG | Tidak ada teks wajib di gambar; label HTML. | Maskot melambaikan tangan. | P0 / Landing, onboarding, awal lesson |
| ASSET-MASCOT-THINK / mascot-think.svg | LEARNHUB | Petunjuk | Kompas menunjuk kartu dengan tanda tanya kecil; ekspresi tenang. Komposisi sederhana, latar transparan, tidak memasukkan teks penting dalam SVG | Tidak ada teks wajib di gambar; label HTML. | Maskot menunjuk kartu petunjuk. | P0 / Practice, matching, error yang dapat diperbaiki |
| ASSET-MASCOT-COMPLETE / mascot-celebration.svg | LEARNHUB | Apresiasi | Kompas tersenyum dengan satu bintang dekoratif, tanpa confetti wajib. Komposisi sederhana, latar transparan, tidak memasukkan teks penting dalam SVG | Tidak ada teks wajib di gambar; label HTML. | Maskot tersenyum dengan bintang kecil. | P0 / Adventure Complete dan quiz result |
| ASSET-EMPTY-NEW / empty-new.svg | LEARNHUB | Peta baru | Peta dengan tiga lokasi dan garis putus-putus, tidak ada ranking. Komposisi sederhana, latar transparan, tidak memasukkan teks penting dalam SVG | Tidak ada teks wajib di gambar; label HTML. | Peta tiga lokasi yang belum dijelajahi. | P0 / Dashboard, Discovery Map |
| ASSET-EMPTY-CONTENT / empty-content.svg | LEARNHUB | Konten belum tersedia | Rak buku kosong dan tanda informasi, tanpa ekspresi sedih. Komposisi sederhana, latar transparan, tidak memasukkan teks penting dalam SVG | Tidak ada teks wajib di gambar; label HTML. | Rak buku kosong dengan tanda informasi. | P0 / World kosong, laporan kosong |
| ASSET-EMPTY-ERROR / empty-error.svg | LEARNHUB | Kesalahan jaringan | Kartu dan ikon koneksi terputus; tidak memakai simbol menyalahkan. Komposisi sederhana, latar transparan, tidak memasukkan teks penting dalam SVG | Tidak ada teks wajib di gambar; label HTML. | Kartu dengan ikon koneksi terputus. | P0 / Retry lesson, kuis, feedback |
| ASSET-MAP-BASE / discovery-map-base.svg | LEARNHUB | Discovery Map | Tiga pulau sama besar dengan ikon robot, percakapan, dan daun; garis bukan urutan wajib. Komposisi sederhana, latar transparan, tidak memasukkan teks penting dalam SVG | Tidak ada teks wajib di gambar; label HTML. | Tiga lokasi Coding, English, dan Science pada peta. | P0 / Peta minat; world illustration dipakai ulang |
| ASSET-MAP-STATUS / discovery-map-status.svg | LEARNHUB | Status eksplorasi | Tiga ikon outline: belum dicoba, sedang mulai, sudah dijelajahi; label teks selalu tampil. Komposisi sederhana, latar transparan, tidak memasukkan teks penting dalam SVG | Tidak ada teks wajib di gambar; label HTML. | Ikon status eksplorasi yang berbeda bentuk. | P0 / Dashboard, peta, katalog |
| ASSET-CARD-C01 / flashcard-c01-frame.svg | LES-C01 | Tampilan flashcard | Frame dua sisi dengan motif kecil dari ASSET-C01; teks kartu ditampilkan sebagai HTML. Satu frame netral, ruang teks besar, tidak menaruh kunci pada sisi depan. | Tidak ada teks wajib di gambar; label HTML. | Bingkai kartu belajar. | P0 / Semua kartu lesson; dapat dibuat dari satu komponen CSS dan ikon contoh. |
| ASSET-MATCH-C02 / matching-c02-frame.svg | LES-C02 | Tampilan matching | Dua kolom kartu dengan ikon tematik dari ASSET-C02; teks pasangan dari data. Kartu kiri dan kanan berukuran serupa, pola fokus jelas, tanpa garis yang membocorkan pasangan. | Tidak ada teks wajib di gambar; label HTML. | Bingkai kartu pencocokan. | P0 / Semua pasangan lesson; satu komponen CSS reusable. |
| ASSET-MATCH-C03 / matching-c03-frame.svg | LES-C03 | Tampilan matching | Dua kolom kartu dengan ikon tematik dari ASSET-C03; teks pasangan dari data. Kartu kiri dan kanan berukuran serupa, pola fokus jelas, tanpa garis yang membocorkan pasangan. | Tidak ada teks wajib di gambar; label HTML. | Bingkai kartu pencocokan. | P0 / Semua pasangan lesson; satu komponen CSS reusable. |
| ASSET-MATCH-C04 / matching-c04-frame.svg | LES-C04 | Tampilan matching | Dua kolom kartu dengan ikon tematik dari ASSET-C04; teks pasangan dari data. Kartu kiri dan kanan berukuran serupa, pola fokus jelas, tanpa garis yang membocorkan pasangan. | Tidak ada teks wajib di gambar; label HTML. | Bingkai kartu pencocokan. | P0 / Semua pasangan lesson; satu komponen CSS reusable. |
| ASSET-CARD-E01 / flashcard-e01-frame.svg | LES-E01 | Tampilan flashcard | Frame dua sisi dengan motif kecil dari ASSET-E01; teks kartu ditampilkan sebagai HTML. Satu frame netral, ruang teks besar, tidak menaruh kunci pada sisi depan. | Tidak ada teks wajib di gambar; label HTML. | Bingkai kartu belajar. | P0 / Semua kartu lesson; dapat dibuat dari satu komponen CSS dan ikon contoh. |
| ASSET-MATCH-E02 / matching-e02-frame.svg | LES-E02 | Tampilan matching | Dua kolom kartu dengan ikon tematik dari ASSET-E02; teks pasangan dari data. Kartu kiri dan kanan berukuran serupa, pola fokus jelas, tanpa garis yang membocorkan pasangan. | Tidak ada teks wajib di gambar; label HTML. | Bingkai kartu pencocokan. | P0 / Semua pasangan lesson; satu komponen CSS reusable. |
| ASSET-CARD-E03 / flashcard-e03-frame.svg | LES-E03 | Tampilan flashcard | Frame dua sisi dengan motif kecil dari ASSET-E03; teks kartu ditampilkan sebagai HTML. Satu frame netral, ruang teks besar, tidak menaruh kunci pada sisi depan. | Tidak ada teks wajib di gambar; label HTML. | Bingkai kartu belajar. | P0 / Semua kartu lesson; dapat dibuat dari satu komponen CSS dan ikon contoh. |
| ASSET-MATCH-E04 / matching-e04-frame.svg | LES-E04 | Tampilan matching | Dua kolom kartu dengan ikon tematik dari ASSET-E04; teks pasangan dari data. Kartu kiri dan kanan berukuran serupa, pola fokus jelas, tanpa garis yang membocorkan pasangan. | Tidak ada teks wajib di gambar; label HTML. | Bingkai kartu pencocokan. | P0 / Semua pasangan lesson; satu komponen CSS reusable. |
| ASSET-MATCH-S01 / matching-s01-frame.svg | LES-S01 | Tampilan matching | Dua kolom kartu dengan ikon tematik dari ASSET-S01; teks pasangan dari data. Kartu kiri dan kanan berukuran serupa, pola fokus jelas, tanpa garis yang membocorkan pasangan. | Tidak ada teks wajib di gambar; label HTML. | Bingkai kartu pencocokan. | P0 / Semua pasangan lesson; satu komponen CSS reusable. |
| ASSET-CARD-S02 / flashcard-s02-frame.svg | LES-S02 | Tampilan flashcard | Frame dua sisi dengan motif kecil dari ASSET-S02; teks kartu ditampilkan sebagai HTML. Satu frame netral, ruang teks besar, tidak menaruh kunci pada sisi depan. | Tidak ada teks wajib di gambar; label HTML. | Bingkai kartu belajar. | P0 / Semua kartu lesson; dapat dibuat dari satu komponen CSS dan ikon contoh. |
| ASSET-CARD-S03 / flashcard-s03-frame.svg | LES-S03 | Tampilan flashcard | Frame dua sisi dengan motif kecil dari ASSET-S03; teks kartu ditampilkan sebagai HTML. Satu frame netral, ruang teks besar, tidak menaruh kunci pada sisi depan. | Tidak ada teks wajib di gambar; label HTML. | Bingkai kartu belajar. | P0 / Semua kartu lesson; dapat dibuat dari satu komponen CSS dan ikon contoh. |
| ASSET-MATCH-S04 / matching-s04-frame.svg | LES-S04 | Tampilan matching | Dua kolom kartu dengan ikon tematik dari ASSET-S04; teks pasangan dari data. Kartu kiri dan kanan berukuran serupa, pola fokus jelas, tanpa garis yang membocorkan pasangan. | Tidak ada teks wajib di gambar; label HTML. | Bingkai kartu pencocokan. | P0 / Semua pasangan lesson; satu komponen CSS reusable. |

**Catatan label:** urutan planet 1–8 dan not-to-scale, label bagian tumbuhan, panah perubahan wujud, label dua bahasa warna/hewan, arah hadap robot, angka langkah tas, nama/nilai variabel, status pintu, dan caption waktu/kegiatan harus muncul sebagai HTML berdampingan dengan ilustrasi; detail lengkap di contoh visual setiap lesson. Untuk frame dekoratif, gunakan alt kosong saat tidak menambah informasi; alt yang tercatat digunakan jika gambar berdiri sendiri.


## 19. Interaction and Animation Storyboard

| Interaksi | Awal → aksi → respons | Backend & sukses | Error / retry | Akses & reduced motion |
| --- | --- | --- | --- | --- |
| Lesson navigation | Tahap 1/7 → Berikutnya atau Kembali → panel berganti, judul tahap dan indikator berubah. | Baca lesson terbit dan update last opened; pada panel akhir, tombol selesai menyimpan completion idempoten. | Konten arsip: kembali katalog; gagal load: Coba lagi. Tidak mengklaim tersimpan sebelum server sukses. | Tab/Enter/tap, fokus ke heading baru; tanpa slide transition. |
| Flashcard flip | Sisi depan → Balik → sisi belakang; Sebelumnya/Berikutnya; counter. | Data kartu terbit dari backend; semua dibuka menunjukkan selesai lokal, bukan formal score atau progress lesson. | Fetch gagal: retry; kartu tidak valid: kembali lesson/refresh. | Native button, screen reader baca sisi aktif; ganti langsung tanpa flip. |
| Matching | Item kiri belum dipilih → pilih kiri, pilih kanan → status cocok/belum; pasangan benar terkunci. | Server validasi pasangan/versi, menyimpan hasil percobaan dan ringkasan konfigurasi sesuai BR-15; semua benar = sukses aktivitas. | Pasangan salah bisa dicoba lagi; jaringan gagal jangan tandai benar; versi berbeda reload. | Klik/tap/Tab + Enter; aria-live; status teks/ikon; tanpa animasi. |
| Quick Check | Empat opsi → pilih dan Periksa → penjelasan benar/salah langsung. | Backend validasi practice terbit; tidak ada quiz attempt/nilai formal. | Gagal: retry; jawaban salah boleh coba lagi atau lanjut. | Radio dan tombol native; teks status; fokus pembahasan; tanpa shake. |
| Quiz submission | Start → opsi satu per soal → autosave → review → Kirim. | Snapshot start; server konfirmasi draft; submit final mengunci dan menampilkan nilai/pembahasan; jawaban kosong salah. | Autosave gagal tandai belum tersimpan; retry; resume attempt sama setelah login; submit gagal retry idempoten. | Radio, keyboard, mobile; no timer; loading teks; tanpa efek score besar. |
| Interest feedback | Empat opsi → pilih atau Lewati → konfirmasi status. | Simpan hanya pilihan eksplisit; skip tidak mengubah state; edit/delete recalc. | Simpan gagal: retry atau kembali, jangan mengklaim berhasil. | Radio/button; fokus status; teks selalu tersedia. |
| Adventure Complete | Panel ringkasan → Selesaikan materi → loading singkat → konfirmasi. | Server sukses: progress unik, CTA lanjut/kembali; skor dan minat bukan prasyarat. | Gagal: Coba lagi; tidak menambah duplikat; jika lesson tak tersedia kembali katalog. | Fokus pesan sukses; animasi ringan opsional, no confetti P0. |
| Discovery Starter | Dashboard baru → pilih kartu / Lewati → buka lesson atau katalog. | Preview no signal; pilih enrollment normal; skip flag, setelah completion pertama tidak dipromosikan. | World kosong disembunyikan dari Starter; fetch gagal retry/katalog. | Kartu button/link native, tap/keyboard, ilustrasi statis. |

**Batas implementasi:** belum menulis CSS/JS; micro-animation dasar berupa perubahan fokus/opacity, flip opsional dan progress sederhana; tidak ada engine. Semua error punya teks yang dapat dibaca.


## 20. Content Data Specification

Data berikut adalah model konten konseptual, bukan schema MySQL final. Seluruh file JSON UTF-8, array record, identifier string stabil, target status published/draft/archived, display_order integer; lesson stage, option, mapping, matching item merupakan nested record yang dapat dinormalisasi saat ERD atau disimpan sebagai payload tervalidasi sesuai PRD. Tidak menambah tabel Starter, stage, assets, atau matching pairs secara wajib. Admin dapat CRUD konten utama, validasi chain parent dan arsip bila memiliki histori.

| Tipe / file | ID, field wajib | Opsional | Relasi / validasi / urutan | Contoh aktual |
| --- | --- | --- | --- | --- |
| World / worlds.json | id, name, display_title, tagline, descriptions, objectives, module_ids, lesson_ids, publication_status, display_order | accent_color, asset_id, mascot, category_suggestion | Kategori usulan; 1:N module, quiz, assignment; parent valid, urutan katalog unik. | WORLD-CODING |
| Module / modules.json | id, world_id, title, lesson_ids, status, display_order | description, asset_id | N:1 world; urutan unik per world; 2 lesson pada seed. | MOD-C01 |
| Lesson / lessons.json | id, world_id, module_id, title, objective, stages, quick_check_ids, activity_id, status, display_order | asset_id, attachment metadata, next reference | N:1 module; world konsisten, 7 stage, ≥2 practice valid, ≥1 aktivitas; unique order per module. | LES-C01 |
| Lesson stage (nested) | id, order, title, payload sesuai tipe | asset_id, next_lesson_id | 1:7 lesson; order 1–7, payload allowlist; tidak perlu tabel baru. | LES-C01-ST01 |
| Flashcards / flashcards.json | id, world_id, lesson_id, front, back, objective, status, display_order | asset_id, illustration_description | N:1 lesson; front/back tidak kosong, order unik per lesson. | FC-C01-01 |
| Questions / questions.json | id, lesson_id, world_id, usage, text, options, correct_option_id, explanation, difficulty, objective, status, display_order | asset reference jika soal visual | Bank bersama; usage practice/quiz pada seed; tepat 4 opsi, 1 benar; practice feedback setiap opsi salah. Urutan per lesson+usage. | Q-C01-01 |
| Question options (nested) | id, text, display_order | asset_id | N:1 question, ID unik, teks unik per soal; kunci via correct_option_id. | Q-C01-01-A |
| Quiz / quizzes.json | id, world_id, title, instructions, question_refs, max_score, status, display_order | description | N:1 world; seed 5 soal, bobot sama; valid sebelum publish, snapshot saat start. | QUIZ-CODING |
| Quiz mapping (nested) | question_id, display_order, weight | — | M:N quiz–question; reference valid, tidak duplikat, bobot total 100. | QF-C01-01 |
| Challenge / challenges.json | id, lesson_id, world_id, type, left_items, right_items, correct_pairs, instructions, status, display_order | illustration_asset_id | N:1 lesson; matching 2–6 pasang bijektif; allowlist; tidak menambah engine. | CH-C02-01 |
| Matching pair (nested) | left_id, right_id; item id dan text | asset_id per item | Masing-masing item tepat sekali; pasangan internal; order kanan diacak saat tampil. | CH-C02-01-L01 / R01 |
| Assignment / assignments.json | id, world_id, title, steps, expected_deliverable, submission_format, rubric, status, display_order | example_answer, feedback_examples | N:1 world; rubrik total 100; validasi format dan akses file private. | ASG-CODING |
| Illustration / assets.json | id, related_id, filename, description, format, alt_text, priority, display_order, status | required_text, reusability | Referensi metadata; aset shared LEARNHUB; admin upload sesuai aturan. File aktual belum dibuat. | ASSET-C01 |
| Attachment metadata (lesson) | nama aman, storage key, MIME, ukuran ketika ada | caption, original label aman | Nullable; satu file per lesson menurut PRD; tidak ada file materi aktual di paket. | LES-C01: attachment null |
| Starter / discovery_starter.json | id, world_id, lesson_id, activity_id, preview_interaction, display_order, status | asset_id | Referensi existing lesson pertama; derived/config, tidak wajib tabel baru; filter published. | START-C |

### Contoh representasi data aktual (ringkas, bukan schema)
```json
{
  "lesson": {
    "id": "LES-C01",
    "module_id": "MOD-C01",
    "activity_id": "ACT-C01-FC",
    "quick_check_ids": [
      "Q-C01-01",
      "Q-C01-02"
    ]
  },
  "quiz_question_ref": {
    "question_id": "QF-C01-01",
    "display_order": 1,
    "weight": 20
  },
  "matching_pair": {
    "left_id": "CH-C02-01-L01",
    "right_id": "CH-C02-01-R01"
  }
}
```

### Pemisahan data learner dan internal
Teks learner-facing: stage 1–3, instruksi activity, prompt practice, opsi, feedback setelah validasi, tahap 6–7. Admin/internal: correct_option_id, explanation formal sebelum submit, correct_pairs, rubric, grading, publication metadata. JSON package tidak boleh berada pada public/ atau dikirim utuh ke browser. Untuk flashcard, back adalah konten belajar yang memang boleh dibuka. Formal quiz hanya mengirim teks soal dan opsi tanpa kunci/pembahasan hingga submit. Matching mengirim label item dan ID; validasi server. Practice membolehkan pembahasan langsung sesuai BR-06. Data runtime: enrollment, completion, feedback state, challenge attempt, quiz snapshot/draft/answers, submission versions; belum dibuat dalam paket ini.


## 21. Content Quality Assurance

### Audit konten

| Kategori | Hasil review rancangan | Batas verifikasi |
| --- | --- | --- |
| Kurikulum | 12 lesson lengkap, 7 tahap, urutan logis, satu konsep inti per lesson; 5–10 menit target. | Durasi aktual dan keterbacaan belum diuji pada pengguna. |
| Akurasi edukatif | Konsep coding, sapaan/kosakata, organ tumbuhan, habitat, urutan planet, perubahan wujud air diperiksa secara editorial dan sebagian dirujuk sumber §25. | Belum direview pengajar independen; contoh spesifik habitat dan pilihan bahasa perlu review final. |
| Asesmen | 39 soal; 24 practice dan 15 formal berbeda redaksi; semua formal terhubung ke lesson yang tersedia; opsi/kunci/penjelasan ditinjau. | Belum ada uji kesulitan empiris atau psikometrik; bukan tes bakat. |
| Interaksi | 12/12 lesson punya aktivitas; 29 kartu dan 7 matching; setiap world dua tipe; tidak ada drag wajib. | Keyboard, reduced-motion, render, jaringan dan backend baru spesifikasi. |
| Child safety | Tidak meminta identitas pribadi, tidak ada eksperimen fisik berisiko, skor tidak menjadi minat, feedback/Starter opsional. | Kebijakan produksi/privasi nyata dan uji anak belum dilakukan. |
| Teknis | 10 JSON terbaca, ID/referensi, jumlah, rubrik dan bobot lulus pemeriksaan programatis. | Belum migration, database, runtime, security test, atau UI test. |

### Validasi programatis aktual
**152 pemeriksaan logis lulus**, mencakup 444 identifier record/nested unik. Hitungan tidak sama dengan jumlah automated test aplikasi. Referensi berulang yang menunjuk record yang sama bukan duplikasi ID.

- Round-trip JSON UTF-8 dan 10 file tidak kosong.
- World/module/lesson parent-child dan urutan tahap; setiap lesson memiliki aktivitas, dua practice, referensi formal dan aset.
- Flashcard minimal lima per world dan satu matching minimal per world.
- 39 soal memiliki empat opsi unik, satu kunci valid, dan feedback salah.
- Matching: jumlah 2–6 dan bijeksi item kiri/kanan, label unik; makna pasangan ditinjau editorial.
- Setiap quiz lima soal yang memetakan seluruh empat lesson world, total 100; formal tidak identik redaksi dengan practice.
- Tiga rubric berjumlah 100; Starter menunjuk lesson pertama dan aktivitas existing.
- Aset memiliki related ID valid dan alt text; ID top-level, stage, activity, opsi, item pasangan unik.
- Markdown dibuat dari record yang sama dengan JSON untuk materi, soal, aktivitas, tugas, Starter dan aset.


## 22. PRD Traceability Matrix

| PRD v1.1 | Implementasi spesifikasi konten | Status |
| --- | --- | --- |
| §12; FR-05/07/26; BR-03/19 | 3 world, 6 modul, 12 lesson, 84 stage; §5–9; worlds/modules/lessons.json | Tercakup di rancangan |
| FR-10/27; BR-06 | 24 practice; §12; questions.json | Tercakup |
| FR-11/12/28; BR-07 | 3 kuis, 15 soal, bobot dan lifecycle; §13,19 | Tercakup; runtime nanti |
| FR-13–15/29/30; BR-08/09 | 3 assignment, rubrik, privacy, versi; §14 | Tercakup |
| FR-33/34/37; BR-15 | 29 flashcard, 7 matching, dua renderer; §10–11 | Tercakup P0 |
| FR-09/16; BR-05/19 | Completion dan progress terpisah dari nilai/minat; §7–9,19 | Tercakup |
| FR-17–19/42; BR-10/11/12/20; §23 | Starter dan UX copy, 14 contoh rule; §15–16 | Tercakup |
| FR-39; BR-16/21; NFR-03/13/14 | Maskot, ilustrasi, asset inventory, fallback; §17–19 | Tercakup sebagai brief |
| §26; BR-13/17 | Data konseptual, ID, publikasi/arsip, private package; §20 | Tercakup, ERD belum |
| §27/28; FR-35/36/38/43 | Privasi, P1 tidak wajib, tanpa engine atau skor minat | Tercakup |
| §32/35; DEC-05/06/07/09/18 | Review konten, validasi JSON, asumsi; §21/23 | Tercakup; test aplikasi belum |
| §34 | Konten untuk demo PBKK; poster dosen belum terverifikasi menurut PRD | Tidak ada klaim verifikasi baru |

Tidak mengubah ketentuan PRD. Account lifecycle dan CRUD teknis, dashboard admin, laporan, database serta artefak dosen tetap menjadi pekerjaan tahap berikutnya; bukan output content planning.


## 23. Assumptions and Open Decisions

| ID | Keputusan/usulan | Perlu review |
| --- | --- | --- |
| LC-DEC-01 | Nama maskot sementara Piko dan kompas bintang empat arah. | Nama, visual final, pemeriksaan kemiripan/merek pada UI/UX. |
| LC-DEC-02 | 5–10 menit lesson; 20–40 menit per world. | Uji durasi dengan pengajar atau evaluator dewasa, tanpa timer. |
| LC-DEC-03 | Starter mengarah lesson pertama penuh, bukan mini-game baru. | Konfirmasi DEC-18 PRD; preview tidak menyimpan sinyal. |
| LC-DEC-04 | 29 flashcard dan 7 matching set; teks mandiri dan ilustrasi reuse. | Konfirmasi apakah perlu lebih banyak gambar per kartu; tidak wajib P0. |
| LC-DEC-05 | 24 practice dan 15 soal formal berbeda; bobot 20. | Review kesesuaian pengajar dan tingkat kesulitan. |
| LC-DEC-06 | 3 assignment teks/satu PDF/JPEG/PNG max 5 MB. | Konfirmasi batas file dan rubric pada desain sistem. |
| LC-DEC-07 | Status published sebagai target seed; metadata attachment null. | Admin publish setelah validasi; tidak ada file lampiran wajib selain ilustrasi brief. |
| LC-DEC-08 | Asset inventory 42 termasuk 12 frame reusable, bukan 42 gambar final. | Finalisasi CSS/SVG/PNG, lisensi, kontras dan alt text saat design system. |
| LC-DEC-09 | Kategori Teknologi/Bahasa/Sains sebagai usulan. | Konfirmasi di ERD; tidak mengubah world sebagai course. |
| LC-DEC-10 | PRD v1.1 masih berstatus draft pada file sumber. | Review/approval PRD dan konten; poster dosen belum terverifikasi. |
| LC-DEC-11 | Sumber web dipakai sebagai pemeriksaan konsep; naskah orisinal. | Review akurasi dan aksesibilitas oleh pengajar sebelum publikasi nyata. |

Tidak ada deadline atau pembagian anggota yang diasumsikan. Tidak ada perubahan scope yang memerlukan lesson tambahan. Detail payload, database, renderer, status dan endpoint ditentukan pada System & Database Design; bila berbeda, perbarui traceability dan paket secara terkontrol.


## 24. Definition of Done

**Gate Step 02 (rancangan siap review):**

- [x] 3 world, 6 modul, 12 lesson lengkap dan 7 tahap per lesson.
- [x] Setiap lesson memiliki aktivitas P0, dua Quick Check dan refleksi sukarela.
- [x] 29 flashcard, 7 matching, 3 kuis formal, 3 tugas rubrik 100, 3 Starter.
- [x] UX copy minat, narasi maskot, visual brief, storyboard dan data specification.
- [x] Markdown, 10 JSON, README, ZIP; validasi struktur dan referensi.
- [x] Traceability PRD, asumsi, sumber dan batas verifikasi dicatat.
- [ ] Review dan persetujuan pengguna/pengajar terhadap isi; belum dilakukan.
- [ ] Desain aset final, ERD, UI, backend, database, integrasi dan uji aplikasi: bukan bagian Step 02.

Langkah berikutnya setelah persetujuan: System & Database Design. Rancang ERD, lifecycle state, kontrak payload, relasi dan validasi berdasarkan PRD dan paket ini. Jangan langsung mulai coding.


## 25. References

Sumber edukatif diakses melalui hasil pencarian web pada 15 Desember 2026; pemeriksaan konsep, bukan salinan materi atau pengujian pedagogis. Tidak mengklaim membuka sumber yang tidak tersedia.

- **R1 — LearnHub PRD v1.1**: Dokumen sumber lokal docs/PRD.md, 15 Desember 2026. §12, §14, §18, §21–23, §26, §28, §32, §35; acuan produk.
- **R2 — Code.org — Computer Science Fundamentals**: https://code.org/en-US/curriculum/computer-science-fundamentals. Pengenalan algoritma, kondisi, variabel; lihat juga https://studio.code.org/courses/coursee-2024/units/1/lessons/7 dan https://studio.code.org/courses/coursed-2023/units/1/lessons/12.
- **R3 — British Council LearnEnglish Kids — Word games**: https://learnenglishkids.britishcouncil.org/grammar-vocabulary/word-games. Referensi tingkat kosakata actions, colours, animals; contoh kalimat dan sapaan ditulis sendiri, bukan disalin.
- **R4 — The Huntington — Plant Parts**: https://www.huntington.org/education/digital-classroom-resources/all-about-plants/plant-parts. Fungsi organ tumbuhan; tambahan Oregon State University Extension https://extension.oregonstate.edu/catalog/em-9904-vegetative-plant-parts.
- **R5 — National Geographic Education — Habitat**: https://education.nationalgeographic.org/resource/habitat/. Definisi dan kebutuhan habitat, contoh sabana jerapah; contoh lain perlu review pengajar.
- **R6 — NASA Science — About the Planets**: https://science.nasa.gov/solar-system/planets/. Delapan planet dan status Pluto; urutan/ukuran https://science.nasa.gov/solar-system/planets/planet-sizes-and-locations-in-our-solar-system/.
- **R7 — USGS Water Science School — Water Science Glossary**: https://www.usgs.gov/water-science-school/science/water-science-glossary. Evaporasi dan kondensasi; lihat https://www.usgs.gov/water-science-school/science/condensation-and-water-cycle?page=1.
- **R8 — American Chemical Society — Lesson Plans**: https://www.acs.org/middleschoolchemistry/lessonplans.html. Konsep padat/cair/gas, mencair/membeku; hanya konsep, tidak mengadopsi eksperimen.

**Catatan:** materi sains membatasi contoh tumbuhan berbunga, habitat spesifik, delapan planet (Pluto planet katai), dan perubahan wujud air tanpa eksperimen fisik. Konten asli ditulis ulang dengan bahasa sederhana.

