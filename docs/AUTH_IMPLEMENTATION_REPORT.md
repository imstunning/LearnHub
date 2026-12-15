# LearnHub — Step 06A implementation report

## Audit and source of truth
- Baseline specified by user: `91c4b50`; read selected actual files from GitHub at that ref: composer.json, composer.lock excerpt, Routes, Filters, Security, Session, Cookie, Cache, App, Database, BaseController, CreateLearnHubAccount, CreateUsers, shared head/navigation/layout, README, .gitignore, docs/CHANGELOG. Local Step05 overlay supplied exact migrations and design docs; Piko update and v1.4 assets preserved, not bundled again. This was a targeted audit, not a complete clone or runtime checkout of the repository. Local MacBook working tree state taken from user's brief, not inspected directly. Source rules from PRD §13.1, BR-01/13/18, System Design Route Map, Permission Matrix, Database Design §5 and current users migration.
- Framework 4.7.7 locked, PHP ^8.2, no Shield. User table already contains role_id, username unique, nickname, hash, status active/inactive/deleting, must_change_password, session_version, onboarding timestamps. FileHandler, 7200s session, regenerate every 300s. Existing CSRF cookie mode inactive globally; default debug toolbar and pagecache filters. Only home and dev preview routes. CLI synthetic account creation already hashes passwords, flag first-login. No new library or composer changes.
- UI documentation earlier called first-login destination onboarding; PRD explicitly requires login again after password change. Implemented logout then login then protected onboarding shell (no onboarding writes). Admin UI must never manage admins; user request for role filter is constrained by PRD (list shows only Explorer, status/search available). Reactivation includes reset. Admin account may change own password, not delete/deactivate self or other admins. No self registration or child email/phone. Username admin update allowed with stale guard. Public home remains existing CI welcome (scope). Existing design preview intentionally left unchanged.

## Architecture
Explicit routes (see app/Config/LearnHubAuthRoutes.php), one `lh-account` filter with `guest`, `required` (password/logout only), `explorer`, `admin` modes. It loads current account and checks active + version on every protected request, validates role and first-login. No unrestricted auto routing. For HTML guest redirect 303; JSON Accept returns 401, 403 for denied role/first-login. Protected actions are HTML forms, not JSON APIs; no JSON write endpoint promised. Missing Explorer resource 404. Controller sanitizes generic errors and uses strict POST field allowlists. `AccountModel` handles queries/list pagination; `AccountService` handles transactions, row locks, validation and lifecycle; `AuthService` handles verification, throttler and session. Framework session only carries user ID and version. No plaintext password persisted; password_hash/verify, random 24-character hex temporary passwords via random_bytes. Temporary secret rendered once in no-store response (browser cannot be guaranteed to forget a displayed page; no URL, flash or server-side plaintext). Duplicate create prevented by unique index, concurrent transitions by session_version; edit uses updated_at stale check. PRD minimum 12 characters, bcrypt-compatible max 72 bytes; existing CLI uses min 12 bytes, use 12 characters for demo. Login canonicalizes lowercase; create enforces lowercase ASCII username. Password paste/manager supported. Per IP and IP+username token bucket 30 and 5 per 900s, framework file cache; dummy cache denied. Single-process local testing target; file cache limits not a distributed atomic rate limiter, production requires stronger shared limiter/monitoring.

## Account lifecycle
| Event | DB state | Session effect |
|---|---|---|
| Create Explorer | active, must_change_password=1, version=1, server-set role | None until login |
| Login | active checked, flag dictates destination | Regenerate old ID, store ID/version |
| First login/change | verify old, update hash, flag=0, version++ | Destroy current; all previous versions rejected; re-login |
| Reset active | new hash, flag=1, version++ | Old sessions rejected |
| Deactivate active | inactive, version++ | Login and active sessions rejected; history retained |
| Reactivate inactive | active, new temporary hash, flag=1, version++ | Old sessions rejected |
| Delete Explorer | deleting + version++ committed, then purge | All sessions denied, retry if purge fails |

## Deletion and private files
Offline guardian authorization checkbox and explicit confirmation + username text. Admin only; admin targets not found. Transaction 1 marks deleting; transaction 2 locks target/actor, gathers revision keys, removes private files under `writable/uploads/private`, nulls circular submission pointers and revision self references, deletes revisions/submissions, quiz answers/attempts, challenge attempts, interest events, learning progress, enrollments, user. Content master untouched. File key contract for future upload: relative opaque path components `[A-Za-z0-9_-]`, optional extension on basename; no traversal, symlinks, external paths or directories. Missing file is idempotent when ancestor accessible; invalid or unreadable path fails closed. DB+filesystem cannot be atomic; if partial file cleanup or DB failure, deleting state remains and retry tolerates absent files. No upload feature exists yet; real-file lifecycle and concurrency with future quiz/upload writes need regression tests, with future services locking user and checking active state. No backup or log purge claim; no identifiable audit payload kept in application log. Backup retention/restore and legal/guardian policy pending before real child data.

## Security configuration
- Existing Routes.php appends auth route include; auto route false. Filters.php activates global framework CSRF and new route filter, disables debug toolbar and page cache globally to avoid form/query leakage and authenticated cache. Security.php session token, randomization, regenerate, no redirect on invalid (403). Session.php separate cookie and destroy old ID. Cookie.php Secure in production, existing HttpOnly/SameSite Lax; App.php HTTPS required in production. Existing .env overrides could supersede config; local verify actual settings. Do not expose development server on public network. Dev error pages still framework behavior outside handled controllers; production review required. Form POSTs use csrf_field; no GET mutations. SQL bound/builder, field allowlist, escaped views, no role from payload. No password hash rendered. No external requests or new font assets. References: https://codeigniter.com/user_guide/libraries/security.html ; https://codeigniter4.github.io/userguide/libraries/throttler.html ; https://codeigniter.com/user_guide/incoming/filters.html .

## Routes (GET/POST unless specified)
| Route names | URI | Gate |
|---|---|---|
| login.form, login.submit | /login | guest |
| logout | /logout POST | required |
| password.form, password.change | /password/change | required |
| dashboard | /explorer GET | explorer |
| onboarding | /explorer/onboarding GET | explorer |
| profile, profile.update | /explorer/profile | explorer |
| admin.dashboard | /admin GET | admin |
| users.index, users.store | /admin/users | admin |
| users.create | /admin/users/new GET | admin |
| users.show, users.update | /admin/users/{id} | admin |
| users.reset/deactivate/reactivate/delete | /admin/users/{id}/{action} POST | admin |
All writes CSRF. Existing home and dev preview preserved. No onboarding save yet, no backend learning content. Filters use direct role-specific modes rather than separate overlapping active/role/first-login filters. Numeric PK paths, no dynamic role switching, no other-account Explorer route.

## Database and design
0 additional migrations, 22 application tables retained, 23 baseline migration files untouched, no reseed. Existing `roles` + `users` + runtime dependencies sufficient. Schema/ERD/data dictionary unchanged. New shared `lh_account` layout reuses existing head, footer, flash message partial, CSS, Bootstrap, fonts and Piko. Account list/form and temporary protected shells, not production dashboard. No localStorage authentication.

## Verification and limits
PHP syntax, shell syntax, standalone validation checks and simulated patch merge are performed separately; see validation log shipped in patch. No framework/vendor or MySQL available in this container; no actual CI route request, database transaction, browser login, or PHPUnit execution verified here. Prepared automated tests and manual matrix; runtime status **pending**. Do not deploy or merge until local tests pass. In particular test CSRF with session rotation, stale sessions across browsers, rate limit behavior, deletion with fixture file and dependent rows, and actual redirect behavior. Auth lifecycle and private file cleanup code are implemented but not verified with MySQL. No Step 06B features, no GitHub writes.
