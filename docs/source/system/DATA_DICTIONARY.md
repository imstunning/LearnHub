# LearnHub — Data Dictionary

**v1.0 | Draft desain untuk review | 15 Desember 2026**  
Acuan: PRD v1.1, LEARNING_CONTENT.md v1.0, ZIP konten asli, dan brief Step 03. Tidak ada implementasi atau perubahan sumber. [U] = usulan teknis, [A] = asumsi.

## Konvensi
InnoDB, utf8mb4, collation umum utf8mb4_0900_ai_ci; content_id/username canonical ASCII (uppercase ID, lowercase username), validasi regex dan unique. PK BIGINT UNSIGNED auto increment; ID publik boleh content_id atau numeric scoped ownership. UTC DATETIME(6), jam server disinkronkan, tampil Asia/Jakarta; tidak bergantung zona browser. BOOLEAN = TINYINT(1); ENUM dipilih untuk state kecil; JSON MySQL native. `none` berarti wajib diisi, bukan literal default; NULL hanya kolom nullable; UTC now diisi aplikasi secara konsisten. UQ kolom tunggal ditandai, composite tercantum per tabel. FK diindeks (tambahkan jika bukan prefix index); default RESTRICT untuk konten, aturan purge eksplisit di DATABASE_DESIGN. Seluruh string trim, batas karakter sesuai tipe, output escape. Contoh JSON pada kamus menunjukkan bentuk ringkas, bukan record valid lengkap. Generated guard tidak boleh diisi client. Semua timestamp dan owner dari server.

## roles
Dua role tetap.

| Kolom | Tipe/panjang | Key | Nullable | Default | Contoh | Validasi/deskripsi |
| --- | --- | --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | no | AUTO | 1 | Surrogate identity |
| code | VARCHAR(24) | UQ | no | none | explorer | Allowlist explorer/admin |
| label | VARCHAR(80) | - | no | none | Explorer | Nama tampilan |
| created_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu dibuat |
| updated_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu perubahan |

**Unique gabungan:** —. **Index tambahan:** —. PK/UQ/FK juga terindeks.

## users
Akun minimal dan lifecycle.

| Kolom | Tipe/panjang | Key | Nullable | Default | Contoh | Validasi/deskripsi |
| --- | --- | --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | no | AUTO | 1 | Surrogate identity |
| role_id | BIGINT UNSIGNED | FK:roles.id | no | none | 1 | Role server; admin awal via setup privat |
| username | VARCHAR(40) | UQ | no | none | explorer01 | Lowercase ASCII 3–40; trim |
| nickname | VARCHAR(40) | - | no | none | Bintang | 1–40 karakter; bukan identitas wajib |
| password_hash | VARCHAR(255) | - | no | none | [hash] | PHP password_hash; internal |
| status | ENUM(active,inactive,deleting) | - | no | active | active | deleting memblokir akses dan dapat diulang purge |
| must_change_password | BOOLEAN | - | no | true | true | Gate pertama/reset |
| session_version | INT UNSIGNED | - | no | 1 | 1 | Naik saat revoke seluruh sesi |
| onboarded_at | DATETIME(6) | - | yes | NULL | NULL | Onboarding selesai |
| starter_dismissed_at | DATETIME(6) | - | yes | NULL | NULL | Skip atau completion pertama |
| last_material_id | BIGINT UNSIGNED | FK:materials.id | yes | NULL | 1 | Terakhir dibuka global; boleh null |
| created_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu dibuat |
| updated_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu perubahan |

**Unique gabungan:** —. **Index tambahan:** role_id,status. PK/UQ/FK juga terindeks.

## categories
Kategori world.

| Kolom | Tipe/panjang | Key | Nullable | Default | Contoh | Validasi/deskripsi |
| --- | --- | --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | no | AUTO | 1 | Surrogate identity |
| name | VARCHAR(80) | UQ | no | none | Teknologi | Nama unik case-insensitive |
| slug | VARCHAR(80) | UQ | no | none | teknologi | Slug stabil |
| created_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu dibuat |
| updated_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu perubahan |

**Unique gabungan:** —. **Index tambahan:** —. PK/UQ/FK juga terindeks.

## assets
Metadata ilustrasi dan status kesiapan file; bukan file aktual.

| Kolom | Tipe/panjang | Key | Nullable | Default | Contoh | Validasi/deskripsi |
| --- | --- | --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | no | AUTO | 1 | Surrogate identity |
| content_id | VARCHAR(64) | UQ | no | none | ASSET-C01 | ID stabil; uppercase ASCII, immutable |
| name | VARCHAR(120) | - | no | none | coding-c01-robot-instruction | Nama aset |
| filename | VARCHAR(160) | - | no | none | world-coding.svg | Nama rencana, basename aman |
| alt_text | VARCHAR(500) | - | no | none | Robot pada jalur kotak | Wajib jika ilustratif; dekoratif dapat alt kosong sesuai konteks |
| related_ref | VARCHAR(64) | - | no | none | LES-C01 | Referensi brief, bukan FK polymorphic; validasi saat seed |
| brief_json | JSON | - | no | none | {"format":"SVG"} | Purpose, description, composition, required_text, format, priority, reusability |
| storage_key | VARCHAR(255) | UQ | yes | NULL | illustrations/abc.png | File nyata opsional; key internal aman |
| mime_type | VARCHAR(100) | - | yes | NULL | image/png | Hanya jika file tersedia |
| byte_size | INT UNSIGNED | - | yes | NULL | 1234 | Ukuran file aktual |
| readiness | ENUM(planned,ready) | - | no | planned | planned | Ready hanya setelah file valid |
| publication_status | ENUM(draft,published,archived) | - | no | draft | published | Status lokal; chain parent berlaku |
| display_order | SMALLINT UNSIGNED | - | no | 1 | 1 | Urutan positif |
| created_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu dibuat |
| updated_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu perubahan |

**Unique gabungan:** —. **Index tambahan:** readiness,publication_status. PK/UQ/FK juga terindeks.

## learning_worlds
World sekaligus course.

| Kolom | Tipe/panjang | Key | Nullable | Default | Contoh | Validasi/deskripsi |
| --- | --- | --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | no | AUTO | 1 | Surrogate identity |
| content_id | VARCHAR(64) | UQ | no | none | WORLD-CODING | ID stabil; uppercase ASCII, immutable |
| category_id | BIGINT UNSIGNED | FK:categories.id | no | none | 1 | Kategori wajib |
| name | VARCHAR(120) | - | no | none | Coding Adventure | Nama world |
| display_title | VARCHAR(120) | - | no | none | Petualangan Coding | Judul UI |
| tagline | VARCHAR(200) | - | no | none | Satu langkah | Tagline |
| short_description | VARCHAR(500) | - | no | none | Belajar logika | Card |
| full_description | TEXT | - | no | none | Jelajahi instruksi | Detail |
| accent_color | CHAR(7) | - | no | #7864DB | #7864DB | Hex #RRGGBB |
| asset_id | BIGINT UNSIGNED | FK:assets.id | yes | NULL | 1 | Ilustrasi |
| metadata_json | JSON | - | no | none | {"objectives":[]} | Tujuan, level, durasi, outcome, konsep visual dan rationale |
| starter_json | JSON | - | yes | NULL | {"id":"START-C"} | Referensi lesson/activity stabil, copy starter dan status; bukan engine baru |
| publication_status | ENUM(draft,published,archived) | - | no | draft | published | Status lokal; chain parent berlaku |
| display_order | SMALLINT UNSIGNED | - | no | 1 | 1 | Urutan positif |
| created_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu dibuat |
| updated_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu perubahan |

**Unique gabungan:** display_order. **Index tambahan:** category_id,publication_status. PK/UQ/FK juga terindeks.

## modules
Kelompok lesson.

| Kolom | Tipe/panjang | Key | Nullable | Default | Contoh | Validasi/deskripsi |
| --- | --- | --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | no | AUTO | 1 | Surrogate identity |
| content_id | VARCHAR(64) | UQ | no | none | MOD-C01 | ID stabil; uppercase ASCII, immutable |
| world_id | BIGINT UNSIGNED | FK:learning_worlds.id | no | none | 1 | Parent world |
| title | VARCHAR(160) | - | no | none | Cara Komputer Bekerja | Judul |
| description | TEXT | - | no | none | Dua penemuan | Deskripsi |
| asset_id | BIGINT UNSIGNED | FK:assets.id | yes | NULL | 1 | Ilustrasi |
| publication_status | ENUM(draft,published,archived) | - | no | draft | published | Status lokal; chain parent berlaku |
| display_order | SMALLINT UNSIGNED | - | no | 1 | 1 | Urutan positif |
| created_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu dibuat |
| updated_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu perubahan |

**Unique gabungan:** world_id,display_order. **Index tambahan:** world_id,publication_status,display_order. PK/UQ/FK juga terindeks.

## materials
Lesson tujuh tahap dalam JSON tervalidasi.

| Kolom | Tipe/panjang | Key | Nullable | Default | Contoh | Validasi/deskripsi |
| --- | --- | --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | no | AUTO | 1 | Surrogate identity |
| content_id | VARCHAR(64) | UQ | no | none | LES-C01 | ID stabil; uppercase ASCII, immutable |
| module_id | BIGINT UNSIGNED | FK:modules.id | no | none | 1 | Parent module |
| title | VARCHAR(160) | - | no | none | Instruksi komputer | Judul |
| objective | TEXT | - | no | none | Memilih instruksi | Tujuan |
| core_concept | TEXT | - | no | none | Instruksi jelas | Satu konsep |
| duration_min | TINYINT UNSIGNED | - | no | 5 | 5 | Estimasi bukan timer |
| duration_max | TINYINT UNSIGNED | - | no | 10 | 10 | >= min |
| asset_id | BIGINT UNSIGNED | FK:assets.id | yes | NULL | 1 | Ilustrasi |
| stages_json | JSON | - | no | none | [{"order":1}] | 7 stage allowlist; referensi content ID, bukan kunci formal |
| metadata_json | JSON | - | no | none | {"language":"id"} | Source, metadata admin, prerequisite refs, backend notes |
| attachment_key | VARCHAR(255) | UQ | yes | NULL | materials/abc.pdf | Private; satu lampiran |
| attachment_mime | VARCHAR(100) | - | yes | NULL | application/pdf | Nullable bersama key |
| attachment_size | INT UNSIGNED | - | yes | NULL | 1200 | <=5242880 |
| attachment_label | VARCHAR(160) | - | yes | NULL | Materi.pdf | Nama tampilan aman |
| version | INT UNSIGNED | - | no | 1 | 1 | Optimistic locking perubahan lesson |
| publication_status | ENUM(draft,published,archived) | - | no | draft | published | Status lokal; chain parent berlaku |
| display_order | SMALLINT UNSIGNED | - | no | 1 | 1 | Urutan positif |
| created_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu dibuat |
| updated_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu perubahan |

**Unique gabungan:** module_id,display_order. **Index tambahan:** module_id,publication_status,display_order. PK/UQ/FK juga terindeks.

## enrollments
Keikutsertaan world dan posisi terakhir.

| Kolom | Tipe/panjang | Key | Nullable | Default | Contoh | Validasi/deskripsi |
| --- | --- | --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | no | AUTO | 1 | Surrogate identity |
| user_id | BIGINT UNSIGNED | FK:users.id | no | none | 1 | Explorer pemilik |
| world_id | BIGINT UNSIGNED | FK:learning_worlds.id | no | none | 1 | World |
| last_material_id | BIGINT UNSIGNED | FK:materials.id | yes | NULL | 1 | Lesson terakhir di world; validasi chain |
| last_opened_at | DATETIME(6) | - | yes | NULL | NULL | UTC waktu akses |
| created_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu dibuat |
| updated_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu perubahan |

**Unique gabungan:** user_id,world_id. **Index tambahan:** user_id,last_opened_at. PK/UQ/FK juga terindeks.

## questions
Bank soal bersama.

| Kolom | Tipe/panjang | Key | Nullable | Default | Contoh | Validasi/deskripsi |
| --- | --- | --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | no | AUTO | 1 | Surrogate identity |
| content_id | VARCHAR(64) | UQ | no | none | Q-C01-01 | ID stabil; uppercase ASCII, immutable |
| material_id | BIGINT UNSIGNED | FK:materials.id | yes | NULL | 1 | Wajib untuk practice; quiz-only bisa null |
| world_id | BIGINT UNSIGNED | FK:learning_worlds.id | no | none | 1 | World scope; jika material ada harus sama |
| usage | ENUM(practice,quiz,both) | - | no | practice | practice | Pemilihan bank |
| text | TEXT | - | no | none | Perintah mana? | Pertanyaan |
| explanation | TEXT | - | no | none | Maju satu langkah | Internal sebelum formal submit |
| difficulty | VARCHAR(32) | - | no | dasar | dasar | Allowlist dasar/menengah atau label yang disetujui |
| learning_objective | TEXT | - | no | none | Memilih instruksi | Tujuan |
| version | INT UNSIGNED | - | no | 1 | 1 | Naik saat soal/opsi berubah |
| publication_status | ENUM(draft,published,archived) | - | no | draft | published | Status lokal; chain parent berlaku |
| display_order | SMALLINT UNSIGNED | - | no | 1 | 1 | Urutan positif |
| created_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu dibuat |
| updated_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu perubahan |

**Unique gabungan:** —. **Index tambahan:** material_id,usage,publication_status;world_id,publication_status. PK/UQ/FK juga terindeks.

## question_options
Opsi dan kunci satu per soal saat publish.

| Kolom | Tipe/panjang | Key | Nullable | Default | Contoh | Validasi/deskripsi |
| --- | --- | --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | no | AUTO | 1 | Surrogate identity |
| content_id | VARCHAR(64) | UQ | no | none | Q-C01-01-A | ID stabil |
| question_id | BIGINT UNSIGNED | FK:questions.id | no | none | 1 | Parent |
| text | TEXT | - | no | none | Maju 1 langkah | Teks opsi unik per soal |
| is_correct | BOOLEAN | - | no | false | true | Internal; tepat satu saat publish |
| incorrect_feedback | TEXT | - | yes | NULL | Coba lagi | Feedback practice salah |
| display_order | TINYINT UNSIGNED | - | no | 1 | 1 | 1–4 ketika published |
| created_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu dibuat |
| updated_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu perubahan |

**Unique gabungan:** question_id,display_order. **Index tambahan:** question_id,is_correct. PK/UQ/FK juga terindeks.

## quizzes
Definisi kuis formal.

| Kolom | Tipe/panjang | Key | Nullable | Default | Contoh | Validasi/deskripsi |
| --- | --- | --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | no | AUTO | 1 | Surrogate identity |
| content_id | VARCHAR(64) | UQ | no | none | QUIZ-CODING | ID stabil; uppercase ASCII, immutable |
| world_id | BIGINT UNSIGNED | FK:learning_worlds.id | no | none | 1 | World |
| title | VARCHAR(160) | - | no | none | Coding Adventure Quiz | Judul |
| description | TEXT | - | no | none | Lima soal | Deskripsi |
| instructions | TEXT | - | no | none | Pilih jawaban | Instruksi |
| metadata_json | JSON | - | no | none | {"max_score":100} | Learning objectives dan scoring description |
| version | INT UNSIGNED | - | no | 1 | 1 | Naik bila daftar/definisi berubah |
| publication_status | ENUM(draft,published,archived) | - | no | draft | published | Status lokal; chain parent berlaku |
| display_order | SMALLINT UNSIGNED | - | no | 1 | 1 | Urutan positif |
| created_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu dibuat |
| updated_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu perubahan |

**Unique gabungan:** world_id,display_order. **Index tambahan:** world_id,publication_status. PK/UQ/FK juga terindeks.

## quiz_questions
Pivot quiz dan bank soal.

| Kolom | Tipe/panjang | Key | Nullable | Default | Contoh | Validasi/deskripsi |
| --- | --- | --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | no | AUTO | 1 | Surrogate identity |
| quiz_id | BIGINT UNSIGNED | FK:quizzes.id | no | none | 1 | Quiz |
| question_id | BIGINT UNSIGNED | FK:questions.id | no | none | 1 | Soal eligible |
| position | SMALLINT UNSIGNED | - | no | 1 | 1 | Urutan unik |
| weight | DECIMAL(7,4) | - | no | none | 20.0000 | Bobot informatif setara 100/n; grading dari jumlah benar/n |
| created_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu dibuat |
| updated_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu perubahan |

**Unique gabungan:** quiz_id,question_id;quiz_id,position. **Index tambahan:** question_id. PK/UQ/FK juga terindeks.

## quiz_attempts
Snapshot immutable dan hasil kuis.

| Kolom | Tipe/panjang | Key | Nullable | Default | Contoh | Validasi/deskripsi |
| --- | --- | --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | no | AUTO | 1 | Surrogate identity |
| user_id | BIGINT UNSIGNED | FK:users.id | no | none | 1 | Pemilik |
| quiz_id | BIGINT UNSIGNED | FK:quizzes.id | no | none | 1 | Quiz asal |
| status | ENUM(in_progress,submitted) | - | no | in_progress | in_progress | Final tidak dapat diubah |
| active_guard | TINYINT UNSIGNED | generated | yes | derived | 1 | 1 jika in_progress, NULL jika submitted |
| snapshot_json | JSON | - | no | none | {"questions":[]} | Teks, opsi teracak, kunci, penjelasan, label; private immutable |
| started_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu start |
| submitted_at | DATETIME(6) | - | yes | NULL | NULL | Waktu submit |
| score | DECIMAL(5,2) | - | yes | NULL | 60.00 | 0–100 hanya submitted |
| version | INT UNSIGNED | - | no | 1 | 1 | Revision autosave/submit |
| start_key | CHAR(36) | - | no | none | UUID | Idempotency start/retake per user |
| created_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu dibuat |
| updated_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu perubahan |

**Unique gabungan:** user_id,quiz_id,active_guard;user_id,start_key. **Index tambahan:** quiz_id,status,submitted_at;user_id,status. PK/UQ/FK juga terindeks.

## quiz_answers
Jawaban draft/final per soal snapshot.

| Kolom | Tipe/panjang | Key | Nullable | Default | Contoh | Validasi/deskripsi |
| --- | --- | --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | no | AUTO | 1 | Surrogate identity |
| attempt_id | BIGINT UNSIGNED | FK:quiz_attempts.id | no | none | 1 | Attempt |
| snapshot_question_id | VARCHAR(64) | - | no | none | QF-C01-01 | ID dalam snapshot; bukan FK bank aktif |
| selected_option_id | VARCHAR(64) | - | yes | NULL | QF-C01-01-A | ID opsi milik snapshot; null kosong |
| is_correct | BOOLEAN | - | yes | NULL | true | Diisi saat submit saja |
| created_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu dibuat |
| updated_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu perubahan |

**Unique gabungan:** attempt_id,snapshot_question_id. **Index tambahan:** —. PK/UQ/FK juga terindeks.

## assignments
Tugas world dan rubrik.

| Kolom | Tipe/panjang | Key | Nullable | Default | Contoh | Validasi/deskripsi |
| --- | --- | --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | no | AUTO | 1 | Surrogate identity |
| content_id | VARCHAR(64) | UQ | no | none | ASG-CODING | ID stabil; uppercase ASCII, immutable |
| world_id | BIGINT UNSIGNED | FK:learning_worlds.id | no | none | 1 | World |
| title | VARCHAR(160) | - | no | none | Petunjuk Robot | Judul |
| description | TEXT | - | no | none | Buat algoritma | Deskripsi |
| content_json | JSON | - | no | none | {"rubric":[]} | Instruksi, tujuan, format, rubrik, contoh, feedback dan safety |
| version | INT UNSIGNED | - | no | 1 | 1 | Versi definisi |
| publication_status | ENUM(draft,published,archived) | - | no | draft | published | Status lokal; chain parent berlaku |
| display_order | SMALLINT UNSIGNED | - | no | 1 | 1 | Urutan positif |
| created_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu dibuat |
| updated_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu perubahan |

**Unique gabungan:** world_id,display_order. **Index tambahan:** world_id,publication_status. PK/UQ/FK juga terindeks.

## submissions
Induk unik dan status versi aktif.

| Kolom | Tipe/panjang | Key | Nullable | Default | Contoh | Validasi/deskripsi |
| --- | --- | --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | no | AUTO | 1 | Surrogate identity |
| user_id | BIGINT UNSIGNED | FK:users.id | no | none | 1 | Pemilik |
| assignment_id | BIGINT UNSIGNED | FK:assignments.id | no | none | 1 | Tugas |
| status | ENUM(submitted,graded,reopened) | - | no | submitted | submitted | Tidak ada row sebelum kirim |
| active_revision_id | BIGINT UNSIGNED | FK:submission_revisions.id | yes | NULL | 1 | Versi jawaban aktif; null saat pembuatan transaksi saja atau reopened |
| active_grade_id | BIGINT UNSIGNED | FK:submission_revisions.id | yes | NULL | 2 | Event grade aktif hanya graded |
| version | INT UNSIGNED | - | no | 1 | 1 | Optimistic locking |
| created_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu dibuat |
| updated_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu perubahan |

**Unique gabungan:** user_id,assignment_id. **Index tambahan:** assignment_id,status. PK/UQ/FK juga terindeks.

## submission_revisions
Riwayat append-only jawaban, grade, reopen.

| Kolom | Tipe/panjang | Key | Nullable | Default | Contoh | Validasi/deskripsi |
| --- | --- | --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | no | AUTO | 1 | Surrogate identity |
| submission_id | BIGINT UNSIGNED | FK:submissions.id | no | none | 1 | Induk |
| sequence_no | INT UNSIGNED | - | no | none | 1 | Urutan event |
| kind | ENUM(answer,grade,reopen) | - | no | none | answer | Jenis event |
| actor_id | BIGINT UNSIGNED | FK:users.id | yes | NULL | 1 | Pemilik atau admin; null jika admin dihapus |
| answer_revision_id | BIGINT UNSIGNED | FK:submission_revisions.id | yes | NULL | 1 | Grade/reopen menunjuk event answer pada induk sama |
| answer_text | TEXT | - | yes | NULL | Buka tas | Jawaban teks max 5000 karakter |
| file_key | VARCHAR(255) | UQ | yes | NULL | submissions/abc.pdf | Private satu file per answer |
| file_mime | VARCHAR(100) | - | yes | NULL | application/pdf | Tipe valid |
| file_size | INT UNSIGNED | - | yes | NULL | 1024 | <=5242880 |
| file_label | VARCHAR(160) | - | yes | NULL | Jawaban.pdf | Nama aman |
| assignment_snapshot | JSON | - | yes | NULL | {"rubric":[]} | Saat answer; definisi dan rubrik versi aktif |
| score | DECIMAL(5,2) | - | yes | NULL | 80.00 | Grade saja 0–100 |
| rubric_scores | JSON | - | yes | NULL | [30,35,10,5] | Grade saja; sesuai snapshot dan total |
| feedback | TEXT | - | yes | NULL | Langkah jelas | Grade saja; konstruktif |
| reason | VARCHAR(500) | - | yes | NULL | Revisi urutan | Reopen atau koreksi grade wajib |
| request_key | CHAR(36) | - | no | none | UUID | Idempotency event |
| created_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu event immutable |

**Unique gabungan:** submission_id,sequence_no;submission_id,request_key. **Index tambahan:** submission_id,kind. PK/UQ/FK juga terindeks.

## learning_progress
Penyelesaian lesson historis.

| Kolom | Tipe/panjang | Key | Nullable | Default | Contoh | Validasi/deskripsi |
| --- | --- | --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | no | AUTO | 1 | Surrogate identity |
| user_id | BIGINT UNSIGNED | FK:users.id | no | none | 1 | Explorer |
| material_id | BIGINT UNSIGNED | FK:materials.id | no | none | 1 | Lesson stabil |
| completed_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Completion pertama; tidak di-reset |
| created_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu dibuat |
| updated_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu perubahan |

**Unique gabungan:** user_id,material_id. **Index tambahan:** material_id,completed_at. PK/UQ/FK juga terindeks.

## interest_events
State efektif per target, bukan log nilai lama.

| Kolom | Tipe/panjang | Key | Nullable | Default | Contoh | Validasi/deskripsi |
| --- | --- | --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | no | AUTO | 1 | Surrogate identity |
| user_id | BIGINT UNSIGNED | FK:users.id | no | none | 1 | Pemilik |
| world_id | BIGINT UNSIGNED | FK:learning_worlds.id | no | none | 1 | World scope |
| material_id | BIGINT UNSIGNED | FK:materials.id | yes | NULL | 1 | Null untuk direct; cocok world untuk feedback |
| kind | ENUM(preference,feedback) | - | no | none | feedback | Jenis sinyal |
| target_guard | BIGINT UNSIGNED | generated | no | derived | 1 | COALESCE(material_id,0) |
| value | ENUM(want_try,love,like,not_interested) | - | no | none | love | Allowlist sesuai kind |
| signal_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu pilihan terbaru |
| created_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu dibuat |
| updated_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu perubahan |

**Unique gabungan:** user_id,world_id,kind,target_guard. **Index tambahan:** user_id,world_id,signal_at. PK/UQ/FK juga terindeks.

## flashcards
Sisi depan dan belakang kartu.

| Kolom | Tipe/panjang | Key | Nullable | Default | Contoh | Validasi/deskripsi |
| --- | --- | --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | no | AUTO | 1 | Surrogate identity |
| content_id | VARCHAR(64) | UQ | no | none | FC-C01-01 | ID stabil; uppercase ASCII, immutable |
| material_id | BIGINT UNSIGNED | FK:materials.id | no | none | 1 | Lesson |
| front | TEXT | - | no | none | Hello | Teks depan |
| back | TEXT | - | no | none | Halo | Teks belakang |
| asset_id | BIGINT UNSIGNED | FK:assets.id | yes | NULL | 1 | Ilustrasi opsional |
| illustration_description | TEXT | - | yes | NULL | Panel visual | Brief |
| learning_objective | TEXT | - | no | none | Mengenal sapaan | Tujuan |
| publication_status | ENUM(draft,published,archived) | - | no | draft | published | Status lokal; chain parent berlaku |
| display_order | SMALLINT UNSIGNED | - | no | 1 | 1 | Urutan positif |
| created_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu dibuat |
| updated_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu perubahan |

**Unique gabungan:** material_id,display_order. **Index tambahan:** material_id,publication_status. PK/UQ/FK juga terindeks.

## challenges
Konfigurasi matching reusable.

| Kolom | Tipe/panjang | Key | Nullable | Default | Contoh | Validasi/deskripsi |
| --- | --- | --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | no | AUTO | 1 | Surrogate identity |
| content_id | VARCHAR(64) | UQ | no | none | CH-C02-01 | ID stabil; uppercase ASCII, immutable |
| material_id | BIGINT UNSIGNED | FK:materials.id | no | none | 1 | Lesson |
| name | VARCHAR(160) | - | no | none | Temukan pasangan | Judul |
| type | ENUM(matching,ordering,grid) | - | no | matching | matching | P0 matching saja |
| learning_objective | TEXT | - | no | none | Mencocokkan | Tujuan |
| instructions | TEXT | - | no | none | Pilih pasangan | Instruksi |
| payload_json | JSON | - | no | none | {"left_items":[],"correct_pairs":[]} | Items, pairs dan feedback; internal key |
| asset_id | BIGINT UNSIGNED | FK:assets.id | yes | NULL | 1 | Ilustrasi |
| version | INT UNSIGNED | - | no | 1 | 1 | Naik tiap konfigurasi berubah |
| publication_status | ENUM(draft,published,archived) | - | no | draft | published | Status lokal; chain parent berlaku |
| display_order | SMALLINT UNSIGNED | - | no | 1 | 1 | Urutan positif |
| created_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu dibuat |
| updated_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu perubahan |

**Unique gabungan:** material_id,display_order. **Index tambahan:** material_id,publication_status. PK/UQ/FK juga terindeks.

## challenge_attempts
Percobaan matching nonformal.

| Kolom | Tipe/panjang | Key | Nullable | Default | Contoh | Validasi/deskripsi |
| --- | --- | --- | --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK | no | AUTO | 1 | Surrogate identity |
| user_id | BIGINT UNSIGNED | FK:users.id | no | none | 1 | Explorer |
| challenge_id | BIGINT UNSIGNED | FK:challenges.id | no | none | 1 | Challenge |
| challenge_version | INT UNSIGNED | - | no | none | 1 | Versi saat start |
| snapshot_json | JSON | - | no | none | {"pairs":[]} | Ringkasan konfigurasi internal |
| matched_json | JSON | - | no | none | [] | Pasangan tervalidasi; unik |
| status | ENUM(in_progress,completed,stale) | - | no | in_progress | in_progress | Stale jika versi berubah |
| start_key | CHAR(36) | - | no | none | UUID | Idempotency start |
| version | INT UNSIGNED | - | no | 1 | 1 | Revision mutation |
| completed_at | DATETIME(6) | - | yes | NULL | NULL | Selesai semua pasangan |
| created_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu dibuat |
| updated_at | DATETIME(6) | - | no | UTC now | 2026-12-15 00:00:00 | Waktu perubahan |

**Unique gabungan:** user_id,start_key. **Index tambahan:** user_id,challenge_id,status. PK/UQ/FK juga terindeks.

