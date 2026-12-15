# LearnHub Step 06A — Test plan

All users synthetic. Start with existing Step05 PASS smoke. Baseline DB `learnhub_db` may be used for manual synthetic account test only, never automatic resets. Automated DB integration requires isolated `learnhub_test`, explicit `LEARNHUB_TEST_DB=1`; see setup guide. Do not include password, secret, session ID or real child information in screenshots/logs. Actual result for each below: **not run in CI/MySQL here, pending local verification** unless validation log says otherwise. Record actual/status after execution. Test IDs A=automated prepared; M=manual. The service-level tests do not prove browser behavior.

| ID | Preconditions / data | Steps | Expected | Status |
|---|---|---|---|---|
| AUTH01 A | PHP test harness | Generate random temporary secret; validate names, hash verify | 24 hex chars, unique sample, verified hash | Pending |
| AUTH02–05 A | Test harness | Invalid uppercase username, short password, array confirmation, blank nickname | AccountException | Pending |
| AUTH06 A | Isolated seeded DB | Create random admin/Explorer; duplicate create; password rotation, stale actor, profile, reset/deactivate/reactivate, admin delete denial, Explorer delete | lifecycle/version/hash consistent, target absent | Pending |
| AUTH07 A | Feature harness | GET /login | 200 form | Pending |
| AUTH08–09 A | Guest | GET /explorer and /admin/users | 303 login | Pending |
| AUTH10 A | Guest | GET /logout | 404 (POST only) | Pending |
| AUTH11 A | Guest | POST /login without CSRF | 403, no auth | Pending |
| AUTH-M01 | Server running, known synthetic admin | Open /login, submit valid credentials | First-login change if flag; otherwise /admin | Pending |
| AUTH-M02 | Guest | Wrong password, unknown username, inactive account; test empty input via browser | Same generic failure (HTML input required; backend invalid POST denied); no session | Pending |
| AUTH-M03 | Separate fresh test browser/session, distinct synthetic username | Repeat invalid login until throttled; use UI only | 429 when limit reached, no session; allow refill before later login | Pending |
| AUTH-M04 | Admin temporary password | Try /admin/users before changing; submit mismatched confirmation and too-short password | Redirect password/change; invalid rejected; no rotation | Pending |
| AUTH-M05 | Admin first-login | Correct current password and valid different passphrase; login again | Old password rejected, new accepted; admin dashboard | Pending |
| AUTH-M06 | Active admin | Open /admin/users/new, fill unique lowercase synthetic username/nickname, verify guardian checkbox (simulated), submit | Explorer created, random temporary secret once, no other role | Pending |
| AUTH-M07 | Active admin | Duplicate username, invalid name, unchecked confirmation (browser prevents or backend rejects) | No duplicate/invalid record | Pending |
| AUTH-M08 | Active admin and fixture accounts | Search, status filter, pagination if >15 accounts; open detail, edit username/nickname | Correct DB list, fields persisted; role unchanged; stale update rejected | Pending |
| AUTH-M09 | Guest/Explorer temp | Logout admin (or separate private window), login Explorer | Redirect password/change; direct /explorer/profile blocked until change | Pending |
| AUTH-M10 | First-login Explorer | Wrong current password, wrong confirmation; then valid new passphrase and re-login | Errors, then login works, old password rejected, onboarding shell | Pending |
| AUTH-M11 | Active Explorer | Direct /admin, /admin/users | 403, no admin data | Pending |
| AUTH-M12 | Explorer | Edit own nickname, inspect profile; attempt to visit /explorer/profile/otherId | Own update only, other route 404; no role field | Pending |
| AUTH-M13 | Active Explorer | POST profile with unexpected role/user_id via dedicated local test client using valid CSRF | 422, no changed role or other account | Pending |
| AUTH-M14 | Explorer active | POST logout using button, reopen protected page | 303 login; no old access (back may show browser cached visual only) | Pending |
| AUTH-M15 | Admin and Explorer active in distinct browser/private window | Admin reset Explorer, reload old Explorer session | Reset displays new secret once; old session denied, old password fails; first-login gate again | Pending |
| AUTH-M16 | Admin and active Explorer | Deactivate; try old browser and login | Inactive; history unchanged; both denied | Pending |
| AUTH-M17 | Inactive Explorer | Reactivate via admin; use new secret | Active, new temp required; old session denied; history retained | Pending |
| AUTH-M18 | Synthetic Explorer only | Admin delete with wrong typed username/unchecked confirmation; then correct confirmation | First no effect; then target and associated records removed, cannot login/reactivate | Pending |
| AUTH-M19 | Active admin | Attempt admin target via `/admin/users/{adminId}` with own admin id known from isolated DB; no admin UI action exists | 404; cannot manage any admin (including last active) | Pending |
| AUTH-M20 | Isolated DB/file fixture only | Create fixture submission revisions with file keys in private root; delete account; repeat with invalid/unreadable path | Own files removed, other data unaffected; invalid cleanup leaves deleting for retry; no traversal | Pending (fixture construction deferred until upload step or reviewed SQL fixture) |
| AUTH-M21 | Auth browser | Verify session cookie value changes after login in browser dev tools; inspect attributes without screenshot/value | Session regenerated, HttpOnly, SameSite=Lax, Secure on HTTPS production | Pending |
| AUTH-M22 | Guest and active admin | Submit mutation without CSRF using isolated test client or prepared feature test; try GET reset/delete/logout | 403 POST without token; GET not accepted | Pending |
| AUTH-M23 | Active admin | Inspect rendered list/detail and response source locally; temporary secret appears only on create/reset/reactivate result | No password hashes/secret on normal pages; no plaintext in DB; no log/URL secret | Pending |
| AUTH-M24 | Active Explorer with two sessions | Change password in one session, reload other | Both revoked; login with new password works | Pending |
| AUTH-M25 | Guest with JSON Accept | GET protected route via `curl -i -H 'Accept: application/json' http://127.0.0.1:8080/admin/users` | 401 JSON, no private data | Pending |

## Manual browser walkthrough
1. Run server, open `/login`. Create initial demo admin by CLI if necessary (README_PATCH). First password change and re-login.
2. Create one synthetic Explorer, save temporary secret privately, verify list and edit; use a second browser/private window for Explorer login. Confirm forced password change, redirect to protected shell, profile edit and role denial. Logout and log in again.
3. While Explorer logged in, use admin browser to reset; verify old session invalid. Sign in with new temp, change password; repeat for deactivate/reactivate. Delete only dedicated synthetic account after explicit confirmation. Do not delete active admin or real user.
4. Regression: `php spark learnhub:smoke` must PASS; all 351 catalog rows expected, 73 assets; `php spark migrate:status` unchanged; open `/dev/learnhub` in Safari (Piko v1.4, fonts, three worlds, all three preview layouts). Confirm `/dev/learnhub` unavailable outside development via existing test. `git ls-files -- .env` empty. No DB refresh.

## Coverage limitations
Automated tests cover core validation, service lifecycle, and basic HTTP routes; not all manual scenarios automated (browser cookies, real private-file fixture, throttle concurrency, malicious form fields, multi-browser and CSRF integration). Test framework mocks may affect route/CSRF behavior; actual CI test results needed. The test plan does not mark any unexecuted test as pass. Real upload and learner history fixtures should be added with future features, using isolated DB, never real child data.
