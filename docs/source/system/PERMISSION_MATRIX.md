# LearnHub — Permission Matrix

**v1.0 | Draft desain untuk review | 15 Desember 2026**  
Acuan: PRD v1.1, LEARNING_CONTENT.md v1.0, ZIP konten asli, dan brief Step 03. Tidak ada implementasi atau perubahan sumber. [U] = usulan teknis, [A] = asumsi.

R=Read, C=Create, U=Update, D=Delete. Archive/publish/submit/grade/reopen/reset/export are explicitly named. Deny by default. Parent/teacher has no login role; verification offline by admin. Explorer cannot supply owner_id; resolve session user and query scope. Admin access for educator responsibilities only, not public, no interest ranking. Account purge is separate from CRUD of learning histories. Role violation 403; foreign resource ID 404; invalid state 409; nonauthenticated JSON 401/HTML redirect.

| Resource | Public | Explorer | Admin/Educator | Ownership/state rule | FR |
| --- | --- | --- | --- | --- | --- |
| Landing/about/account info | R | R | R | Public content only | FR-01/39 |
| Login/logout/password | login | own logout/change | own logout/change | Session gate; guest login only | FR-02/41 |
| Users | — | R/U own nickname only | C/R/U/D/reset/deactivate/reactivate Explorer | Admin cannot manage admin accounts in UI | FR-20/22 |
| Categories | — | R via published world | CRUD | No delete referenced | FR-23 |
| World/module/lesson | — | R published; enrolled for lesson | CRUD/archive/publish | Chain active; no hard delete history | FR-05/07/24/25/26 |
| Assets/attachments | — | R accessible content only | CRUD/archive/publish/download | Private authorized route; no storage key exposure | FR-07/26/39 |
| Enrollment | — | C/R own | R report | Unique own user/world | FR-06/08 |
| Flashcard | — | R published own enrolled lesson | CRUD/archive/publish | No formal scores | FR-33 |
| Challenge definition | — | R safe projection | CRUD/archive/publish | Pairs/key internal | FR-34/37 |
| Challenge attempts | — | C/R/U own through validate | R aggregate/support if needed | Owner and version; no arbitrary update | FR-34 |
| Question bank/options | — | R safe practice projection; submit practice | CRUD/archive/publish | No formal key before submit | FR-10/27 |
| Quiz/pivot | — | R published | CRUD/archive/publish | Snapshot independent | FR-11/28 |
| Quiz attempts/answers | — | C/R/U draft/submit own | R authorized reports | Submitted immutable; no admin score edit | FR-11/12 |
| Assignments | — | R published or own historical | CRUD/archive/publish | No reference-breaking delete | FR-13/29 |
| Submissions/revisions | — | C/R submit/revise own, download own | R/grade/correct/reopen/download | Same parent, append-only; no arbitrary grade override | FR-14/15/30 |
| Progress | — | C completion, R own | R report | No manual score/completion editing | FR-09/16 |
| Interest state | — | C/R/U/D own | No individual interest management | Delete scope exact; no ranking | FR-17/18 |
| Starter/recommendations | — | R own, skip own | U starter config only | No automatic signal | FR-19/42 |
| Reports | — | R own dashboard only | R filters; export P1 | Aggregate and authorized report; no public | FR-21/31/32/40 |
| Achievement/advanced visual | — | R derived P1 | R config if enabled | No new table or ranking | FR-38/43 |


## Enforcement order
1. Explicit method route; session cookie and CSRF for writes.
2. Active user/session_version, first-login gate, onboarding where applicable, role.
3. Resolve resource from scoped owner or allowed public chain. For nested resources verify parent match.
4. Validate fields and state under transaction, reject mass assignment.
5. Safe projection and file response; no internal key/password/file path or other child data.

Route-by-route filters listed in ROUTE_MAP. Tests must exercise direct URL and tampered IDs, not just hidden controls.
