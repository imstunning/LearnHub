# LearnHub — System Design

**v1.0 | Draft desain untuk review | 15 Desember 2026**  
Acuan: PRD v1.1, LEARNING_CONTENT.md v1.0, ZIP konten asli, dan brief Step 03. Tidak ada implementasi atau perubahan sumber. [U] = usulan teknis, [A] = asumsi.

## 1. Architecture and stack
MVC monolith, satu repository CI4. Browser server-rendered HTML5 Bootstrap 5 + custom CSS + JavaScript, fetch hanya untuk interaksi yang perlu feedback langsung. PHP 8.3 atau 8.4 patch supported, usulan baseline PHP 8.4 + CodeIgniter 4.7.x patch yang kompatibel + Composer 2.x + MySQL 8.4 LTS; konfirmasi Composer platform requirements dan lockfile saat setup, bukan klaim versi lokal. CI 4.7 minimum PHP 8.2; extensions intl, mbstring, mysqli/mysqlnd, json (built-in), fileinfo, openssl, curl bila diperlukan. macOS / VS Code / zsh; tidak install sekarang. Rujukan resmi: [CI requirements](https://codeigniter.com/user_guide/intro/requirements.html), [CI 4.7](https://codeigniter.com/user_guide/changelogs/v4.7.0.html), [Composer requirements](https://getcomposer.org/doc/00-intro.md), [MySQL JSON](https://dev.mysql.com/doc/refman/8.4/en/json.html), [generated columns](https://dev.mysql.com/doc/refman/8.4/en/create-table-generated-columns.html).

| Layer | Tanggung jawab |
| --- | --- |
| Browser / views | Render HTML semantik, state UI, keyboard/tap, reduced motion; tidak menghitung skor resmi |
| Routes / filters | Explicit method routes, session/role, first-login gate, CSRF, throttle; disable auto-routing |
| Controllers | Parse request, call service, map response/PRG, safe DTO |
| Services | Domain validation, ownership, transaction, publication, snapshot, grading, progress, discovery |
| Models | Allowed fields, parameterized query builder, scoped queries; tidak expose raw rows |
| MySQL | FK/unique/check, transactional persistence; UTC |
| FileService | Upload validation, random key, private serving and cleanup |
| Logging | Correlation ID, action/outcome only; sanitize secrets and child data |
| Migrations/seeders | Future reproducible schema/data; not created |
| Tests | Separate DB/storage/session, synthetic fixtures; unit service and HTTP features |


Architecture sources: [context](diagrams/architecture/context.mmd), [architecture](diagrams/architecture/architecture.mmd), [component](diagrams/architecture/component.mmd), [DFD 0](diagrams/architecture/dfd-level-0.mmd), [DFD 1](diagrams/architecture/dfd-level-1.mmd). Context parent/teacher external, no separate login. DFD stores grouped by domain, not additional DB tables.

## 2. Authentication decision [U]
Official Shield evaluated: [official session authenticator](https://shield.codeigniter.com/latest/getting_started/authenticators/) supports username/email/password; integrating its identity/group tables and email-related defaults requires further adaptation. Proposed for MVP: one narrowly scoped account service using CI4 Session, validation, CSRF, throttler and PHP standard password_hash/password_verify/password_needs_rehash, role lookup and session_version. No second auth stack or homemade hash/token algorithm. This integration is NOT yet tested and is security-sensitive; approval and dedicated QA required. Alternative Shield preferred if team has experience and can validate username-only admin provisioning; then replace roles/hash lifecycle with Shield entities and update ERD, not parallel systems. CI references: [sessions](https://codeigniter.com/user_guide/libraries/sessions.html), [security](https://codeigniter.com/user_guide/libraries/security.html), [PHP password hashing](https://www.php.net/manual/en/book.password.php).

## 3. Modules and ownership
| Module | Controller | Service | Models/tables | View |
| --- | --- | --- | --- | --- |
| Auth/accounts | AuthController, AdminUserController | AccountService | roles, users | auth/*, admin/users/* |
| Content | AdminContentController, AssetController | PublicationService, FileService | categories, learning_worlds, modules, materials, assets, flashcards, challenges, questions, question_options, quizzes, quiz_questions, assignments | admin/content/* |
| Learning | CatalogController, LessonController, ExplorerController | LearningService | learning_worlds, modules, materials, enrollments, learning_progress | explorer/worlds, lesson, dashboard, progress |
| Interactive | ActivityController | ActivityService | flashcards, challenges, challenge_attempts, questions, question_options | components/flashcards, matching, practice |
| Quiz | QuizController | QuizService | quizzes, quiz_questions, questions, question_options, quiz_attempts, quiz_answers | explorer/quiz/* |
| Assignment | AssignmentController, AdminSubmissionController | SubmissionService, FileService | assignments, submissions, submission_revisions | explorer/assignments, admin/submissions |
| Interest | DiscoveryController | DiscoveryService | interest_events, users, enrollments, learning_progress, published content | explorer/discovery, starter |
| Reporting | AdminReportController | ReportingService | users, content, progress, quiz_attempts, submissions, submission_revisions | admin/dashboard, reports |


Model class per table as needed, lightweight shared read queries in service; no repository framework duplication. Admin content controller may delegate resource-specific methods; avoid generic arbitrary table/field input.

## 4. Business logic specification
Setiap proses di bawah memiliki guard active/role/ownership, validation dan transaction boundary sebagaimana dicatat; read-only tidak membuka write transaction. Error umum: 401 session, 403 permission, 404 unavailable/foreign-owned resource, 422 input, 409 conflict, 500 generic.
### BL-01 Enrollment (FR-06 / BR-04)

- Input: world ID.
- Preconditions: Active Explorer; world published with eligible lesson.
- Steps / validation / boundary: Check chain; lock account; insert or retrieve unique user/world; return first active lesson.
- Persistence: enrollments insert/upsert.
- Expected output: 201 new or 200 existing.
- Failure and edge cases: No world/empty 404/409; same request returns existing; rollback on DB error.

### BL-02 Load lesson and Continue Learning (FR-07/08 / BR-03/05)

- Input: material ID.
- Preconditions: Active Explorer; published chain; enrolled.
- Steps / validation / boundary: Read module/world and validated stage projection; GET is read-only; after view POST open sets latest pointers/time; choose valid last unfinished or first unfinished; if all complete offer review.
- Persistence: enrollments.last_material_id,last_opened_at; users.last_material_id.
- Expected output: 200 safe lesson DTO and continue target.
- Failure and edge cases: Archive invalid last pointer → fallback; no active content → empty; no enrollment → 403.

### BL-03 Completion (FR-09 / BR-05/19)

- Input: material ID, version.
- Preconditions: Active Explorer; enrolled; active published chain; explicit Adventure Complete action.
- Steps / validation / boundary: Validate stage 7 action and current version; lock user; insert once using unique user/material; set starter_dismissed_at if first; recompute active progress.
- Persistence: learning_progress insert; users starter flag.
- Expected output: 200 completed, count and percent.
- Failure and edge cases: No dependency on quiz, matching success, or feedback; duplicate same completion; stale version 409; rollback.

### BL-04 Progress (FR-09/16 / BR-05)

- Input: user/world.
- Preconditions: Owner or authorized admin.
- Steps / validation / boundary: Count published materials joined published module/world; count matching historical completion; divide only if denominator >0; historical explored from any completion.
- Persistence: learning_progress and materials join; no cached percentage.
- Expected output: Active completed/total, percentage or null, history.
- Failure and edge cases: 4 with 2 done → 50%; add 1 →40%; archive completed →25%; republish →40%; empty null.

### BL-05 Matching start and validate (FR-34/37 / BR-15)

- Input: challenge ID, start_key, attempt ID, version, left/right ID.
- Preconditions: Active Explorer, enrolled, active chain and matching type.
- Steps / validation / boundary: Start snapshot and version, shuffle right items for presentation; store attempt. Validate pair in transaction lock attempt + current challenge version; reject stale; verify IDs and bijection; wrong returns retry feedback no pair; correct adds unique pair; complete once all matched; no formal score.
- Persistence: challenge_attempts insert/update.
- Expected output: 200 matched status/feedback; progress within activity.
- Failure and edge cases: Repeated same pair idempotent; left/right already paired with another rejected; version mismatch stale and reload; Retry starts fresh attempt.

### BL-06 Quick Check (FR-10/27 / BR-06/19)

- Input: question ID, selected option, question version.
- Preconditions: Enrolled active lesson; usage practice/both; question published and listed in stage 5.
- Steps / validation / boundary: Resolve option belongs to question; compare server key; return explanation and constructive feedback; no attempt or grade persisted.
- Persistence: questions/options read only.
- Expected output: 200 correct flag + explanation.
- Failure and edge cases: Invalid option 422, stale version 409; retry allowed; never use formal-only question.

### BL-07 Quiz start / snapshot (FR-11/12/28 / BR-06/07)

- Input: quiz ID, start_key UUID.
- Preconditions: Active Explorer enrolled; new attempt requires quiz/world published, valid pivot and active eligible questions.
- Steps / validation / boundary: Lock account and quiz/content graph in stable order; find same start_key or existing in-progress; validate options and weight; copy question text, option IDs/text, correct ID, explanation, order, quiz title, source versions; shuffle options once [U]; initialize answer rows null; commit.
- Persistence: quiz_attempts and quiz_answers insert atomically.
- Expected output: 201 new or 200 resume safe projection.
- Failure and edge cases: In-progress even if quiz archived resumes by attempt ID; new start invalid 409; concurrent unique guard conflict retrieve winner; no keys to frontend.

### BL-08 Autosave / resume (FR-11/12 / BR-07)

- Input: attempt ID, snapshot question ID, option ID/null, expected version.
- Preconditions: Owner active; attempt in_progress; snapshot exists.
- Steps / validation / boundary: Lock attempt; check revision; option belongs to snapshot question; update answer; bump version; return authoritative answer ack; GET resume uses stored order and confirmed draft.
- Persistence: quiz_answers update; quiz_attempts.version increment.
- Expected output: 200 version and saved answer.
- Failure and edge cases: Conflict 409 returns current version; client reload and reapply intentional choice; network failure marks unsaved; browser close may lose unacknowledged changes.

### BL-09 Submit / review / retake (FR-11/12 / BR-07)

- Input: attempt ID, expected version.
- Preconditions: Owner active; in_progress or already submitted.
- Steps / validation / boundary: Lock attempt; if submitted return persisted result; ensure expected version and snapshot; compare each answer to snapshot, blank false; compute round(100*correct/n,2); update answers correctness and score,status,submitted_at once; review only submitted; retake explicit start with new key.
- Persistence: quiz_attempts + quiz_answers update atomically.
- Expected output: 200 score, count, review answers and explanations.
- Failure and edge cases: Ignore client score; stale version 409; retry submit returns same result; archived quiz allowed for existing attempt; no timer/threshold.

### BL-10 Assignment submission / revision (FR-13/14 / BR-08/09)

- Input: assignment ID, answer or one file, request_key, expected version.
- Preconditions: Active owner enrolled; assignment published for new submission; reopened/ submitted for revision.
- Steps / validation / boundary: Validate content and file; stage private file; lock user/assignment and submission; check status, request key, version; insert parent if absent; append answer event with assignment snapshot; update active revision and status submitted, active grade null; promote file before commit, compensation cleanup.
- Persistence: submissions + submission_revisions; private storage.
- Expected output: 201 answer or 200 retry.
- Failure and edge cases: Graded locked; reopened if assignment archived allowed only explicit reopen [U]; invalid file/empty 422; stale 409; failed commit delete staged/promoted orphan via cleanup.

### BL-11 Grade / correction / reopen (FR-15/30 / BR-08)

- Input: submission ID, expected version, request_key, score components, feedback or reason.
- Preconditions: Admin; active answer exists; submitted for grade, graded for reopen/correction.
- Steps / validation / boundary: Lock submission; verify active answer snapshot rubric; each component within max; total 0–100; append grade event or reopen reason referencing same answer; update active pointers and status; correction requires reason; reopen clears active grade and retains latest answer as history.
- Persistence: submission_revisions append; submissions update.
- Expected output: 200 current state and history.
- Failure and edge cases: Duplicate event request returns same; stale admin 409; reopen only graded; old grade retained but not counted; no new answer required until resubmit.

### BL-12 Interest feedback/preference (FR-17/18 / BR-10)

- Input: world, optional material, kind, value or skip.
- Preconditions: Owner active; feedback target material accessible at stage 6; preference world valid.
- Steps / validation / boundary: Lock user; skip does nothing; validate value by kind; upsert single effective state with server signal_at; recompute recommendation after commit.
- Persistence: interest_events upsert.
- Expected output: 200 effective state and map/suggestions.
- Failure and edge cases: Wrong world/lesson 422; no negative inferred; archived feedback can still be edited/deleted through history if owner.

### BL-13 Preference deletion (FR-17/18 / BR-10)

- Input: world ID, scope preference/feedback/world, material ID if feedback.
- Preconditions: Owner active; target valid including historical world.
- Steps / validation / boundary: Lock user; delete exact preference or feedback target or all world rows; no old value audit; recompute fresh no persistent cache.
- Persistence: interest_events delete.
- Expected output: 200 state and recomputed suggestions.
- Failure and edge cases: Idempotent if already absent; other valid feedback may become effective; all world cleared → neutral; no progress/score changes.

### BL-14 Discovery Starter / Try Something New (FR-42 / BR-20)

- Input: world/lesson reference or skip.
- Preconditions: Active Explorer; optional first-time prompt if no completion and not dismissed.
- Steps / validation / boundary: GET candidate existing valid starter, no changes; choose goes through enrollment and lesson stage 1; skip POST sets dismissed; Try Something New uses unexplored eligible worlds without requiring starter; normal map available.
- Persistence: users.starter_dismissed_at; enrollment on explicit start only.
- Expected output: 200 starter cards or empty.
- Failure and edge cases: No starter for world without content; no inferred dislike; can browse any world manually.

### BL-15 Reporting (FR-21/31/32 / BR-14)

- Input: world, inclusive start/end WIB, search, page.
- Preconditions: Admin active; validate filter.
- Steps / validation / boundary: Convert range to UTC half-open; aggregate distinct users/enrollments, completion rows, submitted quiz scores, current grade events; paginate 20; separate historical vs active and define cohort.
- Persistence: read DB with consistent snapshot for summary/list; no writes.
- Expected output: 200 KPI and tables.
- Failure and edge cases: No results explicit; invalid date 422; unauthorized 403; no ranking; CSV P1 same filters.

### BL-16 Content publication (FR-23–29/33/37 / BR-03/13/19)

- Input: resource ID, payload, version, publish/archive action.
- Preconditions: Admin active; valid parent and references.
- Steps / validation / boundary: Draft save partial structure allowed but safe; publish under transaction verifies chain, seven stages, activity + practice, options, quiz pivot, asset gate; archive blocked if dependencies invalid unless explicit cascade archive; delete only unreferenced.
- Persistence: target rows + dependent state changes atomically.
- Expected output: 200 state.
- Failure and edge cases: Stale update 409; referential conflict 409; no dangling JSON refs; no mutation of snapshots.

### BL-17 Account lifecycle (FR-01/02/03/20/22/41 / BR-01/18/13)

- Input: username/nickname, secret, target status/confirmation.
- Preconditions: Admin authorized and offline guardian verification; Explorer own password.
- Steps / validation / boundary: Create random temp secret hash only; first login session rotate/gate; verify old password on change; reset/deactivate/reactivate bump session_version; reactivation sets temp; deletion sets deleting and revokes, removes private files then purges children/account transaction with retry.
- Persistence: users; runtime session; child tables purge.
- Expected output: 201 account, 200 state, 204 delete.
- Failure and edge cases: Do not manage other admins in UI; duplicate username 422; deleting blocks requests; if cleanup fails keep deleting for retry; no raw secret logging.

## 5. State transitions
Initial state = none/new/draft as applicable; any transition not listed denied 409, unauthorized actor 403; no mutation.
| Domain | From | To | Actor | Guard | Side effect |
| --- | --- | --- | --- | --- | --- |
| Account | new | active + must_change | admin | verified guardian; unique username | temporary hash, version=1 |
| Account | active + must_change | active ready | owner | correct current and valid new password | version++, login again |
| Account | active ready | active + must_change | admin | reset verified | new temporary hash; revoke |
| Account | active ready | active ready | owner | password change valid | version++, revoke |
| Account | active (either) | inactive | admin | Explorer target | revoke, keep history |
| Account | inactive | active + must_change | admin | verified reactivation | reset temporary and revoke |
| Account | active/inactive | deleting | admin | verified explicit confirmation | revoke, block requests |
| Account | deleting | purged | system/admin | files removed, DB purge succeeds | no restore |
| Publication | draft | published | admin | parent and content valid | available through chain |
| Publication | published | archived | admin | dependent validation | hide, keep history |
| Publication | archived | published | admin | validate latest content | same ID restores completion |
| Publication | draft | deleted | admin | no reference | remove row |
| Enrollment | not enrolled | enrolled | Explorer | world active with material | unique enrollment |
| Lesson | not completed | completed | Explorer | active, enrolled, explicit completion | unique history |
| Quiz | none/submitted history | in_progress | Explorer | new quiz eligible; no active attempt | snapshot + blank answers |
| Quiz | in_progress | in_progress | Explorer | owner and revision match | autosave |
| Quiz | in_progress | submitted | Explorer | snapshot and expected revision | grade once |
| Submission | none/reopened/submitted | submitted | Explorer | valid answer and revision | append answer; clear active grade |
| Submission | submitted | graded | admin | valid rubric | append grade |
| Submission | graded | graded | admin | reason for correction | append new grade |
| Submission | graded | reopened | admin | reason required | append reopen; clear active grade |
| Interest | absent | effective | Explorer | explicit selection | upsert |
| Interest | effective | effective | Explorer | changed value | replace state |
| Interest | effective | absent | Explorer | delete target | purge state only |
| Starter | eligible | eligible | Explorer | preview only | no changes |
| Starter | eligible | dismissed | Explorer/system | skip or first completion | set timestamp |
| Matching | none | in_progress | Explorer | valid current challenge | snapshot |
| Matching | in_progress | completed | Explorer | all correct pairs | complete timestamp |
| Matching | in_progress | stale | system | content version differs | reload; retry new attempt |


Diagram sources: [account](diagrams/state/account.mmd), [publication](diagrams/state/publication.mmd), [learning](diagrams/state/learning.mmd), [quiz](diagrams/state/quiz.mmd), [assignment](diagrams/state/assignment.mmd), [interest](diagrams/state/interest.mmd), [starter](diagrams/state/starter.mmd), [matching](diagrams/state/matching.mmd).

## 6. Recommendation service (PRD §23)
Input: active content ordered by world/module/material, completion history incl archived, enrollment/latest opened pointers, effective feedback/direct state from DB. No quiz/assignment score, duration, age, ranking, talent inference. Per target single state; deletion physical, no event resurrection; no persistent recommendation cache. Peta menampilkan direct preference, feedback terbaru (jika masih ada), exploration status dan active completion separately. World tried = pernah completion termasuk archived; enrolled without completion = sedang mulai; else belum dicoba.

Pseudocode konseptual:
```text
worlds = published worlds with >=1 eligible unfinished lesson
for world in worlds:
  candidate = first unfinished in module and lesson order
  effective = newest remaining direct preference or lesson feedback
  if tied: direct preference wins; within feedback tie stable material ID
  if effective negative: exclude from automatic candidates only
slots = []
add valid global last-opened unfinished lesson if not negative
add highest positive candidate from other world
  (love or want_try before like, newer signal first, catalog order tie)
add first unexplored nonnegative candidate from remaining worlds
fill remaining slots with positive then neutral eligible worlds
limit 3 distinct worlds; new user without history prioritizes diversity
return safe lesson links + reason code/copy; if empty offer catalog/review
```
Continue Learning on dashboard is separate from automatic recommendation and may still expose user's own last lesson manually when negative; Try Something New explicitly requested returns unexplored eligible worlds with neutral/positive signals first, negative worlds remain in catalog. Query: published chain join, left join progress for current user, ordered candidates; latest signal by UTC timestamp with direct tie-break; query enrollment separately; compute on request and after mutation using consistent read. Never include score in query.

| Condition | Rule / decision |
| --- | --- |
| Last-opened valid unfinished nonnegative | Slot A continue |
| Positive love/want_try | Slot B highest priority |
| Positive like | Slot B next priority |
| Unexplored neutral/positive | Slot C try new |
| Negative | No automatic candidate |
| No active lessons or all complete | No candidate; catalog/review |
| Delete direct only | Fallback only to remaining feedback |
| Delete one feedback | Fallback to other existing signals |
| Delete all world signals | Neutral, preserve progress |
| Cold start | Diverse up to one each world |


Testable examples (C= Coding, E= English, S= Science; default all active, no prior progress unless specified; first lesson C01/E01/S01):
| # | Input | Expected |
| --- | --- | --- |
| 1 | New, no signals | C01,E01,S01 |
| 2 | C want_try, C01 completed | C02 reason direct; E01/S01 exploration |
| 3 | E love, C like, both explored, S new | E next, S01 new, C next fill |
| 4 | S negative | No S auto; C01,E01; S still catalog |
| 5 | C last C03 unfinished, C neutral | C03 continue; other worlds candidates |
| 6 | C last C03 but latest negative | No C automatic; manual continue available |
| 7 | C direct negative removed; C feedback love remains | C eligible positive, no old direct |
| 8 | Delete latest C feedback; older different C lesson like remains | C effective like; no deleted target resurrection |
| 9 | Delete all C signals with completed C01 | C neutral, C02 may fill; progress retained |
| 10 | E world empty or archived | No E candidate, no E starter |
| 11 | C last material archived; C02 next active | C02 candidate not archived last |
| 12 | All worlds complete | Empty suggestions, review/catalog CTA |
| 13 | Same signals and progress; quiz score changed | Identical output |
| 14 | Starter skipped | No preference added; normal candidate list |
| 15 | Direct want_try ties feedback negative same timestamp | Direct wins; C eligible |


## 7. Request/response contracts
See ROUTE_MAP for full paths/filters. JSON mutating requests send CSRF token via configured header, session cookie, Accept JSON. Do not trust owner/score/status/role from body. HTTP 200/201 with `data`, `meta.request_id` and refreshed CSRF token if rotation enabled; 204 only if no body. Error shape consistent; page forms use PRG on success and accessible field errors.

### Matching pair
`POST /explorer/actions/matching/{attempt}/pair`

Request JSON:
```json
{
  "left_id": "CH-C02-01-L01",
  "right_id": "CH-C02-01-R01",
  "version": 1
}
```
Success (illustrative, arrays abridged where relevant):
```json
{
  "data": {
    "matched": true,
    "matched_count": 1,
    "total": 3,
    "completed": false,
    "version": 2,
    "feedback": "Cocok!"
  },
  "meta": {
    "request_id": "demo-request"
  }
}
```

### Quick Check
`POST /explorer/actions/practice/{question}`

Request JSON:
```json
{
  "option_id": "Q-C01-01-B",
  "version": 1
}
```
Success (illustrative, arrays abridged where relevant):
```json
{
  "data": {
    "correct": true,
    "explanation": "Maju 1 langkah menyebut tindakan dan jumlah langkah."
  },
  "meta": {
    "request_id": "demo-request"
  }
}
```

### Quiz autosave
`PATCH /explorer/actions/quiz-attempts/{attempt}/answer`

Request JSON:
```json
{
  "question_id": "QF-C01-01",
  "option_id": "QF-C01-01-A",
  "version": 1
}
```
Success (illustrative, arrays abridged where relevant):
```json
{
  "data": {
    "saved": true,
    "version": 2,
    "question_id": "QF-C01-01",
    "option_id": "QF-C01-01-A"
  },
  "meta": {
    "request_id": "demo-request"
  }
}
```

### Quiz submit
`POST /explorer/actions/quiz-attempts/{attempt}/submit`

Request JSON:
```json
{
  "version": 2
}
```
Success (illustrative, arrays abridged where relevant):
```json
{
  "data": {
    "status": "submitted",
    "score": 60,
    "correct_count": 3,
    "total": 5,
    "review_url": "/explorer/quiz-attempts/17/results"
  },
  "meta": {
    "request_id": "demo-request"
  }
}
```

### Completion
`POST /explorer/actions/lessons/{material}/complete`

Request JSON:
```json
{
  "version": 1,
  "action": "adventure_complete"
}
```
Success (illustrative, arrays abridged where relevant):
```json
{
  "data": {
    "completed": true,
    "active_completed": 1,
    "active_total": 4,
    "percent": 25
  },
  "meta": {
    "request_id": "demo-request"
  }
}
```

### Interest feedback
`POST /explorer/actions/interest`

Request JSON:
```json
{
  "world_id": "WORLD-CODING",
  "material_id": "LES-C01",
  "kind": "feedback",
  "value": "love"
}
```
Success (illustrative, arrays abridged where relevant):
```json
{
  "data": {
    "saved": true,
    "effective": "love",
    "recommendations_url": "/explorer/actions/recommendations"
  },
  "meta": {
    "request_id": "demo-request"
  }
}
```

### Delete preference
`DELETE /explorer/actions/interest`

Request JSON:
```json
{
  "world_id": "WORLD-CODING",
  "scope": "preference"
}
```
Success (illustrative, arrays abridged where relevant):
```json
{
  "data": {
    "deleted": true,
    "effective": null,
    "recommendations_url": "/explorer/actions/recommendations"
  },
  "meta": {
    "request_id": "demo-request"
  }
}
```

### Recommendation
`GET /explorer/actions/recommendations`

Request: no body.
Success (illustrative, arrays abridged where relevant):
```json
{
  "data": {
    "items": [
      {
        "world_id": "WORLD-CODING",
        "lesson_id": "LES-C02",
        "reason_code": "positive_feedback",
        "reason": "Terakhir kamu bilang materi Coding seru."
      }
    ]
  },
  "meta": {
    "request_id": "demo-request"
  }
}
```

### Quiz start
`POST /explorer/quizzes/{quiz}/start`

Request JSON:
```json
{
  "start_key": "d18bca00-ff1f-4e13-b276-470000000001"
}
```
Success (illustrative, arrays abridged where relevant):
```json
{
  "data": {
    "attempt_id": 17,
    "version": 1,
    "resume_url": "/explorer/quiz-attempts/17"
  },
  "meta": {
    "request_id": "demo-request"
  }
}
```

### Matching start
`POST /explorer/actions/challenges/{challenge}/start`

Request JSON:
```json
{
  "start_key": "d18bca00-ff1f-4e13-b276-470000000002"
}
```
Success (illustrative, arrays abridged where relevant):
```json
{
  "data": {
    "attempt_id": 22,
    "version": 1,
    "left_items": [
      {
        "id": "CH-C02-01-L01",
        "text": "Langkah 1"
      }
    ],
    "right_items": [
      {
        "id": "CH-C02-01-R02",
        "text": "Masukkan buku"
      }
    ]
  },
  "meta": {
    "request_id": "demo-request"
  }
}
```

Quiz resume returns only snapshot question_id, text, shuffled option ID/text, selected option and version. After submitted, results includes correct option, explanation, correctness for each snapshot question. Matching never returns full correct_pairs; practice feedback only authorized practice question. For interest edit/delete actual response may also embed recalculated map/suggestions; URL fallback safe.

HTTP 401:
```json
{"error": {"code": "AUTH_REQUIRED", "message": "Silakan masuk kembali."}, "meta": {"request_id": "demo-request"}}
```
HTTP 403:
```json
{"error": {"code": "FORBIDDEN", "message": "Akses tidak tersedia."}, "meta": {"request_id": "demo-request"}}
```
HTTP 404:
```json
{"error": {"code": "NOT_FOUND", "message": "Konten tidak ditemukan."}, "meta": {"request_id": "demo-request"}}
```
HTTP 422:
```json
{"error": {"code": "VALIDATION", "message": "Periksa pilihan yang dikirim.", "fields": {"option_id": "Pilihan tidak valid."}}, "meta": {"request_id": "demo-request"}}
```
HTTP 409:
```json
{"error": {"code": "VERSION_CONFLICT", "message": "Data berubah. Muat ulang dan coba lagi.", "current_version": 3}, "meta": {"request_id": "demo-request"}}
```
HTTP 500:
```json
{"error": {"code": "SERVER_ERROR", "message": "Belum berhasil disimpan. Coba lagi."}, "meta": {"request_id": "demo-request"}}
```
## 8. Security and privacy architecture
- Password min 12 as PRD proposal, allow paste/passphrase; hash PHP password_hash (Argon2id if runtime supports, otherwise PASSWORD_DEFAULT), verify/rehash, never store temporary plaintext; generated securely and displayed once to admin for offline delivery. Generic login errors, throttle per username+IP (proposed 5 failed in 60 seconds, configurable, no permanent lockout), CSRF on login and all writes.
- CI session cookie HttpOnly, SameSite=Lax, Secure in HTTPS, regenerate ID at login, logout destroys session; each protected request checks DB status and session_version; first-login filter allows password-change/logout only; onboarding gate for Explorer until complete. Reset/deactivate/reactivate/change increment version; deletion immediately revokes. No remember-me/email/public registration.
- Disable auto routing, explicit HTTP verbs, backend role and ownership even with numeric/stable IDs. IDOR tests: different user attempt, submission and files return 404; route role violation 403. Parameterized Query Builder; allowlist sort/filter; model allowedFields; server sets user_id, score, status, role. Escape HTML with context-aware CI esc; no untrusted raw HTML from lesson; render text with textContent. Validate JSON shape/depth/size and request body.
- Upload one PDF/JPEG/PNG ≤5 MiB, check actual MIME via fileinfo, extension, image decode for images, PDF signature, reject malformed/empty, random key, private writable storage outside public, no execution, download with authorization and safe Content-Disposition/nosniff. SVG only trusted project assets reviewed offline (not Explorer upload); admin illustration upload PNG/JPEG by default. Production malware scanning and PDF safety review before real deployment. Serve image via controlled route or trusted public design assets only.
- Data minimization: username/nickname, no child email/address/phone, no public profile/chat/tracking/ads, synthetic demo only. No logging passwords, tokens, answer keys, child answers/feedback/private path; log correlation ID/action/outcome, redacted user IDs as necessary for active accounts, deletion audit no retained identifying content. Backup encrypted/access restricted, restore tests on synthetic data, proposed retention and deletion policy must be approved before real data; no claim legal compliance.
- Return sanitized error; production debug off; DB credentials via .env excluded Git, least privilege runtime DB account; migrations use separate privileged account when needed. CSRF stale token recovery reload safe GET, no GET mutation. File cleanup compensating retry and operational check for orphan paths.

## 9. Project structure (conceptual only)
```text
learnhub/
  app/
    Config/ (Routes, Filters, Session, Security, Database)
    Controllers/ (Auth, Explorer, Catalog, Lesson, Activity, Quiz, Assignment, Discovery, Admin*)
    Models/
    Services/ (Account, Learning, Activity, Quiz, Submission, Discovery, Publication, File, Reporting)
    Filters/ (ActiveSession, Role, FirstLogin, Onboarding)
    Validation/ (domain rules)
    Views/
      layouts/
      components/ (world card, stage, flashcard, matching, practice, empty state)
      auth/
      explorer/
      admin/
    Database/Migrations/
    Database/Seeds/
  public/ (index.php, css, js, trusted static illustrations/fonts)
  writable/ (session, logs, uploads/private, staging)
  content/ (internal source JSON, never public)
  tests/ (Unit, Feature, Integration, fixtures)
  docs/
  composer.json, composer.lock, env, README.md
```
No files above were created as application source. Deployment document root public only.

## 10. Vertical slice implementation sequence
| Milestone | Deliverable / exit gate |
| --- | --- |
| 1 | Setup and DB foundation: compatible environment, migrations and synthetic fixtures; schema tests |
| 2 | Account and authorization: create/reset/first login, role/ownership and session tests |
| 3 | One Coding world E2E: catalog → enroll → read → complete; admin DB data, visual skeleton |
| 4 | Content CRUD and publication: draft→publish, asset/private file, dependency validation |
| 5 | Flashcard/matching/Quick Check: reusable, keyboard and backend checks |
| 6 | Quiz and assignment: snapshot/resume/grade/reopen and failure rollback |
| 7 | Progress dashboard and history: denominator/archive cases |
| 8 | Interest Discovery: optional starter, delete feedback, map and max 3 suggestions |
| 9 | Reporting: real data, filters and pagination |
| 10 | Import complete 3 worlds: content mapping and illustrations, no hardcoded main data |
| 11 | Integration and QA: PRD AC/NFR, docs, SQL export and lecturer artifacts |
| 12 | P1 only after all P0 gates: ordering/grid, achievement, CSV and advanced visual effects |


No dates/member assignments fabricated. P0 visual identity begins slice 3, final review slice 10/11; P1 never blocks P0.

## 11. Risks and decisions pending
- SD-01 Authentication choice custom integration vs Shield: approve after evaluating security/maintenance; no tests run yet.
- SD-02 Assets extra table and single private attachment per lesson; approved file limits and safe upload formats pending.
- SD-03 Generated unique guards supported by proposed MySQL 8.4; verify migrations and concurrency in actual DB.
- SD-04 Shuffle quiz options at start (new proposal per brief); snapshot stores order; no content changes.
- SD-05 Question bank practice/both/quiz; current package has distinct formal and practice; sharing possible but exposes answers via practice, acceptable low-stakes only.
- SD-06 Reopened archived assignment may resubmit only if explicit admin reopen; snapshot rubric per answer; confirm policy.
- SD-07 Asset readiness gate for launch vs seed target published; assets package is briefs only, actual design next.
- SD-08 Account purge file compensation, retention and production privacy review; demo synthetic only.
- SD-09 Lecturer poster still unverified in PRD; no new verification claimed; confirm original rubric/folder/deadline before final submission.
- SD-10 Scope feasible only with reusable templates, one world slice, no game engine, no separate SPA, no parent role; confirm time/team capacity without inventing dates.
- SD-11 Direct recommendation tie-break stable ID among same-time feedback, manual Continue Learning even when negative, Try Something New no automatic signal; proposal consistent with free exploration.

## 12. Testing and traceability
See TESTING_DESIGN.md and CONSISTENCY_AUDIT.md (supplementary). These are scenarios, not executed application tests.

## 13. Dashboard KPI definitions
Admin overview is current stock unless period explicitly selected.
| KPI | Definition / DB source | Filter semantics |
| --- | --- | --- |
| Active Explorer accounts | COUNT users with roles.code=explorer and status=active | Global, not world-filtered unless labeled enrolled cohort |
| Published worlds | COUNT learning_worlds publication_status=published | Global; empty worlds still published |
| Pending grading | COUNT submissions status=submitted | Filter assignments.world_id; current state |
| Enrollments | COUNT enrollments rows; distinct learners separate | world_id, created_at UTC converted from WIB range |
| Lesson completions | COUNT learning_progress rows | join materials/modules/world; completed_at range; historical incl archived explicitly labeled |
| Active progress | Completed published chain / total active materials per enrolled user-world | Current stock; no denominator when zero, not period event rate |
| Submitted quiz attempts | COUNT quiz_attempts status=submitted | quiz.world_id and submitted_at range, includes historical |
| Average quiz score | AVG score for submitted attempts only | Same filter; null if no data; no rank |
| Assignment active grade count/mean | submissions graded join active_grade_id grade event | assignment world, grade.created_at period; one per submission, history excluded |
| Recent activity | Latest enrollment/completion/submitted records with limited metadata | Admin only, bounded 20; no child interest ranking |


Explorer dashboard: own active progress, continue pointer, recent quiz results and assignment statuses; personal Discovery Map shows separate exploration state and explicit signal; all values query real DB. No duration tracking or leaderboard.
