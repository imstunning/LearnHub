# LearnHub — Consistency Audit

**v1.0 | Draft desain untuk review | 15 Desember 2026**  
Acuan: PRD v1.1, LEARNING_CONTENT.md v1.0, ZIP konten asli, dan brief Step 03. Tidak ada implementasi atau perubahan sumber. [U] = usulan teknis, [A] = asumsi.

## Source reconciliation
All files actually opened from local mounted sources, ZIP parsed directly. No source edited. The audit is structural and design-level; no MySQL runtime, framework, application or browser tests.
| Area | Observation | Resolution/proposal |
| --- | --- | --- |
| Source alignment | 3 worlds, 6 modules, 12 lessons, 84 stages, 29 flashcards, 39 questions, 3 quizzes, 7 challenges, 3 assignments, 3 starter, 42 briefs match Step 02 counts. | No curriculum change. |
| Publication status | JSON published is target, but assets are planned and attachments null. | Seed draft then validate/publish; visual launch gate after design assets. No claim images exist. |
| Stage references | Matching activity IDs recur as reference and master challenge; flashcard activity ID is nested. | Do not insert extra challenge; use canonical challenges.json and stage refs. |
| Quiz answers | PRD permits shared bank, package uses separate practice and formal. | Retain separate seed; usage both supported deliberately, snapshot + shuffled options proposal. |
| Source status | PRD v1.1 source says draft; lecturer poster unverified. | Design remains proposed; no assumption of approval or official poster verification. |
| Account design | PRD has no specific library; username-only with admin lifecycle. | Proposed CI session/PHP hash integration; review Shield alternative before implementation. |
| Assets | 42 records are visual briefs, not files. | Add assets metadata table and planned/ready state; no asset generation now. |
| Starter | Starter refers to full first lesson and activity; brief requests short exploration. | Use existing full lesson as content package specifies, no new engine; optional preview and skip. |
| Formal option position | Step 03 asks shuffle; package defines display_order. | Preserve canonical order in bank, shuffle snapshot once; no source rewrite. |


## FR traceability
| FR | Priority | Requirement PRD | Route / design support | Planned test |
| --- | --- | --- | --- | --- |
| FR-01 | P0 | Account setup: admin membuat akun Explorer dengan pendampingan | account-info, users.create, users.store | TC-01, TC-02 |
| FR-02 | P0 | Login dan logout; hash password, session management | login.form, login.submit, logout | TC-02, TC-05 |
| FR-03 | P0 | Authorization, protected routes dan kontrol kepemilikan | Cross-cutting / derived UI (see System Design and Permission Matrix) | TC-03, TC-38 |
| FR-04 | P0 | Onboarding: perkenalan, nickname, minat awal opsional, pengantar world | onboarding, onboarding.save | TC-06 |
| FR-05 | P0 | Katalog dan detail world serta modul | worlds, world.detail, module.detail | TC-07 |
| FR-06 | P0 | Enrollment dan penyimpanan kelas yang diikuti | world.enroll | TC-08 |
| FR-07 | P0 | Learning Page tujuh tahap, ilustrasi, lampiran | lesson, material.file, asset.explorer | TC-09, TC-45 |
| FR-08 | P0 | Continue Learning, simpan materi terakhir dibuka | dashboard, lesson.open | TC-10 |
| FR-09 | P0 | Adventure Complete, perhitungan progres dan histori | lesson.complete, progress | TC-11, TC-44, TC-45 |
| FR-10 | P0 | Quick Check/practice pilihan ganda dari bank soal | practice | TC-12, TC-45, TC-51 |
| FR-11 | P0 | Start/resume/submit kuis, snapshot dan grading server | quiz.detail, quiz.start, quiz.resume, quiz.autosave, quiz.submit | TC-13, TC-37, TC-42, TC-43, TC-51 |
| FR-12 | P0 | Riwayat, resume, review jawaban dan retake kuis | quiz.start, quiz.resume, quiz.results, progress | TC-14, TC-15, TC-42, TC-43 |
| FR-13 | P0 | Daftar tugas dan instruksi | world.detail, assignment.detail | See additional tests |
| FR-14 | P0 | Pengumpulan tugas teks atau file dan revisi versi | assignment.submit, submission.file | TC-16, TC-17, TC-37, TC-47 |
| FR-15 | P0 | Lihat nilai, feedback dan histori penilaian tugas | assignment.detail, submission.history, submission.file, progress | TC-18, TC-47 |
| FR-16 | P0 | Dashboard Explorer dan My Progress | dashboard, progress | See additional tests |
| FR-17 | P0 | Feedback minat pada How Was It, skip, edit dan hapus | discovery, interest.save, interest.delete | TC-19, TC-45, TC-46 |
| FR-18 | P0 | Kelola preferensi langsung, hapus sinyal dan Personal Discovery Map | onboarding.save, discovery, interest.save, interest.delete | TC-20, TC-46 |
| FR-19 | P0 | Rekomendasi aktivitas berikutnya | dashboard, discovery, try-new, recommendations | TC-21, TC-22, TC-46 |
| FR-20 | P0 | Profil pribadi terbatas | profile, profile.update | TC-05 |
| FR-21 | P0 | Dashboard admin | admin.dashboard | TC-23 |
| FR-22 | P0 | CRUD pengguna, reset, nonaktifkan, aktifkan kembali dan hapus data | users.index, users.create, users.store, users.show, users.update, users.reset, users.deactivate, users.reactivate, users.delete | TC-04, TC-38, TC-39, TC-41 |
| FR-23 | P0 | CRUD kategori pembelajaran | categories.index, categories.create, categories.store, categories.edit, categories.update, categories.delete | TC-25, TC-26 |
| FR-24 | P0 | CRUD learning world/kelas, publish/archive | worlds.index, worlds.create, worlds.store, worlds.edit, worlds.update, worlds.delete, worlds.publish, worlds.archive | TC-25, TC-26 |
| FR-25 | P0 | CRUD modul dan urutannya | modules.index, modules.create, modules.store, modules.edit, modules.update, modules.delete, modules.publish, modules.archive | TC-25, TC-26 |
| FR-26 | P0 | CRUD materi tujuh tahap, ilustrasi dan upload lampiran | material.file, lessons.index, lessons.create, lessons.store, lessons.edit, lessons.update, lessons.delete, lessons.publish, lessons.archive, assets.index, assets.create, assets.store, assets.edit, assets.update, assets.delete, assets.publish, assets.archive, admin.asset.file, admin.lesson.file | TC-17, TC-25, TC-26, TC-27 |
| FR-27 | P0 | CRUD bank soal dan opsi jawaban | questions.index, questions.create, questions.store, questions.edit, questions.update, questions.delete, questions.publish, questions.archive | TC-28, TC-29, TC-51 |
| FR-28 | P0 | CRUD kuis dan pemilihan soal | quizzes.index, quizzes.create, quizzes.store, quizzes.edit, quizzes.update, quizzes.delete, quizzes.publish, quizzes.archive | TC-28 |
| FR-29 | P0 | CRUD tugas dan instruksi | assignments.index, assignments.create, assignments.store, assignments.edit, assignments.update, assignments.delete, assignments.publish, assignments.archive | TC-26, TC-27, TC-29 |
| FR-30 | P0 | Kelola submission, grading dan reopen dengan histori versi | admin.submissions, admin.submission, admin.submission.file, admin.submission.grade, admin.submission.correct, admin.submission.reopen | TC-18, TC-37, TC-47 |
| FR-31 | P0 | Laporan pembelajaran | reports | TC-30 |
| FR-32 | P0 | Search, filter, pagination dan validasi daftar admin | users.index, categories.index, worlds.index, modules.index, lessons.index, assets.index, flashcards.index, questions.index, quizzes.index, challenges.index, assignments.index, admin.submissions, reports | TC-24 |
| FR-33 | P0 | Flashcard interaktif dan CRUD kartu | flashcards, flashcards.index, flashcards.create, flashcards.store, flashcards.edit, flashcards.update, flashcards.delete, flashcards.publish, flashcards.archive | TC-31 |
| FR-34 | P0 | Matching reusable | matching.start, matching.pair | TC-32 |
| FR-35 | P1 | Ordering challenge reusable | challenge.order | TC-48 |
| FR-36 | P1 | Coding mini-game instruksi karakter | challenge.grid | TC-33 |
| FR-37 | P0 | CRUD challenge dan publikasi | challenges.index, challenges.create, challenges.store, challenges.edit, challenges.update, challenges.delete, challenges.publish, challenges.archive | TC-35 |
| FR-38 | P1 | Achievement sederhana | Cross-cutting / derived UI (see System Design and Permission Matrix) | TC-34 |
| FR-39 | P0 | Custom visual identity, maskot orisinal, ilustrasi per world dan micro-animation dasar | home, about, dashboard, asset.explorer, assets.index, assets.create, assets.store, assets.edit, assets.update, assets.delete, assets.publish, assets.archive, admin.asset.file | TC-50 |
| FR-40 | P1 | Ekspor laporan CSV | reports.export | TC-36 |
| FR-41 | P0 | Ganti password pertama/mandiri dan cabut session | password.form, password.change, users.reset, users.deactivate, users.reactivate, users.delete | TC-40, TC-41 |
| FR-42 | P0 | Discovery Starter opsional | dashboard, starter, starter.skip, try-new, worlds.index, worlds.create, worlds.store, worlds.edit, worlds.update, worlds.delete, worlds.publish, worlds.archive | TC-49 |
| FR-43 | P1 | Advanced visual effects (confetti, floating, scroll reveal) | Cross-cutting / derived UI (see System Design and Permission Matrix) | TC-34 |


## Programmatic checks
| Group / check | Result |
| --- | --- |
| Unique top-level identifiers | PASS |
| LES-C01 chain | PASS |
| LES-C01 stages | PASS |
| LES-C01 practice | PASS |
| LES-C01 activity | PASS |
| LES-C02 chain | PASS |
| LES-C02 stages | PASS |
| LES-C02 practice | PASS |
| LES-C02 activity | PASS |
| LES-C03 chain | PASS |
| LES-C03 stages | PASS |
| LES-C03 practice | PASS |
| LES-C03 activity | PASS |
| LES-C04 chain | PASS |
| LES-C04 stages | PASS |
| LES-C04 practice | PASS |
| LES-C04 activity | PASS |
| LES-E01 chain | PASS |
| LES-E01 stages | PASS |
| LES-E01 practice | PASS |
| LES-E01 activity | PASS |
| LES-E02 chain | PASS |
| LES-E02 stages | PASS |
| LES-E02 practice | PASS |
| LES-E02 activity | PASS |
| LES-E03 chain | PASS |
| LES-E03 stages | PASS |
| LES-E03 practice | PASS |
| LES-E03 activity | PASS |
| LES-E04 chain | PASS |
| LES-E04 stages | PASS |
| LES-E04 practice | PASS |
| LES-E04 activity | PASS |
| LES-S01 chain | PASS |
| LES-S01 stages | PASS |
| LES-S01 practice | PASS |
| LES-S01 activity | PASS |
| LES-S02 chain | PASS |
| LES-S02 stages | PASS |
| LES-S02 practice | PASS |
| LES-S02 activity | PASS |
| LES-S03 chain | PASS |
| LES-S03 stages | PASS |
| LES-S03 practice | PASS |
| LES-S03 activity | PASS |
| LES-S04 chain | PASS |
| LES-S04 stages | PASS |
| LES-S04 practice | PASS |
| LES-S04 activity | PASS |
| Q-C01-01 options | PASS |
| Q-C01-02 options | PASS |
| QF-C01-01 options | PASS |
| QF-C01-02 options | PASS |
| Q-C02-01 options | PASS |
| Q-C02-02 options | PASS |
| QF-C02-01 options | PASS |
| Q-C03-01 options | PASS |
| Q-C03-02 options | PASS |
| QF-C03-01 options | PASS |
| Q-C04-01 options | PASS |
| Q-C04-02 options | PASS |
| QF-C04-01 options | PASS |
| Q-E01-01 options | PASS |
| Q-E01-02 options | PASS |
| QF-E01-01 options | PASS |
| QF-E01-02 options | PASS |
| Q-E02-01 options | PASS |
| Q-E02-02 options | PASS |
| QF-E02-01 options | PASS |
| Q-E03-01 options | PASS |
| Q-E03-02 options | PASS |
| QF-E03-01 options | PASS |
| Q-E04-01 options | PASS |
| Q-E04-02 options | PASS |
| QF-E04-01 options | PASS |
| Q-S01-01 options | PASS |
| Q-S01-02 options | PASS |
| QF-S01-01 options | PASS |
| Q-S02-01 options | PASS |
| Q-S02-02 options | PASS |
| QF-S02-01 options | PASS |
| Q-S03-01 options | PASS |
| Q-S03-02 options | PASS |
| QF-S03-01 options | PASS |
| QF-S03-02 options | PASS |
| Q-S04-01 options | PASS |
| Q-S04-02 options | PASS |
| QF-S04-01 options | PASS |
| CH-C02-01 matching | PASS |
| CH-C03-01 matching | PASS |
| CH-C04-01 matching | PASS |
| CH-E02-01 matching | PASS |
| CH-E04-01 matching | PASS |
| CH-S01-01 matching | PASS |
| CH-S04-01 matching | PASS |
| QUIZ-CODING mapping | PASS |
| QUIZ-ENGLISH mapping | PASS |
| QUIZ-SCIENCE mapping | PASS |
| ASG-CODING rubric | PASS |
| ASG-ENGLISH rubric | PASS |
| ASG-SCIENCE rubric | PASS |
| START-C starter | PASS |
| START-E starter | PASS |
| START-S starter | PASS |
| worlds.accent_color mapped | PASS |
| worlds.activity_types mapped | PASS |
| worlds.asset_id mapped | PASS |
| worlds.assignment_id mapped | PASS |
| worlds.category_suggestion mapped | PASS |
| worlds.discovery_starter_id mapped | PASS |
| worlds.display_order mapped | PASS |
| worlds.display_title mapped | PASS |
| worlds.duration_minutes mapped | PASS |
| worlds.full_description mapped | PASS |
| worlds.id mapped | PASS |
| worlds.illustration_concept mapped | PASS |
| worlds.interest_rationale mapped | PASS |
| worlds.lesson_ids mapped | PASS |
| worlds.mascot_concept mapped | PASS |
| worlds.module_ids mapped | PASS |
| worlds.name mapped | PASS |
| worlds.objectives mapped | PASS |
| worlds.outcomes mapped | PASS |
| worlds.publication_status mapped | PASS |
| worlds.short_description mapped | PASS |
| worlds.tagline mapped | PASS |
| worlds.target_level mapped | PASS |
| modules.asset_id mapped | PASS |
| modules.description mapped | PASS |
| modules.display_order mapped | PASS |
| modules.id mapped | PASS |
| modules.lesson_ids mapped | PASS |
| modules.publication_status mapped | PASS |
| modules.title mapped | PASS |
| modules.world_id mapped | PASS |
| lessons.activity_id mapped | PASS |
| lessons.admin_metadata mapped | PASS |
| lessons.asset_id mapped | PASS |
| lessons.backend_requirements mapped | PASS |
| lessons.core_concept mapped | PASS |
| lessons.display_order mapped | PASS |
| lessons.duration_minutes mapped | PASS |
| lessons.formal_question_ids mapped | PASS |
| lessons.id mapped | PASS |
| lessons.module_id mapped | PASS |
| lessons.objective mapped | PASS |
| lessons.prerequisite_lesson_ids mapped | PASS |
| lessons.publication_status mapped | PASS |
| lessons.quick_check_ids mapped | PASS |
| lessons.source_reference mapped | PASS |
| lessons.stages mapped | PASS |
| lessons.title mapped | PASS |
| lessons.world_id mapped | PASS |
| flashcards.asset_id mapped | PASS |
| flashcards.back mapped | PASS |
| flashcards.display_order mapped | PASS |
| flashcards.front mapped | PASS |
| flashcards.id mapped | PASS |
| flashcards.illustration_description mapped | PASS |
| flashcards.learning_objective mapped | PASS |
| flashcards.lesson_id mapped | PASS |
| flashcards.publication_status mapped | PASS |
| flashcards.world_id mapped | PASS |
| questions.correct_option_id mapped | PASS |
| questions.difficulty mapped | PASS |
| questions.display_order mapped | PASS |
| questions.explanation mapped | PASS |
| questions.id mapped | PASS |
| questions.incorrect_feedback mapped | PASS |
| questions.learning_objective mapped | PASS |
| questions.lesson_id mapped | PASS |
| questions.options mapped | PASS |
| questions.publication_status mapped | PASS |
| questions.text mapped | PASS |
| questions.usage mapped | PASS |
| questions.world_id mapped | PASS |
| quizzes.description mapped | PASS |
| quizzes.display_order mapped | PASS |
| quizzes.id mapped | PASS |
| quizzes.instructions mapped | PASS |
| quizzes.learning_objectives mapped | PASS |
| quizzes.max_score mapped | PASS |
| quizzes.publication_status mapped | PASS |
| quizzes.question_refs mapped | PASS |
| quizzes.scoring mapped | PASS |
| quizzes.title mapped | PASS |
| quizzes.world_id mapped | PASS |
| challenges.accessibility_alternative mapped | PASS |
| challenges.completion_condition mapped | PASS |
| challenges.correct_pairs mapped | PASS |
| challenges.display_order mapped | PASS |
| challenges.id mapped | PASS |
| challenges.illustration_asset_id mapped | PASS |
| challenges.illustration_requirements mapped | PASS |
| challenges.instructions mapped | PASS |
| challenges.interaction_behavior mapped | PASS |
| challenges.learning_objective mapped | PASS |
| challenges.left_items mapped | PASS |
| challenges.lesson_id mapped | PASS |
| challenges.name mapped | PASS |
| challenges.publication_status mapped | PASS |
| challenges.retry_feedback mapped | PASS |
| challenges.right_items mapped | PASS |
| challenges.success_feedback mapped | PASS |
| challenges.type mapped | PASS |
| challenges.world_id mapped | PASS |
| assignments.description mapped | PASS |
| assignments.display_order mapped | PASS |
| assignments.example_answer mapped | PASS |
| assignments.expected_deliverable mapped | PASS |
| assignments.feedback_examples mapped | PASS |
| assignments.id mapped | PASS |
| assignments.learning_objective mapped | PASS |
| assignments.publication_status mapped | PASS |
| assignments.rubric mapped | PASS |
| assignments.safety_privacy mapped | PASS |
| assignments.step_by_step mapped | PASS |
| assignments.submission_format mapped | PASS |
| assignments.title mapped | PASS |
| assignments.world_id mapped | PASS |
| discovery_starter.activity_id mapped | PASS |
| discovery_starter.asset_id mapped | PASS |
| discovery_starter.display_order mapped | PASS |
| discovery_starter.display_title mapped | PASS |
| discovery_starter.estimated_duration_minutes mapped | PASS |
| discovery_starter.id mapped | PASS |
| discovery_starter.lesson_id mapped | PASS |
| discovery_starter.preview_interaction mapped | PASS |
| discovery_starter.publication_status mapped | PASS |
| discovery_starter.recommendation_behavior mapped | PASS |
| discovery_starter.reflection_prompt mapped | PASS |
| discovery_starter.short_description mapped | PASS |
| discovery_starter.world_id mapped | PASS |
| assets.alt_text mapped | PASS |
| assets.composition mapped | PASS |
| assets.description mapped | PASS |
| assets.display_order mapped | PASS |
| assets.filename mapped | PASS |
| assets.format mapped | PASS |
| assets.id mapped | PASS |
| assets.name mapped | PASS |
| assets.priority mapped | PASS |
| assets.publication_status mapped | PASS |
| assets.purpose mapped | PASS |
| assets.related_id mapped | PASS |
| assets.required_text mapped | PASS |
| assets.reusability mapped | PASS |
| FR route or transversal coverage | PASS |
| CH-C02-01 illustration_asset_id | PASS |
| CH-C03-01 illustration_asset_id | PASS |
| CH-C04-01 illustration_asset_id | PASS |
| CH-E02-01 illustration_asset_id | PASS |
| CH-E04-01 illustration_asset_id | PASS |
| CH-S01-01 illustration_asset_id | PASS |
| CH-S04-01 illustration_asset_id | PASS |
| START-C asset_id | PASS |
| START-E asset_id | PASS |
| START-S asset_id | PASS |
| FC-C01-01 asset_id | PASS |
| FC-C01-02 asset_id | PASS |
| FC-C01-03 asset_id | PASS |
| FC-C01-04 asset_id | PASS |
| FC-C01-05 asset_id | PASS |
| FC-E01-01 asset_id | PASS |
| FC-E01-02 asset_id | PASS |
| FC-E01-03 asset_id | PASS |
| FC-E01-04 asset_id | PASS |
| FC-E01-05 asset_id | PASS |
| FC-E01-06 asset_id | PASS |
| FC-E03-01 asset_id | PASS |
| FC-E03-02 asset_id | PASS |
| FC-E03-03 asset_id | PASS |
| FC-E03-04 asset_id | PASS |
| FC-E03-05 asset_id | PASS |
| FC-S02-01 asset_id | PASS |
| FC-S02-02 asset_id | PASS |
| FC-S02-03 asset_id | PASS |
| FC-S02-04 asset_id | PASS |
| FC-S02-05 asset_id | PASS |
| FC-S03-01 asset_id | PASS |
| FC-S03-02 asset_id | PASS |
| FC-S03-03 asset_id | PASS |
| FC-S03-04 asset_id | PASS |
| FC-S03-05 asset_id | PASS |
| FC-S03-06 asset_id | PASS |
| FC-S03-07 asset_id | PASS |
| FC-S03-08 asset_id | PASS |
| LES-C01 asset_id | PASS |
| LES-C02 asset_id | PASS |
| LES-C03 asset_id | PASS |
| LES-C04 asset_id | PASS |
| LES-E01 asset_id | PASS |
| LES-E02 asset_id | PASS |
| LES-E03 asset_id | PASS |
| LES-E04 asset_id | PASS |
| LES-S01 asset_id | PASS |
| LES-S02 asset_id | PASS |
| LES-S03 asset_id | PASS |
| LES-S04 asset_id | PASS |
| MOD-C01 asset_id | PASS |
| MOD-C02 asset_id | PASS |
| MOD-E01 asset_id | PASS |
| MOD-E02 asset_id | PASS |
| MOD-S01 asset_id | PASS |
| MOD-S02 asset_id | PASS |
| WORLD-CODING asset_id | PASS |
| WORLD-ENGLISH asset_id | PASS |
| WORLD-SCIENCE asset_id | PASS |
| MOD-C01 world and lessons | PASS |
| MOD-C02 world and lessons | PASS |
| MOD-E01 world and lessons | PASS |
| MOD-E02 world and lessons | PASS |
| MOD-S01 world and lessons | PASS |
| MOD-S02 world and lessons | PASS |
| WORLD-CODING master refs | PASS |
| WORLD-ENGLISH master refs | PASS |
| WORLD-SCIENCE master refs | PASS |
| Q-C01-01 lesson scope | PASS |
| Q-C01-02 lesson scope | PASS |
| QF-C01-01 lesson scope | PASS |
| QF-C01-02 lesson scope | PASS |
| Q-C02-01 lesson scope | PASS |
| Q-C02-02 lesson scope | PASS |
| QF-C02-01 lesson scope | PASS |
| Q-C03-01 lesson scope | PASS |
| Q-C03-02 lesson scope | PASS |
| QF-C03-01 lesson scope | PASS |
| Q-C04-01 lesson scope | PASS |
| Q-C04-02 lesson scope | PASS |
| QF-C04-01 lesson scope | PASS |
| Q-E01-01 lesson scope | PASS |
| Q-E01-02 lesson scope | PASS |
| QF-E01-01 lesson scope | PASS |
| QF-E01-02 lesson scope | PASS |
| Q-E02-01 lesson scope | PASS |
| Q-E02-02 lesson scope | PASS |
| QF-E02-01 lesson scope | PASS |
| Q-E03-01 lesson scope | PASS |
| Q-E03-02 lesson scope | PASS |
| QF-E03-01 lesson scope | PASS |
| Q-E04-01 lesson scope | PASS |
| Q-E04-02 lesson scope | PASS |
| QF-E04-01 lesson scope | PASS |
| Q-S01-01 lesson scope | PASS |
| Q-S01-02 lesson scope | PASS |
| QF-S01-01 lesson scope | PASS |
| Q-S02-01 lesson scope | PASS |
| Q-S02-02 lesson scope | PASS |
| QF-S02-01 lesson scope | PASS |
| Q-S03-01 lesson scope | PASS |
| Q-S03-02 lesson scope | PASS |
| QF-S03-01 lesson scope | PASS |
| QF-S03-02 lesson scope | PASS |
| Q-S04-01 lesson scope | PASS |
| Q-S04-02 lesson scope | PASS |
| QF-S04-01 lesson scope | PASS |
| FC-C01-01 lesson scope | PASS |
| FC-C01-02 lesson scope | PASS |
| FC-C01-03 lesson scope | PASS |
| FC-C01-04 lesson scope | PASS |
| FC-C01-05 lesson scope | PASS |
| FC-E01-01 lesson scope | PASS |
| FC-E01-02 lesson scope | PASS |
| FC-E01-03 lesson scope | PASS |
| FC-E01-04 lesson scope | PASS |
| FC-E01-05 lesson scope | PASS |
| FC-E01-06 lesson scope | PASS |
| FC-E03-01 lesson scope | PASS |
| FC-E03-02 lesson scope | PASS |
| FC-E03-03 lesson scope | PASS |
| FC-E03-04 lesson scope | PASS |
| FC-E03-05 lesson scope | PASS |
| FC-S02-01 lesson scope | PASS |
| FC-S02-02 lesson scope | PASS |
| FC-S02-03 lesson scope | PASS |
| FC-S02-04 lesson scope | PASS |
| FC-S02-05 lesson scope | PASS |
| FC-S03-01 lesson scope | PASS |
| FC-S03-02 lesson scope | PASS |
| FC-S03-03 lesson scope | PASS |
| FC-S03-04 lesson scope | PASS |
| FC-S03-05 lesson scope | PASS |
| FC-S03-06 lesson scope | PASS |
| FC-S03-07 lesson scope | PASS |
| FC-S03-08 lesson scope | PASS |
| CH-C02-01 lesson scope | PASS |
| CH-C03-01 lesson scope | PASS |
| CH-C04-01 lesson scope | PASS |
| CH-E02-01 lesson scope | PASS |
| CH-E04-01 lesson scope | PASS |
| CH-S01-01 lesson scope | PASS |
| CH-S04-01 lesson scope | PASS |
| LES-C01-ST03 asset | PASS |
| LES-C01-ST07 next | PASS |
| LES-C02-ST03 asset | PASS |
| LES-C02-ST07 next | PASS |
| LES-C03-ST03 asset | PASS |
| LES-C03-ST07 next | PASS |
| LES-C04-ST03 asset | PASS |
| LES-E01-ST03 asset | PASS |
| LES-E01-ST07 next | PASS |
| LES-E02-ST03 asset | PASS |
| LES-E02-ST07 next | PASS |
| LES-E03-ST03 asset | PASS |
| LES-E03-ST07 next | PASS |
| LES-E04-ST03 asset | PASS |
| LES-S01-ST03 asset | PASS |
| LES-S01-ST07 next | PASS |
| LES-S02-ST03 asset | PASS |
| LES-S02-ST07 next | PASS |
| LES-S03-ST03 asset | PASS |
| LES-S03-ST07 next | PASS |
| LES-S04-ST03 asset | PASS |
| ASG-CODING world | PASS |
| ASG-ENGLISH world | PASS |
| ASG-SCIENCE world | PASS |
| users.role_id FK valid | PASS |
| users.last_material_id FK valid | PASS |
| learning_worlds.category_id FK valid | PASS |
| learning_worlds.asset_id FK valid | PASS |
| modules.world_id FK valid | PASS |
| modules.asset_id FK valid | PASS |
| materials.module_id FK valid | PASS |
| materials.asset_id FK valid | PASS |
| enrollments.user_id FK valid | PASS |
| enrollments.world_id FK valid | PASS |
| enrollments.last_material_id FK valid | PASS |
| questions.material_id FK valid | PASS |
| questions.world_id FK valid | PASS |
| question_options.question_id FK valid | PASS |
| quizzes.world_id FK valid | PASS |
| quiz_questions.quiz_id FK valid | PASS |
| quiz_questions.question_id FK valid | PASS |
| quiz_attempts.user_id FK valid | PASS |
| quiz_attempts.quiz_id FK valid | PASS |
| quiz_answers.attempt_id FK valid | PASS |
| assignments.world_id FK valid | PASS |
| submissions.user_id FK valid | PASS |
| submissions.assignment_id FK valid | PASS |
| submissions.active_revision_id FK valid | PASS |
| submissions.active_grade_id FK valid | PASS |
| submission_revisions.submission_id FK valid | PASS |
| submission_revisions.actor_id FK valid | PASS |
| submission_revisions.answer_revision_id FK valid | PASS |
| learning_progress.user_id FK valid | PASS |
| learning_progress.material_id FK valid | PASS |
| interest_events.user_id FK valid | PASS |
| interest_events.world_id FK valid | PASS |
| interest_events.material_id FK valid | PASS |
| flashcards.material_id FK valid | PASS |
| flashcards.asset_id FK valid | PASS |
| challenges.material_id FK valid | PASS |
| challenges.asset_id FK valid | PASS |
| challenge_attempts.user_id FK valid | PASS |
| challenge_attempts.challenge_id FK valid | PASS |
| users indexes valid | PASS |
| assets indexes valid | PASS |
| learning_worlds indexes valid | PASS |
| learning_worlds indexes valid | PASS |
| modules indexes valid | PASS |
| modules indexes valid | PASS |
| materials indexes valid | PASS |
| materials indexes valid | PASS |
| enrollments indexes valid | PASS |
| enrollments indexes valid | PASS |
| questions indexes valid | PASS |
| question_options indexes valid | PASS |
| question_options indexes valid | PASS |
| quizzes indexes valid | PASS |
| quizzes indexes valid | PASS |
| quiz_questions indexes valid | PASS |
| quiz_questions indexes valid | PASS |
| quiz_attempts indexes valid | PASS |
| quiz_attempts indexes valid | PASS |
| quiz_answers indexes valid | PASS |
| assignments indexes valid | PASS |
| assignments indexes valid | PASS |
| submissions indexes valid | PASS |
| submissions indexes valid | PASS |
| submission_revisions indexes valid | PASS |
| submission_revisions indexes valid | PASS |
| learning_progress indexes valid | PASS |
| learning_progress indexes valid | PASS |
| interest_events indexes valid | PASS |
| interest_events indexes valid | PASS |
| flashcards indexes valid | PASS |
| flashcards indexes valid | PASS |
| challenges indexes valid | PASS |
| challenges indexes valid | PASS |
| challenge_attempts indexes valid | PASS |
| challenge_attempts indexes valid | PASS |
| home verb/filters | PASS |
| home FR | PASS |
| about verb/filters | PASS |
| about FR | PASS |
| account-info verb/filters | PASS |
| account-info FR | PASS |
| login.form verb/filters | PASS |
| login.form FR | PASS |
| login.submit verb/filters | PASS |
| login.submit FR | PASS |
| logout verb/filters | PASS |
| logout FR | PASS |
| password.form verb/filters | PASS |
| password.form FR | PASS |
| password.change verb/filters | PASS |
| password.change FR | PASS |
| onboarding verb/filters | PASS |
| onboarding FR | PASS |
| onboarding.save verb/filters | PASS |
| onboarding.save FR | PASS |
| dashboard verb/filters | PASS |
| dashboard FR | PASS |
| worlds verb/filters | PASS |
| worlds FR | PASS |
| world.detail verb/filters | PASS |
| world.detail FR | PASS |
| world.enroll verb/filters | PASS |
| world.enroll FR | PASS |
| module.detail verb/filters | PASS |
| module.detail FR | PASS |
| lesson verb/filters | PASS |
| lesson FR | PASS |
| lesson.open verb/filters | PASS |
| lesson.open FR | PASS |
| lesson.complete verb/filters | PASS |
| lesson.complete FR | PASS |
| material.file verb/filters | PASS |
| material.file FR | PASS |
| asset.explorer verb/filters | PASS |
| asset.explorer FR | PASS |
| flashcards verb/filters | PASS |
| flashcards FR | PASS |
| matching.start verb/filters | PASS |
| matching.start FR | PASS |
| matching.pair verb/filters | PASS |
| matching.pair FR | PASS |
| practice verb/filters | PASS |
| practice FR | PASS |
| quiz.detail verb/filters | PASS |
| quiz.detail FR | PASS |
| quiz.start verb/filters | PASS |
| quiz.start FR | PASS |
| quiz.resume verb/filters | PASS |
| quiz.resume FR | PASS |
| quiz.autosave verb/filters | PASS |
| quiz.autosave FR | PASS |
| quiz.submit verb/filters | PASS |
| quiz.submit FR | PASS |
| quiz.results verb/filters | PASS |
| quiz.results FR | PASS |
| assignment.detail verb/filters | PASS |
| assignment.detail FR | PASS |
| assignment.submit verb/filters | PASS |
| assignment.submit FR | PASS |
| submission.history verb/filters | PASS |
| submission.history FR | PASS |
| submission.file verb/filters | PASS |
| submission.file FR | PASS |
| progress verb/filters | PASS |
| progress FR | PASS |
| discovery verb/filters | PASS |
| discovery FR | PASS |
| starter verb/filters | PASS |
| starter FR | PASS |
| starter.skip verb/filters | PASS |
| starter.skip FR | PASS |
| try-new verb/filters | PASS |
| try-new FR | PASS |
| interest.save verb/filters | PASS |
| interest.save FR | PASS |
| interest.delete verb/filters | PASS |
| interest.delete FR | PASS |
| recommendations verb/filters | PASS |
| recommendations FR | PASS |
| profile verb/filters | PASS |
| profile FR | PASS |
| profile.update verb/filters | PASS |
| profile.update FR | PASS |
| admin.dashboard verb/filters | PASS |
| admin.dashboard FR | PASS |
| users.index verb/filters | PASS |
| users.index FR | PASS |
| users.create verb/filters | PASS |
| users.create FR | PASS |
| users.store verb/filters | PASS |
| users.store FR | PASS |
| users.show verb/filters | PASS |
| users.show FR | PASS |
| users.update verb/filters | PASS |
| users.update FR | PASS |
| users.reset verb/filters | PASS |
| users.reset FR | PASS |
| users.deactivate verb/filters | PASS |
| users.deactivate FR | PASS |
| users.reactivate verb/filters | PASS |
| users.reactivate FR | PASS |
| users.delete verb/filters | PASS |
| users.delete FR | PASS |
| categories.index verb/filters | PASS |
| categories.index FR | PASS |
| categories.create verb/filters | PASS |
| categories.create FR | PASS |
| categories.store verb/filters | PASS |
| categories.store FR | PASS |
| categories.edit verb/filters | PASS |
| categories.edit FR | PASS |
| categories.update verb/filters | PASS |
| categories.update FR | PASS |
| categories.delete verb/filters | PASS |
| categories.delete FR | PASS |
| worlds.index verb/filters | PASS |
| worlds.index FR | PASS |
| worlds.create verb/filters | PASS |
| worlds.create FR | PASS |
| worlds.store verb/filters | PASS |
| worlds.store FR | PASS |
| worlds.edit verb/filters | PASS |
| worlds.edit FR | PASS |
| worlds.update verb/filters | PASS |
| worlds.update FR | PASS |
| worlds.delete verb/filters | PASS |
| worlds.delete FR | PASS |
| worlds.publish verb/filters | PASS |
| worlds.publish FR | PASS |
| worlds.archive verb/filters | PASS |
| worlds.archive FR | PASS |
| modules.index verb/filters | PASS |
| modules.index FR | PASS |
| modules.create verb/filters | PASS |
| modules.create FR | PASS |
| modules.store verb/filters | PASS |
| modules.store FR | PASS |
| modules.edit verb/filters | PASS |
| modules.edit FR | PASS |
| modules.update verb/filters | PASS |
| modules.update FR | PASS |
| modules.delete verb/filters | PASS |
| modules.delete FR | PASS |
| modules.publish verb/filters | PASS |
| modules.publish FR | PASS |
| modules.archive verb/filters | PASS |
| modules.archive FR | PASS |
| lessons.index verb/filters | PASS |
| lessons.index FR | PASS |
| lessons.create verb/filters | PASS |
| lessons.create FR | PASS |
| lessons.store verb/filters | PASS |
| lessons.store FR | PASS |
| lessons.edit verb/filters | PASS |
| lessons.edit FR | PASS |
| lessons.update verb/filters | PASS |
| lessons.update FR | PASS |
| lessons.delete verb/filters | PASS |
| lessons.delete FR | PASS |
| lessons.publish verb/filters | PASS |
| lessons.publish FR | PASS |
| lessons.archive verb/filters | PASS |
| lessons.archive FR | PASS |
| assets.index verb/filters | PASS |
| assets.index FR | PASS |
| assets.create verb/filters | PASS |
| assets.create FR | PASS |
| assets.store verb/filters | PASS |
| assets.store FR | PASS |
| assets.edit verb/filters | PASS |
| assets.edit FR | PASS |
| assets.update verb/filters | PASS |
| assets.update FR | PASS |
| assets.delete verb/filters | PASS |
| assets.delete FR | PASS |
| assets.publish verb/filters | PASS |
| assets.publish FR | PASS |
| assets.archive verb/filters | PASS |
| assets.archive FR | PASS |
| flashcards.index verb/filters | PASS |
| flashcards.index FR | PASS |
| flashcards.create verb/filters | PASS |
| flashcards.create FR | PASS |
| flashcards.store verb/filters | PASS |
| flashcards.store FR | PASS |
| flashcards.edit verb/filters | PASS |
| flashcards.edit FR | PASS |
| flashcards.update verb/filters | PASS |
| flashcards.update FR | PASS |
| flashcards.delete verb/filters | PASS |
| flashcards.delete FR | PASS |
| flashcards.publish verb/filters | PASS |
| flashcards.publish FR | PASS |
| flashcards.archive verb/filters | PASS |
| flashcards.archive FR | PASS |
| questions.index verb/filters | PASS |
| questions.index FR | PASS |
| questions.create verb/filters | PASS |
| questions.create FR | PASS |
| questions.store verb/filters | PASS |
| questions.store FR | PASS |
| questions.edit verb/filters | PASS |
| questions.edit FR | PASS |
| questions.update verb/filters | PASS |
| questions.update FR | PASS |
| questions.delete verb/filters | PASS |
| questions.delete FR | PASS |
| questions.publish verb/filters | PASS |
| questions.publish FR | PASS |
| questions.archive verb/filters | PASS |
| questions.archive FR | PASS |
| quizzes.index verb/filters | PASS |
| quizzes.index FR | PASS |
| quizzes.create verb/filters | PASS |
| quizzes.create FR | PASS |
| quizzes.store verb/filters | PASS |
| quizzes.store FR | PASS |
| quizzes.edit verb/filters | PASS |
| quizzes.edit FR | PASS |
| quizzes.update verb/filters | PASS |
| quizzes.update FR | PASS |
| quizzes.delete verb/filters | PASS |
| quizzes.delete FR | PASS |
| quizzes.publish verb/filters | PASS |
| quizzes.publish FR | PASS |
| quizzes.archive verb/filters | PASS |
| quizzes.archive FR | PASS |
| challenges.index verb/filters | PASS |
| challenges.index FR | PASS |
| challenges.create verb/filters | PASS |
| challenges.create FR | PASS |
| challenges.store verb/filters | PASS |
| challenges.store FR | PASS |
| challenges.edit verb/filters | PASS |
| challenges.edit FR | PASS |
| challenges.update verb/filters | PASS |
| challenges.update FR | PASS |
| challenges.delete verb/filters | PASS |
| challenges.delete FR | PASS |
| challenges.publish verb/filters | PASS |
| challenges.publish FR | PASS |
| challenges.archive verb/filters | PASS |
| challenges.archive FR | PASS |
| assignments.index verb/filters | PASS |
| assignments.index FR | PASS |
| assignments.create verb/filters | PASS |
| assignments.create FR | PASS |
| assignments.store verb/filters | PASS |
| assignments.store FR | PASS |
| assignments.edit verb/filters | PASS |
| assignments.edit FR | PASS |
| assignments.update verb/filters | PASS |
| assignments.update FR | PASS |
| assignments.delete verb/filters | PASS |
| assignments.delete FR | PASS |
| assignments.publish verb/filters | PASS |
| assignments.publish FR | PASS |
| assignments.archive verb/filters | PASS |
| assignments.archive FR | PASS |
| admin.asset.file verb/filters | PASS |
| admin.asset.file FR | PASS |
| admin.lesson.file verb/filters | PASS |
| admin.lesson.file FR | PASS |
| admin.submissions verb/filters | PASS |
| admin.submissions FR | PASS |
| admin.submission verb/filters | PASS |
| admin.submission FR | PASS |
| admin.submission.file verb/filters | PASS |
| admin.submission.file FR | PASS |
| admin.submission.grade verb/filters | PASS |
| admin.submission.grade FR | PASS |
| admin.submission.correct verb/filters | PASS |
| admin.submission.correct FR | PASS |
| admin.submission.reopen verb/filters | PASS |
| admin.submission.reopen FR | PASS |
| reports verb/filters | PASS |
| reports FR | PASS |
| reports.export verb/filters | PASS |
| reports.export FR | PASS |
| challenge.order verb/filters | PASS |
| challenge.order FR | PASS |
| challenge.grid verb/filters | PASS |
| challenge.grid FR | PASS |
| Unique route names | PASS |
| Unique method/path | PASS |
| All admin routes guarded | PASS |
| All explorer routes guarded | PASS |
| All 51 AC extracted | PASS |
| All 14 NFR extracted | PASS |
| All 43 FR extracted | PASS |
| modules order unique | PASS |
| lessons order unique | PASS |
| flashcards order unique | PASS |
| challenges order unique | PASS |
| quizzes order unique | PASS |
| assignments order unique | PASS |


**Total:** 792 checks, 792 passed. Checks cover source IDs and selected references, stage/option/pair/quiz/rubric shapes, top-level mapping, FK targets, index columns, route uniqueness/guards, FR/AC/NFR extraction. Not a database migration test or semantic proof of all Mermaid/PlantUML diagrams. No Mermaid/PlantUML renderer available; Graphviz ERD SVGs rendered from same FK list.

## Manual design review
- P0 visual design and copy supported by assets, views and stage payload; final assets and wireframes next stage.
- Quiz answer key isolated in internal snapshot; DTO allowlist and runtime tests required.
- Interest score excluded by design; no persistent recommendation cache.
- Cyclic FK migration order and user purge sequence documented; must verify with real MySQL tests.
- Risk: custom auth is proposed, not independently audited or tested; confirm option before coding.
- The route and DTO contracts are conceptual; no executable PHP, SQL, migrations or application files produced.
