# LearnHub — Content Package to Database Mapping

**v1.0 | Draft desain untuk review | 15 Desember 2026**  
Acuan: PRD v1.1, LEARNING_CONTENT.md v1.0, ZIP konten asli, dan brief Step 03. Tidak ada implementasi atau perubahan sumber. [U] = usulan teknis, [A] = asumsi.

## Audit sumber ZIP
| File | Record aktual |
| --- | --- |
| assets.json | 42 |
| assignments.json | 3 |
| challenges.json | 7 |
| discovery_starter.json | 3 |
| flashcards.json | 29 |
| lessons.json | 12 |
| modules.json | 6 |
| questions.json | 39 |
| quizzes.json | 3 |
| worlds.json | 3 |

Stage 84; opsi 156; pivot 15; pasangan 26. SHA256 ZIP: `d943382a99624e024c01ffa058a331d7e1879c98e7aff109e9c25fab1b503612`.

## Aturan konversi
Sumber master adalah record top-level per jenis. ID string stabil → lookup PK BIGINT, tidak membuat duplikat dari referensi. String → trim UTF-8, integer → range check, boolean strict, JSON → native JSON dengan allowlist struktur; `null` bukan string kosong. Status sumber published ialah target, bukan bukti publikasi; seed draft dulu, validasi dan publish setelah aset minimum siap. Field derived hanya diverifikasi, tidak diduplikasi. Metadata admin/internal tidak diserialisasi utuh ke browser. Seluruh referensi nested diselesaikan/validasi saat seed dan publish; pada runtime gunakan service, bukan parsing file publik.

## worlds.json → learning_worlds
| Field source | Target | Transformasi/validasi | Exposure |
| --- | --- | --- | --- |
| accent_color | accent_color | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| activity_types | metadata_json.activity_types | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| asset_id | asset_id | Resolve by stable ID to PK; nullable only if source optional; reject missing | safe projection only |
| assignment_id | derived: assignments.world_id | Cross-check source reference against master records; do not store redundant list | derived |
| category_suggestion | category_id | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| discovery_starter_id | starter_json.id | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| display_order | display_order | Positive integer; validate scope order | learner/admin |
| display_title | display_title | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| duration_minutes | metadata_json.duration_minutes | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| full_description | full_description | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| id | content_id | Stable ID unique, uppercase ASCII; upsert by content_id | internal identifier/route safe |
| illustration_concept | metadata_json.illustration_concept | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| interest_rationale | metadata_json.interest_rationale | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| lesson_ids | derived: materials.module_id | Cross-check source reference against master records; do not store redundant list | derived |
| mascot_concept | metadata_json.mascot_concept | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| module_ids | derived: modules.world_id | Cross-check source reference against master records; do not store redundant list | derived |
| name | name | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| objectives | metadata_json.objectives | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| outcomes | metadata_json.outcomes | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| publication_status | publication_status | Allowlist; draft initially; publish after validation | admin |
| short_description | short_description | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| tagline | tagline | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| target_level | metadata_json.target_level | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |

## modules.json → modules
| Field source | Target | Transformasi/validasi | Exposure |
| --- | --- | --- | --- |
| asset_id | asset_id | Resolve by stable ID to PK; nullable only if source optional; reject missing | safe projection only |
| description | description | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| display_order | display_order | Positive integer; validate scope order | learner/admin |
| id | content_id | Stable ID unique, uppercase ASCII; upsert by content_id | internal identifier/route safe |
| lesson_ids | derived: materials.module_id | Cross-check source reference against master records; do not store redundant list | derived |
| publication_status | publication_status | Allowlist; draft initially; publish after validation | admin |
| title | title | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| world_id | world_id | Resolve by stable ID to PK; nullable only if source optional; reject missing | safe projection only |

## lessons.json → materials
| Field source | Target | Transformasi/validasi | Exposure |
| --- | --- | --- | --- |
| activity_id | stages_json[3].activity.id (stage order 4; validate) | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| admin_metadata | metadata_json.admin_metadata | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| asset_id | asset_id | Resolve by stable ID to PK; nullable only if source optional; reject missing | safe projection only |
| backend_requirements | metadata_json.backend_requirements | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| core_concept | core_concept | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| display_order | display_order | Positive integer; validate scope order | learner/admin |
| duration_minutes | duration_min,duration_max | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| formal_question_ids | derived: questions.material_id + quiz usage | Cross-check source reference against master records; do not store redundant list | derived |
| id | content_id | Stable ID unique, uppercase ASCII; upsert by content_id | internal identifier/route safe |
| module_id | module_id | Resolve by stable ID to PK; nullable only if source optional; reject missing | safe projection only |
| objective | objective | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| prerequisite_lesson_ids | metadata_json.prerequisite_lesson_ids | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| publication_status | publication_status | Allowlist; draft initially; publish after validation | admin |
| quick_check_ids | stages_json stage 5 question_ids (validate) | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| source_reference | metadata_json.source_reference | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| stages | stages_json | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| title | title | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| world_id | derived: modules.world_id | Cross-check source reference against master records; do not store redundant list | derived |

## flashcards.json → flashcards
| Field source | Target | Transformasi/validasi | Exposure |
| --- | --- | --- | --- |
| asset_id | asset_id | Resolve by stable ID to PK; nullable only if source optional; reject missing | safe projection only |
| back | back | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| display_order | display_order | Positive integer; validate scope order | learner/admin |
| front | front | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| id | content_id | Stable ID unique, uppercase ASCII; upsert by content_id | internal identifier/route safe |
| illustration_description | illustration_description | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| learning_objective | learning_objective | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| lesson_id | material_id | Resolve by stable ID to PK; nullable only if source optional; reject missing | safe projection only |
| publication_status | publication_status | Allowlist; draft initially; publish after validation | admin |
| world_id | derived: materials -> modules.world_id | Cross-check source reference against master records; do not store redundant list | derived |

## questions.json → questions
| Field source | Target | Transformasi/validasi | Exposure |
| --- | --- | --- | --- |
| correct_option_id | question_options.is_correct | Normalize nested rows or derive flag; see nested mapping below | internal except safe options |
| difficulty | difficulty | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| display_order | display_order | Positive integer; validate scope order | learner/admin |
| explanation | explanation | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| id | content_id | Stable ID unique, uppercase ASCII; upsert by content_id | internal identifier/route safe |
| incorrect_feedback | question_options.incorrect_feedback | Normalize nested rows or derive flag; see nested mapping below | internal except safe options |
| learning_objective | learning_objective | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| lesson_id | material_id | Resolve by stable ID to PK; nullable only if source optional; reject missing | safe projection only |
| options | question_options rows | Normalize nested rows or derive flag; see nested mapping below | internal except safe options |
| publication_status | publication_status | Allowlist; draft initially; publish after validation | admin |
| text | text | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| usage | usage | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| world_id | world_id | Resolve by stable ID to PK; nullable only if source optional; reject missing | safe projection only |

## quizzes.json → quizzes
| Field source | Target | Transformasi/validasi | Exposure |
| --- | --- | --- | --- |
| description | description | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| display_order | display_order | Positive integer; validate scope order | learner/admin |
| id | content_id | Stable ID unique, uppercase ASCII; upsert by content_id | internal identifier/route safe |
| instructions | instructions | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| learning_objectives | metadata_json.learning_objectives | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| max_score | metadata_json.max_score | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| publication_status | publication_status | Allowlist; draft initially; publish after validation | admin |
| question_refs | quiz_questions rows | Normalize nested rows or derive flag; see nested mapping below | internal except safe options |
| scoring | metadata_json.scoring | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| title | title | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| world_id | world_id | Resolve by stable ID to PK; nullable only if source optional; reject missing | safe projection only |

## challenges.json → challenges
| Field source | Target | Transformasi/validasi | Exposure |
| --- | --- | --- | --- |
| accessibility_alternative | payload_json.accessibility_alternative | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| completion_condition | payload_json.completion_condition | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| correct_pairs | payload_json.correct_pairs | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| display_order | display_order | Positive integer; validate scope order | learner/admin |
| id | content_id | Stable ID unique, uppercase ASCII; upsert by content_id | internal identifier/route safe |
| illustration_asset_id | asset_id | Resolve by stable ID to PK; nullable only if source optional; reject missing | safe projection only |
| illustration_requirements | payload_json.illustration_requirements | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| instructions | instructions | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| interaction_behavior | payload_json.interaction_behavior | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| learning_objective | learning_objective | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| left_items | payload_json.left_items | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| lesson_id | material_id | Resolve by stable ID to PK; nullable only if source optional; reject missing | safe projection only |
| name | name | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| publication_status | publication_status | Allowlist; draft initially; publish after validation | admin |
| retry_feedback | payload_json.retry_feedback | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| right_items | payload_json.right_items | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| success_feedback | payload_json.success_feedback | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| type | type | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| world_id | derived: materials -> modules.world_id | Cross-check source reference against master records; do not store redundant list | derived |

## assignments.json → assignments
| Field source | Target | Transformasi/validasi | Exposure |
| --- | --- | --- | --- |
| description | description | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| display_order | display_order | Positive integer; validate scope order | learner/admin |
| example_answer | content_json.example_answer | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| expected_deliverable | content_json.expected_deliverable | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| feedback_examples | content_json.feedback_examples | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| id | content_id | Stable ID unique, uppercase ASCII; upsert by content_id | internal identifier/route safe |
| learning_objective | content_json.learning_objective | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| publication_status | publication_status | Allowlist; draft initially; publish after validation | admin |
| rubric | content_json.rubric | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| safety_privacy | content_json.safety_privacy | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| step_by_step | content_json.step_by_step | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| submission_format | content_json.submission_format | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| title | title | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| world_id | world_id | Resolve by stable ID to PK; nullable only if source optional; reject missing | safe projection only |

## discovery_starter.json → learning_worlds
| Field source | Target | Transformasi/validasi | Exposure |
| --- | --- | --- | --- |
| activity_id | starter_json.activity_id | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| asset_id | starter_json.asset_id | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| display_order | starter_json.display_order | Positive integer; validate scope order | learner/admin |
| display_title | starter_json.display_title | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| estimated_duration_minutes | starter_json.estimated_duration_minutes | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| id | starter_json.id | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| lesson_id | starter_json.lesson_id | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| preview_interaction | starter_json.preview_interaction | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| publication_status | starter_json.publication_status | Allowlist; draft initially; publish after validation | admin |
| recommendation_behavior | starter_json.recommendation_behavior | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| reflection_prompt | starter_json.reflection_prompt | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| short_description | starter_json.short_description | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| world_id | resolve learning_worlds.content_id | Resolve by stable ID to PK; nullable only if source optional; reject missing | safe projection only |

## assets.json → assets
| Field source | Target | Transformasi/validasi | Exposure |
| --- | --- | --- | --- |
| alt_text | alt_text | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| composition | brief_json.composition | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| description | brief_json.description | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| display_order | display_order | Positive integer; validate scope order | learner/admin |
| filename | filename | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| format | brief_json.format | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| id | content_id | Stable ID unique, uppercase ASCII; upsert by content_id | internal identifier/route safe |
| name | name | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| priority | brief_json.priority | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| publication_status | publication_status | Allowlist; draft initially; publish after validation | admin |
| purpose | brief_json.purpose | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| related_id | related_ref | Scalar type per dictionary; length and required check | safe content except grading/explanation before submit |
| required_text | brief_json.required_text | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |
| reusability | brief_json.reusability | Preserve typed nested content and stable string IDs; schema validation; resolve references for validation only | internal container; project learner fields explicitly |

## Nested records dan sumber otoritatif
- `worlds.duration_minutes.{min,max,excludes}`, objectives/outcomes/activity_types arrays, level, illustration/mascot/interest rationale → `metadata_json` dengan min/max positif, teks nonkosong. `category_suggestion` → upsert kategori by slug dari nama (Teknologi/Bahasa/Sains); world FK mandatory.
- `lessons.duration_minutes.min/max` → dua kolom integer, 5–10; `admin_metadata.{language,level,age_range,publication_note}` → metadata; `attachment:null` → empat kolom attachment NULL; bila file nyata admin isi metadata tervalidasi. `prerequisite_lesson_ids` → metadata informasional, tidak mengunci akses. `source_reference`, `backend_requirements` → internal metadata. `world_id`, `formal_question_ids` diperiksa terhadap parent dan bank, bukan kolom tambahan.
- `stages[]`: simpan `id,order,title` dan payload: 1 hook/story/objective; 2 paragraphs; 3 example_title/explanation/asset_id/expected_understanding; 4 activity (id,name,type,learning_objective,instructions,flashcard_ids atau challenge_id, expected_answer/success_feedback/retry_feedback/completion_condition/interaction_behavior/accessibility_alternative); 5 instructions/question_ids; 6 prompt/choices(value,label); 7 message/summary/next_activity_suggestion/next_lesson_id/complete_button/continue_button/explore_button/persistence. Stage 4 challenge ID referensi master, bukan row baru; kartu referensi master, stage 5 referensi practice, stage 7 next harus same world jika tidak null. ID activity dan stage stabil; jangan kirim expected answer matching atau catatan backend ke browser. Struktur 7 stage tetap, admin form tiap stage; referensi diubah dengan picker. Stage order 4 = indeks array 3.
- `questions.options[]`: `id→content_id`, `text→text`, `display_order→display_order`, parent question PK; `correct_option_id` menghasilkan satu `is_correct=true`, `incorrect_feedback[option_id]→incorrect_feedback`; tepat 4 opsi unik, kunci harus anggota, feedback salah lengkap untuk practice. Formal explanation/key internal, practice explanation baru sesudah respons. Question world harus sesuai lesson jika ada.
- `quizzes.question_refs[]`: `question_id→question_id` FK, `display_order→position`, `weight→weight` decimal; quiz PK parent. Seed lima soal bobot 20, validasi tidak duplikat dan equal weight; `max_score`, `scoring`, objectives → metadata internal/teks aman. Runtime nilai = round(100*correct/n,2), bukan bobot client.
- `challenges.left_items/right_items[]`: `id,text,asset_id` dalam payload; `correct_pairs[]`: `left_id,right_id` internal; validasi bijection 2–6, ID unik dan label tidak ambigu, item image ref optional. `illustration_requirements`, feedback, completion, interaction, accessibility → payload; ilustrasi utama FK. Client hanya menerima items dan instructions, server matching check. P1 type validation berbeda, belum diaktifkan.
- `assignments.content_json`: `learning_objective`, `step_by_step[]`, `expected_deliverable`, `submission_format.{text,file}`, `example_answer`, `rubric[]` (`criterion,max_points,full_credit,partial_credit,zero_credit`), `feedback_examples[]`, `safety_privacy`. Total rubric 100; internal rubric/example admin, tampilkan kriteria dan instruksi yang relevan. File limit runtime policy 5 MiB PDF/JPEG/PNG, bukan parsing string naratif.
- `discovery_starter`: semua field selain world_id disimpan pada `starter_json` per world, termasuk `id,lesson_id,activity_id,asset_id,display_title,short_description,estimated_duration_minutes,preview_interaction,reflection_prompt,recommendation_behavior,publication_status,display_order`; satu starter/world, referensi lesson/aktivitas valid dan published. Preview tidak membuat event. Admin edit melalui world form. ID stable unique lintas world dicek service.
- `assets`: `related_ref` adalah metadata brief yang dapat mengacu LEARNHUB, world/module/lesson; file yang disebut tidak otomatis ada. `brief_json` mempertahankan purpose, description, composition, required_text, format, priority, reusability. readiness=planned, storage_key/mime/byte_size=NULL. Actual asset upload dikelola admin; seeded SVG hanya brief, SVG upload user tidak diizinkan.

## Urutan seeding [U]
1. Roles → admin bootstrap aman (tanpa password di repo) → categories → assets planned.
2. Worlds draft → modules draft → materials draft (stage JSON sementara dalam transaksi, validasi final setelah dependensi).
3. Flashcards → challenges → questions/options → quizzes/pivot → assignments.
4. Resolve refs stage/starter/asset/next; validasi seluruh graph dan urutan; publish parent lalu child sesuai gate (atomic world batch bila perlu).
5. Data sintetis runtime opsional melalui fixture terpisah. Tidak seed progress/feedback untuk anak nyata. Jangan reset user data saat rerun.

Upsert by content_id dalam transaksi per world; pivot replace terkontrol dan tidak menyentuh snapshot. Rerun identik no-op; perubahan seed hanya untuk fixture bersih atau explicit import review, jangan menimpa edit admin diam-diam. Konflik urutan dan referensi → rollback; catat field/id, tanpa answer key pada log. `content/` di luar public.
