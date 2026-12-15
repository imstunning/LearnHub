# Frontend Handoff
**Desain saja — tidak ada production view, controller, database, atau framework yang diinstal.**

Acuan: ROUTE_MAP.md dan PERMISSION_MATRIX.md dari Step 03. Route name adalah kontrak; prototype href `.html` hanya untuk gallery offline, bukan URL aplikasi. Setiap mutasi menggunakan POST/PATCH/DELETE dan CSRF, GET read-only. Role/filter/ownership server wajib. Admin data hanya admin; learner data sendiri; guest login dan informasi. Kode JS prototype tidak menjadi business logic production.

| Prototype | Proposed view | Route name / method / path | Resource |
|---|---|---|---|
| landing | `public/landing.php` | `home` GET `/` | published catalog / static info |
| login | `auth/login.php` | `login.form` GET `/login`; `login.submit` POST `/login` | user/session |
| account-setup | `public/account_setup.php` | `account-info` GET `/account-setup` | published catalog / static info |
| password | `auth/password.php` | `password.form` GET `/password/change`; `password.change` POST `/password/change` | user/session |
| onboarding | `explorer/onboarding.php` | `onboarding` GET `/explorer/onboarding`; `onboarding.save` POST `/explorer/onboarding` | user/session |
| dashboard | `explorer/dashboard.php` | `dashboard` GET `/explorer` | worlds / own progress / interest |
| dashboard-new | `explorer/dashboard_new.php` | `dashboard` GET `/explorer` | worlds / own progress / interest |
| starter | `explorer/starter.php` | `starter` GET `/explorer/starter`; `starter.skip` POST `/explorer/starter/skip`; `world.enroll` POST `/explorer/worlds/{world}/enroll` | worlds / own progress / interest |
| explore | `explorer/explore.php` | `worlds` GET `/explorer/worlds` | worlds / own progress / interest |
| world-coding | `explorer/world_detail.php` | `world.detail` GET `/explorer/worlds/{world}`; `world.enroll` POST `/explorer/worlds/{world}/enroll`; `module.detail` GET `/explorer/modules/{module}` | materials, modules, assets |
| world-english | `explorer/world_detail.php` | `world.detail` GET `/explorer/worlds/{world}`; `world.enroll` POST `/explorer/worlds/{world}/enroll`; `module.detail` GET `/explorer/modules/{module}` | materials, modules, assets |
| world-science | `explorer/world_detail.php` | `world.detail` GET `/explorer/worlds/{world}`; `world.enroll` POST `/explorer/worlds/{world}/enroll`; `module.detail` GET `/explorer/modules/{module}` | materials, modules, assets |
| lesson-1 | `explorer/lesson.php` | `lesson` GET `/explorer/lessons/{material}`; `lesson.open` POST `/explorer/actions/lessons/{material}/opened` | materials, modules, assets |
| lesson-2 | `explorer/lesson.php` | `lesson` GET `/explorer/lessons/{material}`; `lesson.open` POST `/explorer/actions/lessons/{material}/opened` | materials, modules, assets |
| lesson-3 | `explorer/lesson.php` | `lesson` GET `/explorer/lessons/{material}`; `lesson.open` POST `/explorer/actions/lessons/{material}/opened` | materials, modules, assets |
| lesson-4 | `explorer/lesson.php` | `lesson` GET `/explorer/lessons/{material}`; `lesson.open` POST `/explorer/actions/lessons/{material}/opened`; `flashcards` GET `/explorer/lessons/{material}/flashcards`; `matching.start` POST `/explorer/actions/challenges/{challenge}/start`; `matching.pair` POST `/explorer/actions/matching/{attempt}/pair` | materials, modules, assets |
| lesson-5 | `explorer/lesson.php` | `lesson` GET `/explorer/lessons/{material}`; `lesson.open` POST `/explorer/actions/lessons/{material}/opened`; `practice` POST `/explorer/actions/practice/{question}` | materials, modules, assets |
| lesson-6 | `explorer/lesson.php` | `lesson` GET `/explorer/lessons/{material}`; `lesson.open` POST `/explorer/actions/lessons/{material}/opened`; `interest.save` POST `/explorer/actions/interest` | materials, modules, assets |
| lesson-7 | `explorer/lesson.php` | `lesson` GET `/explorer/lessons/{material}`; `lesson.open` POST `/explorer/actions/lessons/{material}/opened`; `lesson.complete` POST `/explorer/actions/lessons/{material}/complete` | materials, modules, assets |
| flashcard | `explorer/lesson.php` | `lesson` GET `/explorer/lessons/{material}`; `lesson.open` POST `/explorer/actions/lessons/{material}/opened`; `flashcards` GET `/explorer/lessons/{material}/flashcards`; `matching.start` POST `/explorer/actions/challenges/{challenge}/start`; `matching.pair` POST `/explorer/actions/matching/{attempt}/pair` | published catalog / static info |
| matching | `explorer/lesson.php` | `lesson` GET `/explorer/lessons/{material}`; `lesson.open` POST `/explorer/actions/lessons/{material}/opened`; `flashcards` GET `/explorer/lessons/{material}/flashcards`; `matching.start` POST `/explorer/actions/challenges/{challenge}/start`; `matching.pair` POST `/explorer/actions/matching/{attempt}/pair` | published catalog / static info |
| lesson-les-c02 | `explorer/lesson.php` | `lesson` GET `/explorer/lessons/{material}`; `lesson.open` POST `/explorer/actions/lessons/{material}/opened` | materials, modules, assets |
| lesson-les-c03 | `explorer/lesson.php` | `lesson` GET `/explorer/lessons/{material}`; `lesson.open` POST `/explorer/actions/lessons/{material}/opened` | materials, modules, assets |
| lesson-les-c04 | `explorer/lesson.php` | `lesson` GET `/explorer/lessons/{material}`; `lesson.open` POST `/explorer/actions/lessons/{material}/opened` | materials, modules, assets |
| lesson-les-e01 | `explorer/lesson.php` | `lesson` GET `/explorer/lessons/{material}`; `lesson.open` POST `/explorer/actions/lessons/{material}/opened` | materials, modules, assets |
| lesson-les-e02 | `explorer/lesson.php` | `lesson` GET `/explorer/lessons/{material}`; `lesson.open` POST `/explorer/actions/lessons/{material}/opened` | materials, modules, assets |
| lesson-les-e03 | `explorer/lesson.php` | `lesson` GET `/explorer/lessons/{material}`; `lesson.open` POST `/explorer/actions/lessons/{material}/opened` | materials, modules, assets |
| lesson-les-e04 | `explorer/lesson.php` | `lesson` GET `/explorer/lessons/{material}`; `lesson.open` POST `/explorer/actions/lessons/{material}/opened` | materials, modules, assets |
| lesson-les-s01 | `explorer/lesson.php` | `lesson` GET `/explorer/lessons/{material}`; `lesson.open` POST `/explorer/actions/lessons/{material}/opened` | materials, modules, assets |
| lesson-les-s02 | `explorer/lesson.php` | `lesson` GET `/explorer/lessons/{material}`; `lesson.open` POST `/explorer/actions/lessons/{material}/opened` | materials, modules, assets |
| lesson-les-s03 | `explorer/lesson.php` | `lesson` GET `/explorer/lessons/{material}`; `lesson.open` POST `/explorer/actions/lessons/{material}/opened` | materials, modules, assets |
| lesson-les-s04 | `explorer/lesson.php` | `lesson` GET `/explorer/lessons/{material}`; `lesson.open` POST `/explorer/actions/lessons/{material}/opened` | materials, modules, assets |
| quiz-coding | `explorer/quiz.php` | `quiz.detail` GET `/explorer/quizzes/{quiz}`; `quiz.start` POST `/explorer/quizzes/{quiz}/start`; `quiz.resume` GET `/explorer/quiz-attempts/{attempt}`; `quiz.autosave` PATCH `/explorer/actions/quiz-attempts/{attempt}/answer`; `quiz.submit` POST `/explorer/actions/quiz-attempts/{attempt}/submit` | quiz attempts / snapshot |
| quiz-english | `explorer/quiz.php` | `quiz.detail` GET `/explorer/quizzes/{quiz}`; `quiz.start` POST `/explorer/quizzes/{quiz}/start`; `quiz.resume` GET `/explorer/quiz-attempts/{attempt}`; `quiz.autosave` PATCH `/explorer/actions/quiz-attempts/{attempt}/answer`; `quiz.submit` POST `/explorer/actions/quiz-attempts/{attempt}/submit` | quiz attempts / snapshot |
| quiz-science | `explorer/quiz.php` | `quiz.detail` GET `/explorer/quizzes/{quiz}`; `quiz.start` POST `/explorer/quizzes/{quiz}/start`; `quiz.resume` GET `/explorer/quiz-attempts/{attempt}`; `quiz.autosave` PATCH `/explorer/actions/quiz-attempts/{attempt}/answer`; `quiz.submit` POST `/explorer/actions/quiz-attempts/{attempt}/submit` | quiz attempts / snapshot |
| quiz-results | `explorer/quiz_results.php` | `quiz.results` GET `/explorer/quiz-attempts/{attempt}/results` | quiz attempts / snapshot |
| assignment-coding | `explorer/assignment.php` | `assignment.detail` GET `/explorer/assignments/{assignment}`; `assignment.submit` POST `/explorer/assignments/{assignment}/submit`; `submission.history` GET `/explorer/submissions/{submission}` | assignments / submissions |
| assignment-english | `explorer/assignment.php` | `assignment.detail` GET `/explorer/assignments/{assignment}`; `assignment.submit` POST `/explorer/assignments/{assignment}/submit`; `submission.history` GET `/explorer/submissions/{submission}` | assignments / submissions |
| assignment-science | `explorer/assignment.php` | `assignment.detail` GET `/explorer/assignments/{assignment}`; `assignment.submit` POST `/explorer/assignments/{assignment}/submit`; `submission.history` GET `/explorer/submissions/{submission}` | assignments / submissions |
| discovery | `explorer/discovery.php` | `discovery` GET `/explorer/discovery`; `recommendations` GET `/explorer/actions/recommendations`; `try-new` GET `/explorer/try-new`; `interest.delete` DELETE `/explorer/actions/interest` | worlds / own progress / interest |
| progress | `explorer/progress.php` | `progress` GET `/explorer/progress`; `quiz.resume` GET `/explorer/quiz-attempts/{attempt}`; `submission.history` GET `/explorer/submissions/{submission}` | worlds / own progress / interest |
| profile | `explorer/profile.php` | `profile` GET `/explorer/profile`; `profile.update` POST `/explorer/profile`; `interest.delete` DELETE `/explorer/actions/interest`; `logout` POST `/logout` | user/session |
| admin | `admin/admin.php` | `admin.dashboard` GET `/admin` | admin resource / reporting read model |
| users | `admin/users.php` | `users.index` GET `/admin/users`; `users.create` GET `/admin/users/new`; `users.show` GET `/admin/users/{user}` | user/session |
| user-edit | `admin/user_edit.php` | `users.store` POST `/admin/users`; `users.update` POST `/admin/users/{user}`; `users.reset` POST `/admin/users/{user}/reset`; `users.deactivate` POST `/admin/users/{user}/deactivate`; `users.reactivate` POST `/admin/users/{user}/reactivate`; `users.delete` POST `/admin/users/{user}/delete` | user/session |
| admin-content | `admin/admin_content.php` | `worlds.index` GET `/admin/worlds`; `categories.index` GET `/admin/categories`; `modules.index` GET `/admin/modules`; `lessons.index` GET `/admin/lessons`; `assets.index` GET `/admin/assets` | admin resource / reporting read model |
| editor | `admin/editor.php` | `lessons.edit` GET `/admin/lessons/{id}/edit`; `lessons.update` POST `/admin/lessons/{id}`; `lessons.publish` POST `/admin/lessons/{id}/publish`; `lessons.archive` POST `/admin/lessons/{id}/archive`; `admin.lesson.file` GET `/admin/lessons/{id}/attachment` | admin resource / reporting read model |
| activities | `admin/activities.php` | `flashcards.index` GET `/admin/flashcards`; `challenges.index` GET `/admin/challenges` | admin resource / reporting read model |
| assessments | `admin/assessments.php` | `questions.index` GET `/admin/questions`; `questions.edit` GET `/admin/questions/{id}/edit`; `quizzes.index` GET `/admin/quizzes`; `quizzes.edit` GET `/admin/quizzes/{id}/edit` | admin resource / reporting read model |
| grading | `admin/grading.php` | `admin.submissions` GET `/admin/submissions`; `admin.submission` GET `/admin/submissions/{submission}`; `admin.submission.grade` POST `/admin/submissions/{submission}/grade`; `admin.submission.reopen` POST `/admin/submissions/{submission}/reopen`; `admin.submission.correct` POST `/admin/submissions/{submission}/correct` | assignments / submissions |
| reports | `admin/reports.php` | `reports` GET `/admin/reports` | admin resource / reporting read model |

## Shared layout dan partial
`app/Views/layouts/{public,explorer,admin}.php` (auth dapat memakai public); `components/{navbar,sidebar,world_card,lesson_stage,flashcard,matching,practice,progress,status,table,form,empty,error,loading}.php`. `app/Views/auth`, `explorer`, `admin`, `public` (folder public views usulan kecil; selaras PublicController). Admin CRUD menggunakan shared table/form dengan field allowlist per resource. `public/css/{tokens,base,components,explorer,admin}.css`; `public/js/{flashcard,matching,practice,quiz,lesson,discovery,forms}.js`; trusted static brand di `public/assets/`, asset konten yang dikelola mengikuti route asset.explorer/admin.asset.file; materi dan tugas di writable/uploads/private; `content/` internal, jangan public. Bootstrap 5 grid, form, table, nav, offcanvas, modal sebagai fondasi production; prototype CSS mandiri dengan web font opsional untuk review. Tidak ada framework frontend tambahan.

| UI action | Backend / payload | State handling |
|---|---|---|
| Enrollment | world.enroll POST, content_id | 303 lesson/world; empty tidak enroll |
| Lesson open/complete | lesson.open POST; lesson.complete POST version/action | pending → success actual; 409 reload, retry idempotent |
| Matching | matching.start POST start_key; matching.pair POST left/right/version | no key client; correct/incorrect via service; 409 restart |
| Practice | practice POST option_id/version | feedback langsung; tanpa score formal |
| Quiz start/resume | quiz.start POST start_key; quiz.resume GET | snapshot, urutan opsi tetap; no key before submit |
| Quiz answer | quiz.autosave PATCH question_id, option_id, version | saving, saved, unsaved/retry; 409 refresh snapshot |
| Submit quiz | quiz.submit POST version | dialog blank count; backend grade once; review submitted only |
| Assignment submit | assignment.submit POST multipart answer_text OR file + request_key/version | 5 MB, MIME+extension; no path exposure, 422 field error |
| Interest | interest.save POST world/kind/material/value; interest.delete DELETE scope | skip no-op; recompute recommendations; deleted signal never restored |
| Recommendations | recommendations GET | max three eligible with reason, no score |
| Grading | admin.submission.grade/correct/reopen POST request_key/version/rubric_scores/feedback/reason | append-only history, confirm sensitive action |
| Content publish | resource.publish/archive POST version | dependencies 409/422, explicit cascade confirmation |
| Account | users.store/reset/deactivate/reactivate/delete POST | offline guardian verified; temp secret once; confirm/delete sessions |

Errors: 401 session expired → login (JSON prompt), 403 no access, 404 not found/owner-safe, 409 stale/conflict reload, 422 inline validation, 500 sanitized retry. No private path/password hash/formal keys. Asset map `design/tokens/asset-map.json` maps IDs to actual files; only approved ready assets served. Preserve alt text reviewed against illustration. Production answer grading and data persistence never use prototype JS.

## Handoff tipografi v1.1
Gunakan token `--lh-heading` (Fredoka), `--lh-body` dan `--lh-admin-heading` (Nunito). Self-host kedua font dari sumber resmi sesuai lisensi pada production; jangan salin import Google Fonts preview ke website anak. Uji font loading, fallback, reflow, viewport kecil, dan zoom 200%.
