# LearnHub — Step 07–08 frontend integration

Baseline: `fec57c7` (PR #1, authentication and backend). Reference: actual LearnHub UI/UX Design Package v1.4, FRONTEND_HANDOFF.md, DESIGN_SYSTEM.md, preview HTML and content package. No schema, routes, mutation services, filters, dependencies, secrets, or existing image/font assets replaced. No new runtime external requests.

## Implemented production views

- `/`: public landing, three brand worlds, account information and login CTA; no independent registration. Public world cards introduce the product (static marketing copy, not a live catalog).
- `/login`, `/password/change`, `/explorer/profile`, Admin account management: shared production shell; existing forms, guards and secret-handling retained.
- `/explorer`, `/explorer/learn`: dynamic dashboard/hub, continue from last material, optional starter, world enrollment, actual module names/lesson completion and assessment history; `/explorer/onboarding` renders introductory screen, existing POST finishes onboarding.
- `/explorer/lesson/{id}/{stage}`: seven-stage reusable view using server-supplied content. Flashcards: native details and one-card navigation with JS. Matching: selectable left/right cards, unique mapping and reset; submitted to existing matching endpoint, authoritative grading remains server-side. No answer keys embedded by frontend. Quick Check uses real option IDs and visual assets; interest feedback optional; completion via existing POST. Stage navigation remains non-blocking as in backend.
- `/explorer/attempt/{id}`: formal quiz, answer autosave via existing POST redirect with version tokens, result review; `/explorer/assignment/{id}`: original submission form, upload and revision history. Submission fields untouched.
- `/explorer/discovery`: map illustration plus actual preference/feedback cards, delete actions, server-generated recommendation reasons. No grades used for interest.
- `/admin`: live aggregate counts and management links. `/admin/catalog`, `/admin/catalog/{resource}`, editor, submissions, grading and reports use current data and real actions. Generic resource editor retained; select controls for enums, JSON remains editable raw JSON. No fictitious metrics or filters.

## Integration decisions

The approved handoff proposed separate world, progress, starter, assessment and account-info routes. Step 06 implemented a smaller route contract. This patch uses those actual routes; world detail and progress are sections in the hub, account info is a landing section, quiz/results share the attempt route, and starter is inline. No duplicate routes or fake frontend API. New read-only `LearningPageData` shares dashboard/hub data; all business rules and writes remain in existing services. Admin dashboard read-only counts include published world/material rows, not a count of effectively reachable descendants. Local fonts and Bootstrap already installed by Step 05 are reused; no fonts redistributed. Static fallback remains when JavaScript disabled. P1 features (ordering/coding games, achievements, confetti, complex engine) not added.

## Validation scope

- PHP lint all PHP payload files; JS syntax check; Bash syntax check; manifest verification against fetched GitHub blob IDs for replaced files at `fec57c7`.
- Fixture rendering using actual 12 lesson stage JSON with adapted synthetic service data and a minimal PHP view helper shim: 84 stage renders + 14 other page fixtures. This is not CI runtime testing.
- Chromium fixture checks at 1440 and 390 pixels, 12 representative pages at each size; no horizontal document overflow and image load assertions; flashcard flip/next/reset; matching unique reassign/reset/form payload; no-JS fallback. Bootstrap and downloaded font files unavailable in fixture, so actual styling and Safari need local review. Browser network blocked; fixture assets were inlined for the checks, not shipped as inline copies. No real HTTP mutation tested here.
- Existing QA report was generated BEFORE this patch. Re-run QA runner v1.2 after applying, then FrontendRoutesTest. Authenticated dashboard, real browser session, upload/download, publication edge cases, concurrency, Safari and accessibility review still need runtime tests. No claim of 100% feature or visual coverage.

- Installer dry-run and copy tested on an isolated fixture built from 19 exact original GitHub blobs. A fixture-only Git shim supplied the baseline identifier; real Git checked branch/clean tree, and all 26 installed SHA-256 hashes matched. The real baseline check still must pass on MacBook.

## Rollback

Patch requires clean branch and exact baseline, validates all files before writing. If you have not committed and wish to undo, consult README_PATCH.md; do not reset database or delete ignored local files. Keep QA DB separate.
