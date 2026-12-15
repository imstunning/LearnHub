# LearnHub — Database Design

**v1.0 | Draft desain untuk review | 15 Desember 2026**  
Acuan: PRD v1.1, LEARNING_CONTENT.md v1.0, ZIP konten asli, dan brief Step 03. Tidak ada implementasi atau perubahan sumber. [U] = usulan teknis, [A] = asumsi.

## 1. Keputusan model [U]
22 tabel domain, 21 dari PRD tetap, ditambah `assets` untuk metadata 42 brief yang direferensikan lintas world, module, lesson, flashcard, matching. Ini memudahkan CRUD, FK untuk aset utama dan reuse; bukan 42 gambar final. Jika aset hanya dekorasi statis dan admin tidak perlu reuse, alternatif adalah metadata inline (21 tabel), tetapi akan menduplikasi metadata. Tidak ada tabel stage, matching pair, starter, achievement, kelas paralel, atau recommendation score. CI4 session file driver (bukan tabel) untuk skala demo; jika memilih Shield atau DB session kelak hitungan berubah dan perlu revisi. Satu model autentikasi saja.

| PRD entity | Proposed table | Alasan |
| --- | --- | --- |
| Roles | roles | Dua role tetap |
| Users | users | Akun minimal dan lifecycle |
| Categories | categories | Kategori world |
| Learning Worlds | learning_worlds | World sekaligus course |
| Modules | modules | Kelompok lesson |
| Materials/Lessons | materials | Lesson tujuh tahap dalam JSON tervalidasi |
| Enrollments | enrollments | Keikutsertaan world dan posisi terakhir |
| Questions | questions | Bank soal bersama |
| Question Options | question_options | Opsi dan kunci satu per soal saat publish |
| Quizzes | quizzes | Definisi kuis formal |
| Quiz Questions | quiz_questions | Pivot quiz dan bank soal |
| Quiz Attempts | quiz_attempts | Snapshot immutable dan hasil kuis |
| Quiz Answers | quiz_answers | Jawaban draft/final per soal snapshot |
| Assignments | assignments | Tugas world dan rubrik |
| Submissions | submissions | Induk unik dan status versi aktif |
| Learning Progress | learning_progress | Penyelesaian lesson historis |
| Interest Events | interest_events | State efektif per target, bukan log nilai lama |
| Flashcards | flashcards | Sisi depan dan belakang kartu |
| Challenges | challenges | Konfigurasi matching reusable |
| Challenge Attempts | challenge_attempts | Percobaan matching nonformal |
| Submission Revisions | submission_revisions | Riwayat append-only jawaban, grade, reopen |
| Tambahan | assets | Metadata ilustrasi dan status kesiapan file; bukan file aktual |

## 2. Pendekatan lesson stages
| Opsi | Keunggulan | Keterbatasan | Keputusan |
| --- | --- | --- | --- |
| 7 kolom tetap | Query sederhana | Payload heterogen, banyak kolom nullable | Tidak |
| JSON tervalidasi per material | Sesuai package; form admin 7 section; reusable renderer | Tidak ada FK native untuk nested reference | Dipilih, service validation wajib |
| Tabel stages terpisah | FK dan row-level editing | 7 row/lesson, tetap butuh JSON untuk payload yang berbeda | Tidak perlu MVP |


Admin mengedit tujuh panel form, bukan raw JSON wajib. Stage 4 picker flashcard/challenge; stage 5 picker soal; stage 7 picker next lesson. Service validasi allowlist schema, same-world dan status, menolak referensi rusak; version increment per perubahan. Tidak menambah game engine.

## 3. ERD dan cardinality
[ERD lengkap Mermaid](diagrams/erd/full.mmd) | [ERD ringkas SVG](diagrams/erd/summary.svg). Diagram domain: accounts, content, assessment, assignments, discovery. Relasi opsional di bawah berarti child FK boleh NULL; satu parent dapat memiliki 0..N child. Hubungan 1:1 logis antara submission dan active grade/answer dibatasi oleh invariant parent yang sama; pointer unik secara makna bukan dua model jawaban terpisah.
| Parent | Child | FK | Parent per child |
| --- | --- | --- | --- |
| roles | users | role_id | 1 |
| materials | users | last_material_id | 0..1 |
| categories | learning_worlds | category_id | 1 |
| assets | learning_worlds | asset_id | 0..1 |
| learning_worlds | modules | world_id | 1 |
| assets | modules | asset_id | 0..1 |
| modules | materials | module_id | 1 |
| assets | materials | asset_id | 0..1 |
| users | enrollments | user_id | 1 |
| learning_worlds | enrollments | world_id | 1 |
| materials | enrollments | last_material_id | 0..1 |
| materials | questions | material_id | 0..1 |
| learning_worlds | questions | world_id | 1 |
| questions | question_options | question_id | 1 |
| learning_worlds | quizzes | world_id | 1 |
| quizzes | quiz_questions | quiz_id | 1 |
| questions | quiz_questions | question_id | 1 |
| users | quiz_attempts | user_id | 1 |
| quizzes | quiz_attempts | quiz_id | 1 |
| quiz_attempts | quiz_answers | attempt_id | 1 |
| learning_worlds | assignments | world_id | 1 |
| users | submissions | user_id | 1 |
| assignments | submissions | assignment_id | 1 |
| submission_revisions | submissions | active_revision_id | 0..1 |
| submission_revisions | submissions | active_grade_id | 0..1 |
| submissions | submission_revisions | submission_id | 1 |
| users | submission_revisions | actor_id | 0..1 |
| submission_revisions | submission_revisions | answer_revision_id | 0..1 |
| users | learning_progress | user_id | 1 |
| materials | learning_progress | material_id | 1 |
| users | interest_events | user_id | 1 |
| learning_worlds | interest_events | world_id | 1 |
| materials | interest_events | material_id | 0..1 |
| materials | flashcards | material_id | 1 |
| assets | flashcards | asset_id | 0..1 |
| materials | challenges | material_id | 1 |
| assets | challenges | asset_id | 0..1 |
| users | challenge_attempts | user_id | 1 |
| challenges | challenge_attempts | challenge_id | 1 |


M:N users–worlds (enrollments), users–materials (learning_progress), quizzes–questions (quiz_questions), users–quiz/challenge/assignment lewat attempt/submission. `interest_events` preference world dengan material null, feedback material dengan world cocok.

## 4. Normalisasi dan invariants
Master data 3NF secara umum; `questions.world_id` redundant jika material ada tetapi dibutuhkan untuk quiz-only tanpa material; service memastikan parent cocok. JSON hanya untuk payload kecil yang dibaca bersama atau snapshot historis immutable; tidak menyimpan daftar relasi utama duplikat. `starter_json`, `stages_json` dan payload image refs bukan FK native: dependency validator sebelum update/delete/archive memeriksa semua referensi (MVP dataset kecil, dapat scan scoped); transaksi dan lock parent terkait mencegah race. Untuk data besar nanti gunakan junction table.

- UNIQUE `(user_id,quiz_id,active_guard)` dengan generated guard 1 untuk in_progress dan NULL untuk submitted (MySQL unique menerima multiple NULL); unique `(user_id,start_key)` menangani retry start/retake. Quiz answers key `(attempt_id,snapshot_question_id)` tidak FK ke bank yang bisa berubah. Snapshot dan version hanya server.
- UNIQUE `(user_id,world_id,kind,target_guard)` dengan target_guard COALESCE(material_id,0), ID positif; check preference null/material feedback non-null; validasi nilai kind dan world consistency.
- Unique enrollment, completion, submission, pivot order dan opsi sesuai dictionary; question tepat 4 opsi dengan satu benar saat published, grade sum 0–100, matching bijection. Validasi lintas row melalui service, CHECK untuk range/status/nullable consistency yang feasible.
- Submission active_revision_id dan active_grade_id merujuk event pada submission sama; event grade/reopen menunjuk answer event pada submission sama. Lock parent, append-only revisions, sequence monotonik; tidak mengubah event lama. FK siklus submissions↔revisions dan users→materials ditambahkan setelah semua tabel terkait tersedia; pointer nullable saat insert/purge.
- `assets.readiness=ready` mensyaratkan storage key, MIME, ukuran; planned semua null. P0 launch gate maskot orisinal dan ilustrasi tiga world ready; materi teks dapat dipreview admin dengan fallback/alt sebelum aset final.
- `quiz_questions.weight` deskriptif; nilai formal hitung jumlah benar/n agar 100 tepat bahkan jika 3 soal. Validasi bobot setara dalam toleransi pembulatan.

## 5. Archive/delete dan transaksi
Konten yang direferensikan runtime/JSON tidak hard delete; arsip mempertahankan histori. Draft tanpa reference boleh delete, opsi soal yang sudah masuk snapshot boleh direvisi/dihapus dari master (snapshot independen) namun perubahan published harus valid dan quiz baru tidak valid diblokir. Parent archive membuat child tidak efektif tanpa menghapus status lokal. Archive challenge/flashcard/soal practice yang membuat lesson published invalid ditolak atau admin memilih archive lesson atomik. Category terpakai tidak dihapus. Aset terpakai tidak dihapus; ganti file melalui validasi, hapus file lama setelah commit. Histori quiz snapshot tetap dapat resume/review meskipun parent diarsip; user status tetap diperiksa. Assignment historis tetap dapat dibaca pemilik/admin.

Delete account: 1) lock user, status deleting + session_version++, commit; 2) kumpulkan file_key dari semua revision, hapus file private secara idempoten (file hilang dianggap sudah selesai), bila gagal tetap deleting untuk retry; 3) transaksi lock user, null active pointers, hapus revisions, submissions, answers dan attempts, challenge attempts, interest, progress, enrollment, user. Jangan menghapus content master. Tidak ada DB cascade yang tanpa sengaja menghapus hasil belajar saat archive; FK RESTRICT default, actor_id nullable dengan SET NULL bila admin offline dihapus; `last_material_id` nullable SET NULL hanya untuk deletion unreferenced; child runtime purge eksplisit, bukan cascade buta. Backup retensi dan prosedur purge perlu review sebelum real child data. File/DB bukan transaksi tunggal; staging + compensating cleanup dan restricted retry meminimalkan orphan.

## 6. Index/transaction strategy
Lihat DATA_DICTIONARY untuk PK/UQ/FK/index per tabel. Query utama: katalog by parent/status/order; progress join user/material; attempt lookup user/status, quiz/status/submitted_at; submission assignment/status; interest by user/world/signal_at. Gunakan bounded pagination; EXPLAIN saat implementasi, belum diukur. Semua write penting transaction InnoDB, lock user dahulu lalu parent resource/attempt/submission, lock sorted ID untuk beberapa konten. Duplicate-key catch → reread idempotent resource, deadlock bounded retry dengan request key dan tidak mengeksekusi file promotion dua kali. Server version compare untuk autosave/admin edit; content selain yang punya version gunakan row lock dan updated_at precondition (microseconds). Consistent read transaction untuk snapshot kuis dan laporan.

## 7. Seeding
Baca CONTENT_MAPPING.md; upsert stable content_id, resolve IDs, draft → validate → published. Tidak menjalankan SQL/migrations di tahap ini. Hanya data sintetis. Urutan migrasi roles/categories/assets/worlds/modules/materials/users/enrollments/questions/options/quizzes/pivot/attempts/answers/assignments/submissions/revisions/progress/interest/flashcards/challenges/challenge_attempts, FK sirkular ditambahkan terakhir. Urutan seeding berbeda karena referensi JSON perlu validasi tahap akhir.
