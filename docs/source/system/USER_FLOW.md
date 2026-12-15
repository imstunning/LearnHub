# LearnHub — User Flow and Use Cases

**v1.0 | Draft desain untuk review | 15 Desember 2026**  
Acuan: PRD v1.1, LEARNING_CONTENT.md v1.0, ZIP konten asli, dan brief Step 03. Tidak ada implementasi atau perubahan sumber. [U] = usulan teknis, [A] = asumsi.

## Sitemap
Public: Landing, About, Account Setup info (no registration), Login. Auth shared: change password, logout POST. Explorer: Onboarding, Dashboard (Continue, Recommended, Try Something New, Starter shortcut, optional achievement P1), Explore Worlds, World Detail (modules, quizzes, assignments tabs), Module Detail (lesson list), Learning Page (seven stages; Flashcards/Matching/Quick Check as sections, Ordering/Grid P1), Quiz Detail/Attempt/Results (resume and retake), Assignment Detail/Submission History, My Progress (quiz and assignment history tabs), Personal Discovery Map (interest management and recommendations), My Profile. Admin: Dashboard, Users, Categories, Worlds, Modules, Materials (seven editable sections, attachment), Assets, Flashcards, Bank Soal/options, Quizzes/pivot, Challenges, Assignments, Submissions/Grading, Reports (CSV P1). Forms/modal for create/edit/confirm; no need separate page per stage. Visual P0 minimum on Landing, Dashboard, Learning, Map; advanced motion P1.

## Use case specification
Public visitor cannot access protected resource; authenticated actor with wrong role 403; foreign owner 404; invalid inputs show field error; DB failure rollback and safe retry. Each flow inherits these exceptions, and any no-content state renders meaningful empty state instead of fake data. Parent/teacher supports offline verification only.
### UC-01 — Login and first login

- Actor/objective: Public visitor; Login and first login.
- Preconditions: Account created offline by admin.
- Main flow: Open login → submit → server validates → temporary password gate → change → login again → onboarding/dashboard.
- Alternative/empty: Invalid credentials generic; inactive blocked; no session after password change.
- Exception: access gate and error policy above; no unauthorized mutation or leaked data.
- Postconditions: Authenticated ready or first-login limited.
- Traceability: FR-01/02/41.

### UC-02 — Onboarding

- Actor/objective: Explorer; Onboarding.
- Preconditions: Active changed password.
- Main flow: Welcome → nickname → optional world interests → save onboarding.
- Alternative/empty: Skip preferences no signals; invalid nickname 422.
- Exception: access gate and error policy above; no unauthorized mutation or leaked data.
- Postconditions: Onboarded timestamp saved.
- Traceability: FR-04/18.

### UC-03 — Explore and enroll

- Actor/objective: Explorer; Explore and enroll.
- Preconditions: Ready Explorer.
- Main flow: Catalog → world detail → explicit start → enrollment → first lesson.
- Alternative/empty: Empty world shows no start; duplicate enroll returns existing.
- Exception: access gate and error policy above; no unauthorized mutation or leaked data.
- Postconditions: Unique enrollment.
- Traceability: FR-05/06.

### UC-04 — Discovery Starter

- Actor/objective: Explorer; Discovery Starter.
- Preconditions: New, no completion, not dismissed.
- Main flow: Dashboard → optional starter → select valid existing lesson → enroll → stage 1.
- Alternative/empty: Skip sets flag, preview no writes; world unavailable removed.
- Exception: access gate and error policy above; no unauthorized mutation or leaked data.
- Postconditions: Existing lesson opened or dismissed.
- Traceability: FR-42.

### UC-05 — Seven stage learning

- Actor/objective: Explorer; Seven stage learning.
- Preconditions: Enrolled active lesson.
- Main flow: Open → POST opened → Discover → Learn → Example → Play → Quick Check → reflection optional → Adventure Complete → POST complete.
- Alternative/empty: Can retry practice, wrong not blocking, skip feedback; version conflict reload.
- Exception: access gate and error policy above; no unauthorized mutation or leaked data.
- Postconditions: Unique completion and progress.
- Traceability: FR-07/08/09.

### UC-06 — Flashcard

- Actor/objective: Explorer; Flashcard.
- Preconditions: Enrolled lesson with active cards.
- Main flow: Open card → flip → next/previous → finish or continue.
- Alternative/empty: Keyboard/reduced motion; no score; unavailable card safe reload.
- Exception: access gate and error policy above; no unauthorized mutation or leaked data.
- Postconditions: Learning interaction, no formal attempt.
- Traceability: FR-33.

### UC-07 — Matching

- Actor/objective: Explorer; Matching.
- Preconditions: Enrolled and active challenge.
- Main flow: Start attempt → pick left/right → backend validate → correct pair retained → all pairs complete.
- Alternative/empty: Wrong retry; stale version reload; optional lesson continuation.
- Exception: access gate and error policy above; no unauthorized mutation or leaked data.
- Postconditions: Attempt and validated pairs persisted.
- Traceability: FR-34.

### UC-08 — Quick Check

- Actor/objective: Explorer; Quick Check.
- Preconditions: Published practice question in enrolled lesson.
- Main flow: Choose option → server validates → explanation → retry or continue.
- Alternative/empty: Invalid option 422; archived/stale reload; no formal grade.
- Exception: access gate and error policy above; no unauthorized mutation or leaked data.
- Postconditions: Practice feedback only.
- Traceability: FR-10.

### UC-09 — Quiz / resume / retake

- Actor/objective: Explorer; Quiz / resume / retake.
- Preconditions: Enrolled active quiz or owned historical attempt.
- Main flow: Start snapshot → answer/save → resume same attempt if interrupted → submit → backend grade → review → optional retake.
- Alternative/empty: Unacknowledged draft may be lost; archived existing attempt allowed; retake only valid current quiz.
- Exception: access gate and error policy above; no unauthorized mutation or leaked data.
- Postconditions: Submitted immutable attempt or saved draft.
- Traceability: FR-11/12.

### UC-10 — Assignment submission

- Actor/objective: Explorer; Assignment submission.
- Preconditions: Enrolled; task active or explicit reopen.
- Main flow: Read task → enter text or upload → validate → submit → view history/grade.
- Alternative/empty: Invalid upload, stale version, graded lock; reopened may revise.
- Exception: access gate and error policy above; no unauthorized mutation or leaked data.
- Postconditions: Append answer version.
- Traceability: FR-13/14/15.

### UC-11 — Interest / Discovery Map

- Actor/objective: Explorer; Interest / Discovery Map.
- Preconditions: Ready Explorer.
- Main flow: Optional feedback or direct choice → save state → map separate progress & minat → recommendations.
- Alternative/empty: Skip no signal; edit/delete exact scope; empty suggestions catalog.
- Exception: access gate and error policy above; no unauthorized mutation or leaked data.
- Postconditions: Effective state only; free access.
- Traceability: FR-17/18/19.

### UC-12 — Profile and progress

- Actor/objective: Explorer; Profile and progress.
- Preconditions: Ready Explorer.
- Main flow: View own history and progress → update nickname or password.
- Alternative/empty: Empty history; P1 badge derived if enabled.
- Exception: access gate and error policy above; no unauthorized mutation or leaked data.
- Postconditions: Own state visible, no data of peers.
- Traceability: FR-16/20/38.

### UC-13 — Account lifecycle

- Actor/objective: Admin; Account lifecycle.
- Preconditions: Admin active; offline guardian confirmation.
- Main flow: Create Explorer temp secret → reset/deactivate/reactivate or confirm deletion.
- Alternative/empty: Duplicate username, invalid transition, failed file purge retry deleting.
- Exception: access gate and error policy above; no unauthorized mutation or leaked data.
- Postconditions: Account active/inactive/deleted as requested.
- Traceability: FR-01/22/41.

### UC-14 — Content CRUD and publication

- Actor/objective: Admin; Content CRUD and publication.
- Preconditions: Admin active.
- Main flow: Choose resource → create/edit draft → validate references → publish → archive or delete unreferenced.
- Alternative/empty: Invalid dependency 422/409; stale update; history preserved.
- Exception: access gate and error policy above; no unauthorized mutation or leaked data.
- Postconditions: DB data reflected in Explorer.
- Traceability: FR-23/24/25/26/27/28/29/33/37.

### UC-15 — Grade/reopen

- Actor/objective: Admin; Grade/reopen.
- Preconditions: Admin and submitted/graded state.
- Main flow: Open submission → inspect file/rubric → grade → optional correct or reopen with reason.
- Alternative/empty: Invalid rubric, concurrent edit, grade locked until explicit reopen.
- Exception: access gate and error policy above; no unauthorized mutation or leaked data.
- Postconditions: Append event; active grade updated.
- Traceability: FR-30.

### UC-16 — Reporting

- Actor/objective: Admin; Reporting.
- Preconditions: Admin active.
- Main flow: Open dashboard → select world/date → query/filter/page → optional CSV P1.
- Alternative/empty: Empty rows; invalid range 422; no leaderboard.
- Exception: access gate and error policy above; no unauthorized mutation or leaked data.
- Postconditions: Real data summary.
- Traceability: FR-21/31/32/40.

### UC-17 — P1 challenges

- Actor/objective: Explorer; P1 challenges.
- Preconditions: P1 enabled, enrolled.
- Main flow: Start challenge → order/grid allowed actions → server validates attempt.
- Alternative/empty: Disabled feature 404; invalid instruction 422; no arbitrary code.
- Exception: access gate and error policy above; no unauthorized mutation or leaked data.
- Postconditions: Nonformal attempt.
- Traceability: FR-35/36.

### UC-18 — Visual identity

- Actor/objective: Public visitor / Explorer; Visual identity.
- Preconditions: Page available.
- Main flow: Open responsive page → illustration/maskot/animation → reduced motion if set.
- Alternative/empty: Image fallback alt; keyboard focus; no pressure.
- Exception: access gate and error policy above; no unauthorized mutation or leaked data.
- Postconditions: Consistent visual experience.
- Traceability: FR-39/43.

## Diagram sources
Use case diagram in PlantUML (editable); all flow/activity files in `diagrams/activity/`, sequence interactions in `diagrams/sequence/`, state transitions in `diagrams/state/`. See SYSTEM_DESIGN for transaction and error contracts. UML include/extend not used to force sequence; account support actor relates to offline authorization, not application role.
