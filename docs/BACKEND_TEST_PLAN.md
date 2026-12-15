# Step 06B–06F test plan

All cases below: **pending local runtime** unless noted. Use synthetic accounts. Use isolated `learnhub_test` for destructive or catalogue mutation tests. No real child records. Run route + smoke before opening browser.

| ID | Module | Scenario / steps | Expected |
|---|---|---|---|
| B-01 | Content | Admin opens catalog, each resource list | Actual DB rows; no dummy data |
| B-02 | Content | Create synthetic category/world/module/material draft | Draft hidden from Explorer; existing IDs unchanged |
| B-03 | Content | Attempt publish incomplete lesson; then add two valid practice questions and activity | Reject incomplete; valid can publish after all required fields |
| B-04 | Content | Archive referenced question in published quiz | Reject dependency-breaking change |
| B-05 | Content | Upload synthetic PNG/JPEG; try invalid extension or >5 MiB | Valid draft stored outside public; invalid rejected |
| B-06 | Content | Attach synthetic PDF to test lesson and download as enrolled Explorer | Authorized download; unenrolled access rejected |
| B-07 | Security | Explorer directly opens /admin/catalog or POST admin routes | 403 or CSRF rejection |
| C-01 | Enrollment | Explorer starts world twice | Single enrollment |
| C-02 | Learning | Open 12 seeded lessons, navigate stage 1–7, return | Actual content; no 84 duplicate routes |
| C-03 | Progress | Click Adventure Complete twice, logout/login | One completion; persistent progress |
| C-04 | Security | Attempt completion POST without stage-7 session marker | Rejected |
| C-05 | Publication | Archive a test world then access its lesson by ID | Denied; prior progress retained |
| D-01 | Flashcard | Open stage 4 and flip cards | Front/back and available illustrations |
| D-02 | Matching | Correct and incorrect full pairs; duplicate right option | Backend feedback, unique pair validation |
| D-03 | Matching | Change challenge version in another admin session | Stale submission rejected |
| D-04 | Quick Check | Try incorrect/correct option and option from another question | Explanation, foreign option rejected, no formal attempt |
| D-05 | Visual | Open English Animals and science visual questions | Image choices with accessible labels, no answer key before submit |
| D-06 | Quiz | Start same quiz twice; select answer and reopen after login | One active attempt, saved answer |
| D-07 | Quiz | Submit with blank answers; repeat submit | Blank wrong; score computed server-side, submitted immutable |
| D-08 | Quiz | Edit test question after attempt started; resume and submit | Snapshot unchanged; new attempt uses new question version |
| D-09 | Security | Explorer B accesses Explorer A attempt ID | 404 |
| E-01 | Assignment | Submit synthetic text, revise before grading | One parent, two answer revisions |
| E-02 | Upload | Upload PDF/JPEG/PNG; try invalid extension or oversized file | Valid file private; invalid rejected |
| E-03 | Grade | Admin enters rubric scores and feedback | Active grade persisted, score <=100 |
| E-04 | Reopen | Try resubmit graded; admin reopen with reason, submit again and grade | Initially rejected; old grades retained, new active grade |
| E-05 | Security | Another Explorer opens private file URL | 404; no storage key in URL |
| E-06 | Account deletion | Delete synthetic learner after task upload | Account/learning data removed, private file cleanup verified |
| F-01 | Discovery | Skip feedback and Starter | No negative preference or fabricated completion |
| F-02 | Discovery | Choose want_try, love, like and negative signal; reopen map | Latest remaining signal drives candidates; negative excluded |
| F-03 | Privacy | Delete individual preference, feedback then all world signals | Deleted values do not resurface; progress and quiz unaffected |
| F-04 | Recommendation | Submit high/low quiz score without new interest | No interest change based on score |
| F-05 | Recommendation | Complete all materials, archive candidate | No suggestion of finished/unpublished material; <=3 unique worlds |
| R-01 | Regression | Existing login, password change, role, logout | Unchanged behavior |
| R-02 | Regression | Development preview and assets | Piko v1.4, fonts, 73 baseline SVG available |
| R-03 | Regression | Run original smoke before changing seed content | PASS |
| R-04 | CSRF | POST without token | Rejected (exception in test context) |

Automated files: BackendRulesTest (3 checks), BackendRouteTest (4 checks), BackendFlowTest (one opt-in DB integration scenario with multiple assertions). The full matrix is not automated yet. Previous AccountRulesTest/AuthRouteTest remain unchanged. AccountLifecycleTest still needs isolated DB run if not already verified. Run the specific files as described in README_PATCH.md. Add actual results and screenshots without credentials to a local QA report. Static checks do not substitute for these tests.
