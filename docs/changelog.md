---
title: "Changelog"
description: All notable changes to this project.
---

<!-- Generated from CHANGELOG.md by bin/docs-site.php. Edit CHANGELOG.md, not this file. -->

# Changelog

## Unreleased

- Docs: code blocks on the docs pages are syntax highlighted at build time by Squire's docs builder (phiki/phiki in require-dev, TextMate grammars), with no JavaScript, in WayneUI's colors at 4.5:1 or better in light and dark; untagged blocks and other languages stay plain. The one untagged block that was plainly a shell command is now tagged, so it colors too; sample output stays untagged.
- Docs: git.wayne.edu's GitLab version is now 19.6.3 (was 19.5.1); the patch routine is still unpublished (E-12)
- Changed: Docs pages link the docs kit's css and js with a content token, so a deploy is seen at once instead of after the cache expires.
- Docs: the README carries the stack's parts table, generated from ADVISOR's parts list between `stack-parts` markers, so it matches every other README in the stack. `composer stack-parts` rewrites it (with ADVISOR cloned beside this repo), and the new `stack-parts` CI job installs ADVISOR 1.0.3 (pinned; the pin moves with each ADVISOR release) and fails when the table drifts.
- Site: `assets/stack-env.js` knows PEREGRINE, so a pre-production page links PEREGRINE's pre-production site and a dev page links its local `site/` folder. Until now the falcon flew every preview straight to production.
- Changed: PEREGRINE is out (0.1.0), so it joins the cast as a full member: its README cast tile links to its repository on git.wayne.edu (it was a bare image, so it could not be clicked), and the front page's authorities list links its name to peregrine.apps.wayne.edu with its role and release instead of "In development, no release yet."
- Changed: PEREGRINE's cast mark is now the rounded tile rendered from its traced app icon (`site/assets/marks/peregrine.png`, and the README cast tile where there is one), so it sits in the cast like its neighbors instead of as a square. Same falcon, better posture.
- Changed: Squire kit 0.13.1, fallback base on PHP 8.6.
- Changed: CI pins Preflight 0.15.0 (every component and the a11y checker copy); the php-test matrix now includes PHP 8.6.
- Changed: PEREGRINE joins the cast lists (in development, no release or site yet).

## 0.1.15 (2026-12-09)

- Changed: the policy now lists PHP 8.6 as supported by Laravel 13 (Laravel 13.44 and later; `requires.php.max` is 8.6), and the front page's inspector copy follows. The docs' Docker test examples run on PHP 8.6. Laravel 12, CakePHP 4 and 5 and Slim 4 are unchanged (Slim 4 and Psalm 6 still do not support 8.6).
- Changed: CI pins Preflight 0.14.0 (every component and the a11y checker copy); its composer-audit lock check is on by default.
- Changed: CI pins Preflight 0.13.2 (every component and the a11y checker copy); the a11y image, the local a11y scripts and the Playwright pins move to 1.65.2.
- Docs: CONTRIBUTING (docs/contributing.md) and MAINTAINING say to run the front page locally with `parity up` inside `deploy/`, whose `parity.json` is committed, instead of `parity init --from-squire`, which stops since Squire 0.12.0 removed its parity kit.
- Fixed: the check-only refresh-patches job no longer runs on the nightly full schedule (PREFLIGHT_TIER=full), so upstream patch drift stops failing the nightly; it still runs on the fast-tier check-only schedules.
- Changed: CI pins Preflight 0.13.1: the a11y component's image moves to Playwright v1.65.1-noble and its @axe-core/playwright default to 4.14.1 (axe-core stays 4.14.1); the local gate follows, `scripts/a11y.sh` and `scripts/a11y.ps1` name the new image, and `tools/a11y/package.json` pins @axe-core/playwright 4.14.1 and playwright 1.65.1.
- Fixed: `scripts/a11y.sh` and `scripts/a11y.ps1` named axe-core 4.14.0 in their checker config, while the pinned Preflight 0.13.0 template defaults `axe_core_version` to 4.14.1 and `tools/a11y/package.json` installs 4.14.1, so a local a11y run refused itself; they now name 4.14.1, and `A11yCheckerPinTest` holds both scripts to the pin.
- Fixed: the policy bot read GitLab's answers as objects and lost the issue list, so it opened a new alert issue on every run.
- Fixed: the policy robot regenerates the docs site and the agent-ready twins (site/index.md, site/llms-full.txt) after Table 2-1, so a refresh that changes a version passes its own gate instead of going to a merge request.
- Changed: the Composer minimum (`tools.composer.minimum`) is now 2.11.0, the oldest line upstream still supports (2.8 reached end of life on 2025-11-13, 2.10 on 2026-10-29), so PROCTOR's `composer-version` check fails a Composer below 2.11 and the policy robot can commit its refresh again.
- Changed: CI follows D-176 and pins Preflight 0.13.0 (axe-core 4.14.1 in the a11y checker copy). A push runs the fast tier (composer ci, the audits, PROCTOR, secret detection, the WayneUI copies check); the full tier (PHP matrix and advisory PHP, browser a11y, the MySQL 8.4 probe) runs nightly, on tags and on manual runs. The robot schedules run the fast tier. Branch pipelines only, so an open MR no longer doubles a push, and a new commit cancels the pipeline it replaces.
- Added: `bin/front-tally.php` (`composer site:tally` writes, `site:tally-check` is wired into `composer ci`) writes the front page's counts from `BEST_PRACTICES.md`, the record: the practice count in the meta description, the title-page tally, the contents heading, the "All N are in that file" line, each contents row's clause range and stamp bar, and the errata's backlog count. A chapter with no contents row gets one, linked to its heading. Practice 62 (section 12) made the front page say 61 practices and eleven chapters with Documented at 18; it now says 62, twelve and 19, and lists section 12 in the contents. `tests/FrontTallyTest.php` runs the script against throwaway roots; `FrontPageTallyTest` still holds the stamp on each reprinted clause.
- Added: practice 62 and section 12 ("Deprecation and removal") in BEST_PRACTICES.md, and a "Deprecations" section in `handbook/dependencies.md`, for the D-174 deprecation window: a removal of a stack package's API ships no sooner than 4 weeks after the release that announced the deprecation (packages below 1.0) or in the next major (1.0 and later); the announcement is an entry in CREED's policy `deprecations`, recorded before or with the announcing release; PROCTOR's `deprecations` check warns, and never fails, while an app's `composer.lock` still holds the package (the check ships in a later PROCTOR release).
- Docs: the reader API page and the README list `deprecations()` and `deprecationWindowDays()` (the D-174 deprecation window), which `ReferenceDocsTest` requires.
- Docs: the databases chapter no longer states which MySQL version Citadel's shared server runs.
- Handbook: the stack's Prometheus server runs, so the final store can be picked (sqlite stays interim until then).
- Changed: `deploy/` requires PROCTOR `^0.18` (was `^0.16`, which does not allow 0.18); 0.18.0 adds the update notice, the fake-driver check and the app-env warning (D-133).
- Added: `bin/front-mentions.php` (`composer site:mentions` rewrites it, `site:mentions-check` is wired into `composer ci`) holds the front page's stack-project version mentions ("since PROCTOR 0.10.0", "HELMET 1.0.0 sends no header", "On Packagist, 0.1.12") to `site/version-mentions.txt`. A mention is a three-part version whose own line names a stack project before it (the nearest name wins, so "six Preflight components to the 0.9.0 tag" reads as Preflight); when the line names nothing, the tool looks up to eight lines back and stops at a line carrying its own version, so GitLab's 19.5.1 in the errata is never read as HELMET's. Two-part versions, names inside paths or filenames (waynestate/creed, .squire/) and docker tags behind a colon are not mentions; Table 2-1 stays with `site:versions-check`. `tests/FrontPageMentionsTest.php` runs the script against the committed page and throwaway roots.
- Added: `FrontPageInspectorTest` holds Table 2-1's Latest patch cells to `policy/policy.json` in both `site/index.html` and its Markdown twin `site/index.md`: every rendered row whose policy line carries a `latest_patch` must print it, and a row without one must print n/a; the failure names the component, what the cell says and what the policy says. `composer site:versions-check` already held the HTML table, but nothing held the twin, so a policy refresh could leave the Markdown copy printing last month's patch.
- Changed: CI pins Preflight 0.12.0 (components and the a11y checker copy). The php-test component now also runs an advisory PHP 8.6 job that may fail and never gates the pipeline.
- Docs: SECURITY.md says how to report a vulnerability privately.
- Docs: four hand-written lines said `images.docker` is filled for PHP 8.3 to 8.5; the policy fills 8.3 to 8.6 (BEST_PRACTICES.md, docs/reference/policy-format.md, OPEN_QUESTIONS.md).
- Docs: current pages no longer name the stack's internal GitLab host.
- Fixed: right after the framework fit deploy, `/php` on production said "tested lines not read" in every framework row and showed "?" for Laravel on 8.3 to 8.5, though the feed was right (`announced_ok` true, `framework_tests.ok` true, Laravel 8.5 `supported`, 13 and 12 on 8.6 `allowed`). The page is never cached, but the front controller cached scripts for an hour, so a browser that had opened `/php` before the deploy ran the old script on the new feed. `deploy/public/index.php` now serves scripts, styles and data with `Cache-Control: no-cache` and an ETag (a 304 when unchanged); images and fonts keep an hour. `tests/DeployLayoutTest.php` runs the front controller on the deployed layout and holds that, the test data path (`Feed::defaultTestsFile()`) and every asset `/php` links. When a source cannot be used, the fit names it under the table with its reason in plain words; the feed adds `framework_tests.reason`. The same hour-long script cache is in Squire's static and raw templates and every stack site's copy.
- Removed: Squire's parity kit files (D-095). Parity runs the app locally: `parity up` in `deploy/`; `deploy/parity.json` is committed.
- Changed: `/php`'s framework fit is green only where the framework announced the PHP line AND our own test passed on it. Laravel's announcement is the Support Policy table in laravel/docs' `releases.md`, read on each feed refresh from the branch of the newest Laravel major Packagist knows (config in `Feed::ANNOUNCED`); our test is `data/framework-php-tests.json`, read from the deployed tree. Each cell is **Supported** (announced and passed), **Announced, not passed our test yet** (missing, failed or refused, the title says which), **Allowed by Composer, support not announced**, **Unknown** (Composer allows it; no announcement a server can read: CakePHP and Slim always, and Laravel whenever its table fails to read or parse or lacks the major, never a stale green and never red) or **Not allowed**. Every cell's title gives our test's result. The feed carries `announced`, `announced_lines`, `announced_source`, `announced_link`, `announced_fetched_at`, `announced_ok`, `announced_reason`, `our_test` and the new `fit` per major, and `framework_tests` for the document. Laravel 13 and 12 on 8.6 now read Allowed, CakePHP 5 on 8.6 Unknown.
- Removed: the frameworks' GitHub Actions CI matrices as a source of `tested` (`Feed::WORKFLOWS`, `Parse::workflowPhp`, `frameworks[].tested`, `tested_lines`, `tested_source` and the row's CI link). A CI matrix is not an announcement: it made CakePHP 5 on 8.6 green.
- Added: our own framework x PHP test matrix. `scripts/framework-matrix.ps1` (Windows) and `scripts/framework-matrix.sh` (Linux, macOS) create the official skeleton of Laravel 13 and 12, CakePHP 5 and 4, and Slim 4 and 3 at each major's newest release on every PHP line from 8.0 to 8.6 its `require.php` allows (Packagist p2), in a fresh container per cell on the official `php:<line>-cli` image pinned by digest, without `--ignore-platform-reqs`; run the skeleton's own tests with every deprecation shown; serve it and GET `/`; and record `pass`, `pass-deprecations`, `fail` (with the step and first error) or `refused`, with the PHP patch, framework and skeleton versions and the first three distinct deprecations. Results in `data/framework-php-tests.json`, the table in the new docs page "Our framework tests". The majors are config in `tools/FrameworkMatrix/frameworks.json`; the commands are `bin/framework-matrix.php` (plan, report) and `bin/framework-matrix-cell.php` (one cell, PHP 8.0 and up).

- Added: a live PHP lifecycle page at `/php` (`site/php/index.html`, in the main menu as PHP). It shows the newest PHP version (with a New mark for a branch shipped in the last 30 days), the latest patch of every supported branch, the next release php.net has announced or php-src has tagged, a support timeline from the recent EOL branches to the newest (a table underneath), which PHP lines the newest Laravel, CakePHP and Slim majors allow from their `require.php`, and how fresh each source is. `deploy/public/php-feed.php` reads php.net (supported versions, releases, news feed), php-src tags, the php.net wiki timetables, endoflife.date and Packagist, merges them (`deploy/lib/PhpLifecycle`) and caches the result for ten minutes, serving the last good answer marked stale when a source fails; nothing is typed in by hand. When the feed cannot answer, the page reads endoflife.date and php-src tags from the browser and says so, so the front controller's CSP now allows those two hosts in `connect-src`. The page polls every ten minutes. Merge rules are tested on frozen feeds from 2026-11-19 (`tests/PhpLifecycle*Test.php`). The handbook's versions chapter links it.
- Changed: the phone menu sets four links over three, to make room for PHP.
- Added: `/php` says what is still to come instead of "Nothing announced or tagged": one row for the line php-src master is building (8.7, "next in development", PHP's yearly feature release: a minor by numbering, with deprecations and breaking changes) and one for the next major (9.0), each "No timeline released yet." with what the page watches and when it last checked. No dates are estimated. The feed reads php-src master's `main/php_version.h` as a new source and emits these as `no-timeline` entries; a wiki timetable page, an alpha tag or a php.net notice replaces them by itself.
- Added: release timelines on `/php` (section 2A.5, reached from the Next card): every release from its first alpha to its last security fix. The milestones come from the php.net wiki timetables, found through the wiki's `todo` index (never by guessing page names), skipped steps included, with their Announce links; GA and the end of active and security support are php.net's dates. Past patches come from php.net and php-src tags; a future patch day shows only when php.net announced it. Releases past end of life fold under "Older releases". The wiki is read one page a second at most; a closed release's timetable is read once and kept. The feed's new `timelines` key carries it all, and the sources cite PHP's release cycle policy without computing dates from it.
- Added: CakePHP and Slim rows in `/php`'s framework fit sit under a "Legacy: being phased out" band with the note "Don't start new apps on CakePHP or Slim. New apps use raw PHP or Laravel." (D-124) and a link to Booster's framework hops guide. The fit itself is unchanged. The label is in the feed (`frameworks[].lifecycle`), not in `policy/policy.json`, whose schema allows no extra component fields.
- Changed: `/php`'s framework fit says what each framework tests, not just what Composer allows. A `require.php` like `^8.3` allows every PHP line to come, so the page said Laravel 13 fit PHP 8.6 when Laravel's CI does not run 8.6. Each cell is now **Tested** (allowed, and the major's own GitHub Actions workflow runs the line), **Allowed, not tested yet** (Composer would install it; the framework does not test it yet; a dashed ring, never the fit color) or **No**. The feed reads each framework major's workflow on its branch (`13.x`, `5.x`, `3.x`; repository and file are config in `Feed::WORKFLOWS`) from raw.githubusercontent.com, counting matrix lists, `include:` entries and whole-line `exclude:` entries, and adds `frameworks[].tested`, `tested_lines`, `tested_source` and `fit`; `allows` is unchanged. A workflow it cannot read leaves `tested` null and the row says "tested lines not read" instead of claiming Tested. A key under the table and screen reader text name every state, so color is never the only cue.

## 0.1.14 (2026-11-19)

- Changed: the PHP 8.6 line now carries its `latest_patch` (8.6.0, from php.net active.php, filled by `bin/refresh-patches.php`) and its Docker image, `images.docker` `php:8.6-cli-trixie`, set by hand as the other lines are, so Sourdough and WELD bakes can target 8.6. The official 8.6 image is ZTS and ships without PECL extensions or mbstring: a consumer adds what it needs. No `minimum_patch` yet: 8.6.0 is the first release.

## 0.1.13 (2026-11-19)

- Changed: policy refresh: PHP 8.6 and the 2026-11-19 security patches (the policy robot added the 8.6 line from php.net states.php; latest patches 8.5.13, 8.4.28, 8.3.37 and 8.2.36; Laravel latest patches 12.73.0 and 13.43.0). The front page's inspector copy of the dates gained 8.6.
- Added: the handbook's "Frameworks" section in `handbook/code.md`: new apps SHOULD be raw PHP or Laravel; CakePHP and Slim apps are legacy, still supported and upgraded by Booster, and the rule is advice only, never a failing check.

## 0.1.12 (2026-11-19)

- Changed: the policy robot rewrites the front page's Table 2-1 (`site/index.html`) from the policy it just wrote before staging the refresh, and `composer ci` runs `site:versions-check` so a stale table fails the gate.
- Added: `cakephp` (4, 5) and `slim` (4) policy components, refreshed from endoflife.date and Packagist, so Booster's CakePHP and Slim hops target CakePHP 5 and Slim 4 by default.
- Added: `composer site:versions` writes the front page's Table 2-1 dates and latest patches from policy.json; `site:versions-check` reports a stale table.
- Added: the handbook chapter "Oracle, Banner and people" (`handbook/oracle-and-people.md`): reads through TELLER's named queries with bound values, a read-only transaction and a row cap; no Oracle credentials or Instant Client in the repo (PROCTOR check `instant-client-committed`); person lookups through Rolodex (confidentiality flag, granted profiles, POST-only searches, synthetic fixtures); LDAP that demands TLS and escapes filter values.
- Changed: the gap list marks items 1, 16 and 19 Done, and practice 34 names the check: PROCTOR 0.16.1 warns on a missing `* text=auto eol=lf` line (`proctor/gitattributes-eol/no-default`) and on a runtime below its line's `minimum_patch` (`proctor/unpatched/below-minimum`). Content only.
- Changed: the dev dependency Pinstripe is `^0.4` (was `^0.3`, which does not allow 0.4.0); 0.4.0 adds two opt-in Rector presets and changes no rule this repo uses.
- Changed: the deploy kit is Squire 0.11.1 (was 0.10.7): the release script fetches PROCTOR when `--no-dev` left it out and installs the frontend from a `yarn.lock`, the HAProxy pin is current, the fallback base follows the app's PHP line, and the parity scripts carry the deprecation note.
- Changed: CI pins Preflight 0.9.0 (components and the a11y checker copy).
- Changed: `deploy/` requires PROCTOR `^0.16`, whose `ci-pipelines` check no longer asks for a GitHub workflow (D-069); `^0.15` failed the `wayneui-copies` job.
- Added: PHP `minimum_patch` floors: 8.1.20, 8.2.13, 8.3.31, 8.4.21 and 8.5.6, the lowest patch each Citadel image ships, so PROCTOR can flag an older runtime without failing an app for Citadel's choice (E-9).
- Removed: the GitHub Actions workflow; CI runs on git.wayne.edu only (the GitHub copy is a mirror).
- Added: `bin/export.php` now ships in the Composer dist (the rest of `bin/` stays maintainer-only), so a consumer runs `php vendor/waynestate/creed/bin/export.php --check ...`; held by `tests/DistPackagingTest.php`.
- Changed: the AI and LLM handbook chapter allows personal data in a prompt when it goes to WarriorGPT only and is the minimum the task needs, and bans it at any outside model provider (D-102). It replaces the blanket ban; the logging rules are unchanged.
- Docs: the proof page's test count is current again (386 tests in 37 files on 2026-11-11, up from 376 in 35).
- Added: the databases chapter's "Moving to 8.4" section is proven on a real MySQL 8.4.13. Each probe now records the answer 8.4 gives as well, `scripts/mysql56-probe.sh 8.4` (`-Server 8.4` in PowerShell) and the new `mysql84-probe` CI job (Preflight's `mysql56-migrate` component with the multi-arch `mysql:8.4.13` pin, no amd64 tag) judge each probe against it, and `Mysql56ProbesTest` holds that every statement 5.6 accepts, 8.4 accepts too, except a row that breaks a CHECK constraint (an avoided pattern). All 32 agreed on both servers. The section now says what the move changes: the avoided patterns work except `vector` columns and joined deletes with an order or a limit, CHECK constraints start refusing rows and DESC indexes are built descending, a `date` column's `useCurrent()` gets its `(CURDATE())` default (new probe `date-current-expression`), and large prefixes are always on. The `invisible-column` probe gained a visible column (8.4 refuses a table with none) and `check-constraint-ignored` now judges the insert itself.
- Docs: every sentence that states CREED's Preflight pin matches `.gitlab-ci.yml` again (the front page's §3.6 said four components at 0.5.0, the accessibility chapter said 0.5.0, BEST_PRACTICES said four components), and the new `PreflightPinMentionsTest` fails CI when a present-tense pin statement ("pins its five Preflight components to the 0.8.0 tag", "the pin is", "pinned to Preflight") names another tag or another count; history mentions such as "since 0.2.0" are left alone. Practice 23 (pin CI components) is `Checked`: PROCTOR 0.12.0's `preflight-pinned` warns on any unpinned component, not only Preflight's, so the front page's tally reads 7 Enforced, 20 Checked, 12 Partially, 18 Documented and 4 Not yet.
- Added: the databases chapter's MySQL 5.6 claims are proven on a real MySQL 5.6.51. `bin/mysql56-probe.php` runs 31 probes, each the SQL Laravel 13 sends (or the raw statement the chapter prescribes), in the session Laravel opens, and prints `[OK]` or `[FAIL]` per claim; `scripts/mysql56-probe.sh` and `.ps1` start the server in Docker, and CI runs them in a new `mysql56-probe` job on Preflight 0.8.0's `mysql56-migrate` component (main and tags, amd64 runner). `tests/Mysql56ProbesTest.php` keeps the chapter's citations and the probe list level. Every "not yet confirmed on a 5.6 server" is gone, and the chapter is more exact: column introspection (`hasColumn`, `getColumns`) fails outright on 5.6, `renameColumn` fails because it reads the column first, DESC indexes and CHECK constraints are accepted and silently ignored, Laravel drops `useCurrent()` from a `date` column on 5.6, and `ROW_FORMAT=DYNAMIC` in the engine setting falls back to COMPACT on a stock server.
- CI pins Preflight 0.8.0.
- Site: the front page's "Inspect a version" form answers from a copy of the policy dates in `site/assets/creed.js`; `FrontPageInspectorTest` now fails CI when that copy and `policy.json` disagree, and prints the lines to paste. The copy matches today.

- Docs: BEST_PRACTICES, MAINTAINING, the contributing page and the proof page no longer say the `proctor` job is allowed to fail (it blocks since 0.1.10), and the CI lists name the `a11y` component that checks every page in `site/`.

- Site: the front page's certificate gains a "Runs on" row for a Laravel line: the PHP range and database floor from the reader's `requires()`, and which of those PHP lines still pass on the chosen day. `FrontPageInspectorTest` holds that copy to `policy.json` too. The grace period in the finding now reads from the policy instead of a written 90.

- Docs: `OPEN_QUESTIONS.md` lists what CREED does not know before 1.0 (the minimum patch floors, a fix window per advisory severity, the override cap, the Title II dates, git.wayne.edu's patch routine, PHP image targets, the MySQL 5.6 timeline, the deploy gate in Citadel's release hook, a CSP report endpoint), with what ships meanwhile and who can answer. The front page's errata slip gains rows E-9 to E-15 and links the file, and `OpenQuestionsTest` keeps the two level.

- Added: an optional `rules.fix_within_days` (days to ship a fix per advisory severity: critical, high, medium, low) in the schema, read by `Policy::fixWithinDays()`; the bundled policy sets no value yet, so nothing changes for a reader (backlog item 20).
- Docs: the reference pages catch up with the code. The README and the Reader API page list `minimumPatch()`, `requires()`, `phpRange()`, `abandonedPackages()`, `overrideMaxDays()`, `overrideSelfApproval()` and `gateStage()`; the policy format page lists all six `rules` (it said three) and documents the `gate` and `sessions` blocks. A new `ReferenceDocsTest` fails CI when a public reader method or a schema property in `rules`, `gate` or `sessions` has no line on those pages.

## 0.1.11 (2026-11-10)

- Docs: the databases rule "run migrations in CI against a real 5.6" is held: Preflight 0.6.0's `mysql56-migrate` component runs them on MySQL 5.6.51, and PROCTOR 0.15.0's `mysql56-ci` warns when an app with migrations has no such job (D-078).
- Changed: handbook rules phrased as plain imperatives now use an RFC 2119 capital and carry a check, "Held by:" or "No check exists yet" tag (item 13 done).
- Docs: the auth handbook's gateway rule names both lifetimes: Drawbridge issues 60 second assertions by default and SESAME refuses any over `gateway.max_lifetime` (300 unless set), instead of a flat "60 seconds or less".
- Changed: the deploy layer requires PROCTOR ^0.15 (locked 0.15.0, was ^0.12): 0.13 checks the release cooldown against the CREED policy and 0.14 adds `script-pair`; 0.15 adds `mysql56-ci`; all of these only warn, nothing breaks.
- Docs: the every-OS rule (practice 34, backlog item 16, handbook `every-os.md`, front page §6.5) names PROCTOR 0.14.0's `script-pair`, which warns when a script in `scripts/` has no `.ps1` or `.sh` twin; practice 34 stays `Partially` until a check asks for the whole `* text=auto eol=lf` line.
- Docs: practice 40 (release cooldown) is `Checked`: PROCTOR 0.13.0 reads the period and exemptions from `policy.json` and warns when an app's period is shorter; the front page tally and stamps are recounted, and backlog items 17 and 22 name what holds them today.
- Changed: the GitHub workflow calls Preflight 0.5.0's reusable workflow (pinned to its release commit), the same release as the GitLab pipeline; it was on 0.1.4 because GitHub's copy of Preflight had no later tag.
- Changed: the deploy layer requires PROCTOR ^0.12 (locked 0.12.0, was ^0.11): two new warning-only checks, nothing breaks.

## 0.1.10 (2026-11-10)

- Added: `Policy::toolCooldownPeriod()` and `Policy::toolCooldownIgnore()` read a tool's release cooldown (`tools.<tool>.cooldown`), so PROCTOR can take the period from the policy.
- Added: `policy.json` names the Composer release cooldown (`tools.composer.cooldown`: `3 days`, ignoring `waynestate/*`), the period Sourdough's shapes already set; the schema allows an optional `cooldown` on any tool. Practice 40 says so and stays `Partially` until PROCTOR reads the period from the policy.
- Docs: practice 40 and the handbook's dependency rules name PROCTOR's new `composer-cooldown` warning (no cooldown, or blocking turned off), and practice 18 and the lock rule name `lock-tracked` (git does not track the lock); both are on PROCTOR main for its next release. Practice 40 stays `Partially`.
- Docs: practice 40's Composer cooldown is `Partially` held (Sourdough's shapes set 3 days and exempt `waynestate/*`, so a fresh app installs right after a stack release); the handbook's dependency rule says the same. The PROCTOR warning is still planned.
- Docs: BEST_PRACTICES and the handbook name the PROCTOR release that ships each check (0.7.0 to 0.11.0) instead of "PROCTOR main" or "its next release"; the any-component `preflight-pinned` change stays marked unreleased.
- Site: the front page's stale facts are current (four Preflight components at 0.5.0; PROCTOR's `laravel-eol`, `node-eol` and `app-key` since 0.7.0, `repo-url-credentials` since 0.2.0, `gitattributes-eol` since 0.11.0).
- Docs: five handbook lines now match the code: Pint's preset comes from a root `pint.json` or `--config`, PHPStan infers `phpVersion` from composer.json, the Vue preset is `flat/recommended-error`, only the Inertia starter is TypeScript, and the Citadel release-hook gate is written as pending.
- Docs: the handbook writes the severity word map between Composer and npm (`medium` is npm's `moderate`), and backlog item 23 is done (Preflight 0.5.0's `npm-audit` applies the map).
- Docs: BEST_PRACTICES item 17 is done on PROCTOR main: `preflight-pinned` now warns on any unpinned CI component, not only Preflight's; the handbook's pinning and LF rules name their PROCTOR checks.
- Docs: 23 handbook rules that were written as plain statements now say MUST or SHOULD and name what holds them (a PROCTOR check, a named component, or "No check exists yet"), so the handbook lint covers them too.
- Changed: the deploy kit is Squire 0.10.7 (was 0.10.6): it ships a `.gitattributes` that pins line endings, so the deploy layer clears PROCTOR's line-ending warnings.
- Docs: BEST_PRACTICES says Preflight's `secret-detection` and `a11y` components arrived in 0.2.0 and the pin is 0.5.0, and that git.wayne.edu is the home of every repo (the old server keeps only the container registry).
- Changed: the PROCTOR job on the deploy layer blocks; it was allowed to fail, but PROCTOR passes deploy/ (its notes are warnings, which never fail the job).
- Changed: the docs, agent-ready and deploy kits are Squire 0.10.6 (was 0.10.5): the docs builder and agent-ready generator see every file on Docker Desktop mounts.
- Site: `assets/stack-env.js` knows Parity, so a pre-production page links Parity's pre-production site and a dev page links its local `site/` folder. Until now Parity, of all parts, was the one link that ignored its environment.
- Site: Parity is out; the party list links its site.
- Deploy kit refreshed to Squire 0.10.5

## 0.1.9 (2026-11-09)

- Docs: Parity joins the party. The README cast and the front page's "Authorities having jurisdiction" list Parity, the stack's new tool that runs Citadel on your computer (its PHP image, its proxy and MySQL 5.6), next to Squire, with its spirit-level mark; it holds §6.5, since it is one program for Windows, macOS and Linux and its `check` flags Windows line endings in the files Citadel runs. 0.1.0 is coming and it has no site yet, so its row links nowhere. Creed Bratton has claimed for years that his laptop is Citadel's twin; now somebody can check.
- Changed: refreshed version mentions. The code handbook says the TLS-off bans (`pinstripe.banned.curlVerifyOff`, `streamVerifyOff`, `verifyFalse`) and the joined SQL ban (`pinstripe.banned.joinedSql`) are built in Pinstripe 0.3.0 (they said Planned), and its enforcement and accessibility pages name Preflight 0.5.0. BEST_PRACTICES names Preflight 0.5.0 (CREED's four pinned components, the `a11y` and `secret-detection` components, and the new `npm-audit` component, which no stack repo includes yet) and Composer 2.11.1 as the stable release the stack pins; the cooldown is still unset. The dev tools require Pinstripe ^0.3 (lock 0.3.0, was ^0.1.4 at 0.1.4), which brings the banned calls to CREED's own code: the one `eval()`, in `tests/ReadmeTest.php`, which evaluates the README's own expected values, carries a reasoned `pinstripe.banned.eval` ignore. Unlike anything on Creed Bratton's job application, every date here now checks out.
- Changed: CI's own jobs, the README, MAINTAINING, the docs and the front page's Docker commands run Composer 2.11.1, pinned by its multi-arch digest (was 2.10.3, which Squire calls unmaintained); 2.11.1 fixes GHSA-c968-33g3-wh7p and GHSA-fm2w-xgf2-f9fh. The GitHub refresh job asks setup-php for 2.11.1.
- Changed: the deploy kit is Squire 0.10.2 (was 0.10.0): `.squire/php.ini` sets SameSite=Lax session cookies, the Dockerfiles name every image in full, and the fallback base takes Composer 2.11.1 from a `COMPOSER_IMAGE` stage; `squire init --check` passes.
- Changed: the front page deploy layer requires HELMET ^1.3 (lock 1.3.0, was ^1.0 at 1.0.1) and PROCTOR ^0.11 (lock 0.11.0, was ^0.8 at 0.8.0), and the dev tools require Pinstripe ^0.1.4 (lock 0.1.4, was 0.1.0), which no longer pulls in `composer/semver`.
- Docs: the every-OS rule (practice 34, backlog item 16, handbook `every-os.md`, front page §6.5) names PROCTOR main's `gitattributes-eol`, which ships in PROCTOR's next release and warns when `.gitattributes` leaves shell scripts, `.conf` files or Dockerfiles off LF and on a CRLF Dockerfile or `.conf` under `deploy/` or `.squire/`; practice 34 stays Partially (nothing checks the `.ps1` and `.sh` pair). The secrets chapter's error-page rule is now "Held by: HELMET" (the opt-in 500 handler, `helmet_client_error()` and the Laravel 4xx pages behind `HELMET_ERROR_PAGES`, on HELMET main) instead of "No check exists yet", and practice 26, the secrets chapter and front page §4.3 say `app-debug` shipped in PROCTOR 0.10.0. No CREED row covered the Entra client secret expiry Drawbridge now reminds about, so none changed. The tally is unchanged.
- Fixed: `bin/validate-policy.php` names the line when a policy line carries neither `security_until` nor `"current": true`, or carries both, and says how to fix it. The schema already refused such a line, but its message ("The properties must match schema") named nothing. An undated line would make `Policy::supported()` and `oldestSupported()` throw for the whole component in PROCTOR and ADVISOR, so CI now stops it with a message that names the component and version; the reader is unchanged.
- Docs: BEST_PRACTICES catches up with PROCTOR 0.10.0 (mysql-minimum, app-debug, lock-committed, preflight-pinned), Pinstripe 0.3.0's joined-SQL ban, Sourdough's npm audit step, the GitLab tier (19.5.1 CE) and Composer 2.11's cooldown. Practice 56 (validate input) is now Checked, so the front page's tally reads 18 Checked and 18 Documented and chapter 11's bar follows.
- Changed: four handbook rules name the PROCTOR 0.10.0 check that reports them instead of "No check exists yet": `csp-unsafe-inline` and `display-errors` (runtime and headers), `directory-listing` and `robots-txt` (production). The robots.txt rule says an app that wants crawling writes `Allow: /` for `User-agent: *`.
- Changed: the deploy kit is Squire 0.10.0 (was 0.7.1): release.sh keeps Composer and npm download caches in the app folder and the gate takes SQUIRE_PHP_RUNTIME; the compose file, health.php and .env.squire.example follow the template, and the portable image files are added.

## 0.1.8 (2026-11-09)

- Fixed: scripts/a11y.ps1 works on a Windows checkout with CRLF line endings; it strips the carriage returns from the shell command it hands to Docker, which sh rejected with a syntax error.
- Docs: the front page and docs pages follow the reader's dark mode: the front page and the handbook pages now read after hours like the docs already did, with warm graphite stock, cream type, the green ink thinned to a pale tint and gold foil for focus, while the green cloth (spine, cover, tabs, the ink button, colophon) stays put. Every text pair meets WCAG AA, the browser bar color and form controls follow the scheme, printing stays ink on white, and with motion allowed a lamp glint runs across the cover's foil once it is struck. The docs theme now says it shares those values with the front page.
- Docs: the front page's Table 2-1 carries the policy's Laravel patches (12.71.0 and 13.40.0, checked 2026-11-08; it still showed 12.70.2 and 13.39.0) and says patches were checked 2026-10-28 to 2026-11-08, and the install appendix names the Packagist release in use (0.1.7, was 0.1.3).
- Added: an optional `minimum_patch` per PHP line in policy.json, read by `Policy::minimumPatch()` and checked by `bin/validate-policy.php`; no values are set yet.
- Docs: BEST_PRACTICES practice 26 (debug off in production) is now Checked, held by PROCTOR main's `app-debug` and HELMET's boot warning, and practice 28 (staged rollout) is now Partially, since `proctor gate` 0.9.0 applies the policy's stage dates and ratchets against the baseline while no rule is staged yet. The front page follows: the tally, the chapter 4 and 5 bars, both clauses, and the runner note, which still said git.wayne.edu had none.
- Fixed: BEST_PRACTICES catches up with PROCTOR and its own policy. Practice 28 and backlog item 15 (now Done) say the policy's `gate` block carries stage dates and `proctor gate` (0.9.0) applies them; practices 26, 34 and 46 and backlog items 12, 16 and 28 name `app-debug`, `case-clash` and `mysql-minimum`, which they called unbuilt. No stamp moved in this change.
- Added: the handbook lint fails on a rule that names nothing holding it. Every rule that uses MUST, SHOULD or MAY carries "PROCTOR check: `<id>`", "Held by: ..." or "No check exists yet" (`HandbookLinter::untaggedRules()`, practice 29), and the 25 rules that had none are tagged. Fixed with them: the dependencies chapter no longer names `package-sources` and `internal-vendor-shadowing`, two PROCTOR checks that never shipped; the `APP_DEBUG` rules name PROCTOR main's `app-debug`; the every-OS chapter gains the `case-clash` rule; the databases chapter names `mysql-minimum`; and a test fails if an odd Node major is written into `policy.json`.
- Changed: CI pins the Preflight components to 0.4.0 (the proctor job clones the full history, so the override-approver check can read git blame).
- Changed: the code handbook names what Pinstripe enforces (presets from 0.1.4, the env rule, and the banned calls in Pinstripe 0.2.0 with their `pinstripe.banned.*` identifiers) instead of calling every rule Planned.
- Docs: BEST_PRACTICES.md practices 41 (front-end install options, now Partially: Squire's release install and the npm cooldown are built) and 45 (CI host, now Documented: the instances run GitLab 19.5.1 CE) carry their true status.
- Added: `rules.override_self_approval` (`warn`; `warn` or `fail`) in the policy and its schema, `Policy::overrideSelfApproval()` in the reader (`warn` when the key is absent), and the overrides chapter says an override is approved by someone who did not write it, with the merge request as the control and PROCTOR's `override-approver` check as the tripwire.
- Changed: the deploy layer runs Squire's kit 0.7.1 (was 0.6.0): `.squire/php.ini` no longer sets the deprecated `session.sid_*` lines, web requests get a `disable_functions` list and Apache hardening (`.squire/php-web.ini`, `.squire/apache-hardening.conf`), and opcache gets production settings with `SQUIRE_OPCACHE_VALIDATE` as the one switch.
- Docs: BEST_PRACTICES and the handbook name the Preflight release in use (0.3.1, was 0.2.0 or 0.3.0 in six places) and HELMET 1.0 for the CORP default.
- Changed: the front page deploy layer requires HELMET ^1.0 (lock at 1.0.1, was 0.4.0), like the rest of the stack; its shared front controller already runs on HELMET 1.0 in Squire, Sourdough and Pinstripe.
- Local a11y scripts now run Preflight's checker (vendored in tools/a11y/check.mjs at the same tag as CI), checking every page in light and dark at 320 and 1280 px.
- Added: CI runs Preflight's a11y component (0.3.1) on site/, every page in light and dark at 320 and 1280 px with the WCAG 1.4.10 reflow check, blocking.
- Changed: CI pins the Preflight components to 0.3.1 (fixed cache keys, and caches saved even when a job fails; D-072).
- Changed: CI saves its Composer and npm caches even when a job fails, so a retry after a dropped download fetches only what is missing (D-072).
- Changed: CI caches Composer and npm downloads under a fixed key, so a lock change downloads only what changed (D-072).
- Added: a `gate` block in the policy (`default_stage`, per-check `stages` with dates; ships empty) and `Policy::gateStage()`, so PROCTOR's gate can stage a rule as report, warn or block (ADR-0006 item 4, D-071).
- Added: `Policy::overrideMaxDays()` reads `rules.override_max_days` (90 when absent; anything but a positive integer throws), so PROCTOR's exported reader can enforce the override cap.
- Added: `rules.override_max_days` (90) in the policy and its schema, and the overrides chapter says an override may run at most that long.
- Fixed: the docs menu closes with Escape and hands focus back to its button (docs kit synced from Squire).
- Fixed: the docs kit's copy button no longer covers the first line of code when it says Copied or Failed: over the code it keeps its resting width and shows a check or a cross when the word does not fit (docs kit synced from Squire).
- Changed: the deploy layer requires PROCTOR ^0.8 (locked 0.8.0).
- Changed: the GitLab pipeline pins every Preflight component to 0.3.0 (was 0.2.0). From 0.3.0 each component adds the Dependency Proxy prefix itself (`image_prefix`), so the `php-test`, `composer-audit` and `proctor` `image:` inputs are plain image names with the same tags and digests; CREED's own jobs keep the prefix. The GitHub workflow stays on 0.1.4. Best practices 23 and 42, the intro, the front page's clause 3.6 and the handbook's accessibility, code and secrets chapters name 0.3.0, and practice 23 and clause 3.6 say PROCTOR main's `preflight-pinned` accepts a full release tag as well as a commit SHA.
- Changed: the handbook catches up with two more decisions. The databases chapter's grace period says PROCTOR's `mysql-eol` warns and does not fail until Citadel offers a supported MySQL (D-053), and the runtime and headers chapter says the Cross-Origin-Resource-Policy default is settled as opt-in (HELMET 1.0.0 sends no header until the app sets one), so it leaves "Not decided here" and the front page's erratum E-7 keeps only the CSP report endpoints.
- Changed: the handbook catches up with three recorded decisions. The auth chapter states how the gateway's keys reach apps (one key set file with the current and the next key, read through SESAME's `gateway.jwks_file`, carried by Playbook) and how often they rotate (every 12 months, a retired key kept 5 minutes), says the `saml` driver is built on `onelogin/php-saml`, and takes the idle limits from `policy.json`'s `sessions` block (SESAME 120 minutes idle, 720 in all) instead of saying the stack sets none. The runtime and headers chapter gains a Metrics section (Prometheus format, off by default, the token never committed, the `sqlite` store on Citadel for now). The front page's erratum E-7 keeps only what is still open (the Cross-Origin-Resource-Policy default and the CSP report endpoints), the new E-8 shows the rest as settled, and backlog item 41 is done.
- Changed: every best-practice stamp, count and named file was re-checked against this tree, PROCTOR main, Preflight 0.2.0, HELMET and Rollcall on 2026-11-08. Practice 8 moves to Checked (the policy robot's first refresh landed on main), 53 to Checked (Preflight's `a11y` component), and 17, 23 and 34 to Partially (PROCTOR's `mysql-eol`, `preflight-pinned` and `crlf-deploy-script`). The tally is now Enforced 7, Checked 16, Partially 11, Documented 20, Not yet 7. Fixed with them: the Preflight pin (0.2.0, three components, at a tag), Preflight's `secret-detection` and `a11y` components where the text said none existed (practices 24, 41, 53, 55 and the handbook's secrets, accessibility and code chapters), the instance runner that is now in place (practice 36), and ten backlog items that had moved (seven done, three partly done). The front page's errata foot counts 42 backlog items (was 37), E-4 and E-5 show as settled, and a test now keeps the backlog count in step.
- Changed: the policy robot's docs (handbook versions chapter, patch refresh guide, proof page, practice 7) say it pushes a green refresh to main and opens a merge request only when its gate is red.
- Added: a test keeps public pages free of app counts (D-063): proof results stay on the private proof site, and public copy uses percentages and trends.
- Changed: the policy robot runs `composer ci` on the refreshed data in its own job and, when that passes, pushes the refresh straight to main with the CI job token (no merge request to merge by hand); a red gate pushes `auto/policy-refresh` as a merge request for review instead. The bot token is now only for the alert issues.
- Added: `policy.json` records session lifetimes (`sessions.sesame`: idle 120 and absolute 720 minutes; `sessions.gateway`: idle 3600 and session 28800 seconds).
- Docs: the handbook and two command descriptions write Rollcall and Squire as words, not in capitals.
- Fixed: the pipeline's PROCTOR jobs no longer pass `--policy`, which PROCTOR 0.7 refuses in CI; PROCTOR checks against the CREED policy it bundles.
- Changed: the GitLab pipeline pins the Preflight components to 0.2.0 (was 0.1.4).
- Changed: the front page's deploy layer (`deploy/`) runs Squire's kit 0.6.0 (was 0.5.0): `scripts/release.sh` asks PROCTOR's deploy gate for a go or no-go on each release (a report, not a stop, unless `SQUIRE_PROCTOR=enforce`), and `.env.squire.example` lists the new setting. The layer pins HELMET `^0.4` (locked 0.4.0).
- Fixed: the front page's authorities table says Sourdough starts all five app shapes, from raw PHP to Inertia and Vue; it no longer says raw PHP only.
- Changed: the front-page deploy layer pins PROCTOR ^0.7 (lock: PROCTOR 0.7.0, was 0.4.0).
- Changed: CI caches Composer downloads per lock file (`.composer-cache`, keyed on `composer.lock` and `deploy/composer.lock`), so a pipeline stops fetching every package from Packagist on every run. Images already come through the Dependency Proxy.

## 0.1.7 (2026-11-07)

- Changed: the front page's deploy layer (`deploy/`) runs Squire's kit 0.5.0 (was 0.3.4): `oracle-check.php` arrives, `scripts/release.sh` and `scripts/parity.ps1` take the new templates, and the two kit files Renovate had edited (`docker-compose.squire.yml`, `.squire/base-fallback.Dockerfile`, which it had moved to PHP 8.5) are Squire's template again, so `squire init --check` passes. The shared Renovate preset leaves kit files alone now. `site/assets/stack-env.js` takes the stack's one copy, with bindingless catch blocks.
- Changed: The canonical repository is git.wayne.edu (ADR-0021); docs, links and package metadata no longer point at the archived copy.
- Changed: practices 16, 25 and 43 move to Checked, and 59 moves from Not yet to Partially, held by five new checks on PROCTOR main: `node-eol` (the Node line an app pins), `env-outside-config`, `app-key` (a committed `.env` or `APP_KEY`, and the cookie session driver), `served-folder` and `world-writable`. Practices 24 and 55 move from Documented to Partially for the same checks. The tally is now Enforced 7, Checked 14, Partially 9, Documented 22, Not yet 9; the front page's chapter bars and clauses 2.6 and 4.1, the backlog, and the handbook's versions, code, secrets and production chapters name the checks, and the secrets chapter gains an `APP_KEY` rule (rotate a leaked key, no cookie sessions).
- Fixed: the front page's citation links (the clause numbers beside each stack part in the authorities table) are at least 24 px wide and tall, meeting the WCAG 2.5.8 target size at 320 px in light and dark.
- Changed: Practices 14, 15 and 21 move to Checked: PROCTOR's laravel-php, laravel-eol and composer-audit abandoned checks enforce them.
- Changed: the handbook walk reaches the last five chapters (code, runtime-and-headers, secrets, production, deploy-gate): every MUST and SHOULD rule now names its point, a PROCTOR check ID, a measuring command, or the plain words "no check exists yet"; practices 29 and 32 record the completed walk and what remains, and the site's handbook pages and search index are regenerated.
- Changed: practice 39 is stamped Checked: PROCTOR's `composer-version` check fails a Composer below the higher of its CVE floors and CREED's policy minimum (`tools.composer.minimum`, 2.8.0), and the best-practices intro now names the Preflight 0.1.4 pin CI runs; the front page's tally and chapter 7 bar follow.
- Changed: nine stale stamps re-checked against the tree (2026-11-06): practices 14, 39, 44 and 46 move to Partially, 24, 42 and 49 to Documented, 51 to Enforced, and 50 stays Partially with its pipeline fact corrected; the front page's tally, chapter bars and section 4.1 clause follow, its Docker quickstart pins composer:2.10.3 like the README, and two cross-references plus four backlog lines that contradicted the new record are fixed.
- Added: a site accessibility gate (axe-core in Playwright, WCAG 2.2 AA, run in Docker): `scripts/a11y.sh` on Linux and macOS, `scripts/a11y.ps1` on Windows; it checks the front page, every docs page and every handbook page in light and dark at 360 and 1280 px.
- Added: the abandoned-package rule (`rules.abandoned_packages`: ignore, report or fail, `fail` in the bundled policy) to the policy, schema and reader, with the handbook decision next to the audit rule.
- Fixed: the refresh command's tests use a frozen policy snapshot, so the policy robot's refresh merge requests no longer fail them.
- Fixed: the front page's contents and key now tell the same story as the tally. Every chapter's stamp bar is recounted from BEST_PRACTICES.md, chapter 11 (WSU developer standards) has its row, the key explains all five stamps, and the new Partially stamp has its own ink (moss, between Checked's ochre and Documented's slate), a half-dashed frame and hatched bars. §4.3 is stamped Documented as BEST_PRACTICES.md has it, and the chapter 4 and 7 introductions say so. BEST_PRACTICES.md's own key lists Partially.
- Added: `FrontPageTallyTest` fails `composer ci` when the front page's tally, contents heading, chapter bars, clause ranges, key or reprinted clause stamps drift from BEST_PRACTICES.md.
- Fixed: the front page tally matches BEST_PRACTICES.md again: eleven chapters, 61 practices, and the stamps recounted (Enforced 6, Checked 7, Partially 4, Documented 21, Not yet 23); the README screenshot alt text states no counts.
- Fixed: the policy robot's nothing-staged line prints a real newline instead of a literal backslash-n, and the refresher's exit 4 comment says what the robot really does: it commits whatever else the run wrote (often nothing) and pushes the merge request without auto-merge.
- Changed: the docs' dark mode is the code book read after hours (warm graphite stock, cream type, a pale tint of the green ink for links, gold foil for the title rule, the current page and focus) instead of a green wallpaper; every kit dark token is set by the theme. The cover's gold ribbon marks the page you are reading and each callout's stamp is pressed as it scrolls in (motion only under prefers-reduced-motion: no-preference); stamp frames wear the front page's ink texture; wide tables shade the side that scrolls.
- Fixed: the docs and README describe the policy robot as it runs: the Monday schedule, the four outcomes, the merge request (title, label, auto-merge only after exit 3, force-pushed branch), the auto-alert issues, how to review a robot merge request, and the setup. Support dates are no longer described as hand-edited only, refresher exit 4 no longer says nothing is committed, and the composer ci lists name every step.
- Fixed: docs name `waynestate/creed` 0.1.6 as the Packagist version, list all seven GitLab variables the robot reads, and say where each CI job runs on which PHP versions.
- Security: the front-page deploy layer moves to Symfony 7.4.23 (symfony/http-foundation and symfony/yaml advisories, including CVE-2026-118514).
- Fixed: the front page no longer scrolls sideways on phones or between 861 and 941px. On phones the running head sets like the docs (name over menu, two lines of three links, not sticky); the menu now hides Errata as intended instead of Inspect; the title-page book leaves room for its tabs in a narrow column.
- Added: per-Laravel-line `requires` (PHP range, MySQL and MariaDB minimums) in the policy, schema and reader.
- Added: `images.docker` for PHP 8.3 to 8.5 in the policy, and a base-image rebuild rule in the versions chapter.
- Changed: the docs site wears CREED's header, main menu, palette and fonts (docs/_header.html, docs/theme/creed.css and a theme key in docs/docs.json), light and dark, with callouts as stamped notes.
- Changed: README commands use the pinned Composer image.
- Added: decisions recorded: a 3 day Composer cooldown once Composer 2.11 is in the base images, even Node majors only, strict schema with tolerant readers, schema version 2 deferred.
- Added: a docs site (site/docs/) built by the shared docs builder from docs/, checked in composer ci.
- Changed: the front-page deploy layer pins HELMET ^0.3, PROCTOR ^0.4 and CREED ^0.1 (lock: HELMET 0.3.0, PROCTOR 0.4.0, CREED 0.1.6).
- Changed: CI pins Preflight 0.1.4 (GitLab component includes and the GitHub reusable workflow at its tag commit); the deploy layer sets minimum-stability to stable.
- Added: handbook chapter Runtime and headers (HELMET's headers, proxy trust, debug off in production).
- Added: handbook chapter Accessibility (WCAG 2.2 AA as the target, an automated check, the open Title II question).

## 0.1.6 (2026-11-03)

- Added: a policy-bot CI job (weekly schedule with CREED_JOB=policy-bot, or run by hand) that runs bin/policy-bot.php run with CREED_BOT_TOKEN; without the token it skips green. The check-only refresh-patches job now skips that schedule.
- Changed: docs and package metadata name the previous server as the canonical repository, with git.wayne.edu and GitHub as read-only mirrors, until git.wayne.edu has CI runners.

## 0.1.5 (2026-11-03)

- Changed: WSU developer standards rules updated with the owners' answers (source home, catalog, change control, crawling).
- Changed: CI pulls its Docker Hub images through the GitLab Dependency Proxy (the group's CI_DEPENDENCY_PROXY_GROUP_IMAGE_PREFIX), so pipelines no longer hit Docker Hub's anonymous pull limit.
- Added: a `wayneui-copies` CI job (strict WayneUI copies gate).
- Changed: the scheduled refresh job only checks until a bot token is set; README and CI comments say so.
- Removed: the unused `composer/semver` dependency.
- Added: handbook rules name the PROCTOR check that enforces them.
- Fixed: BEST_PRACTICES statements match the tree.
- Added: handbook note on MySQL lines and auth plugin.
- Added: a test pins that an older reader accepts a newer policy file.
- Fixed: BEST_PRACTICES gap list matches the schema and tests.
- Added: handbook chapters Secrets and Production, from the WSU developer standards (2024).
- Added: WSU developer standards (2024) rules in the Code, Auth, Databases, Dependencies and CI chapters.
- Added: BEST_PRACTICES section 11 (practices 55 to 61) from the WSU developer standards (2024).

## 0.1.4 (2026-10-30)

- Fixed: the bot's GitLab HTTP client failed on every API call (`stream_context_create` options were not under the `http` wrapper, a ValueError on current PHP). It now works, and reads response headers from the stream's metadata, so PHP 8.5 shows no deprecation. Found by Booster's hop-data robot, which uses this client.
- Changed: the deploy layer's Squire kit is refreshed to 0.3.3 (release options can now live in ./.env.squire).
- Changed: the deploy layer's Squire kit is refreshed to 0.3.4 (the local .env.squire file is now git-ignored).

## 0.1.3 (2026-10-29)

- Changed: the proof page moves to a private site that needs a Wayne State sign-in.
- Changed: project names written as words except acronyms.
- Changed: README images show the current site and policy.
- Changed: README names which tools carry the reader copy; the auth chapter lists the `oidc` driver.
- Changed: the agent-ready kit is Squire 0.3.0's, so generated labels read "Squire's agent-ready kit".

- `bin/policy-bot.php run`: a real (non dry-run) run now commits the data
  allowlist on `auto/policy-refresh` and force-pushes it with GitLab merge
  request push options (create, target, remove source branch, label
  `auto-data`, title; `merge_request.auto_merge` on exit 3 only). The push
  URL comes from the CI_SERVER_* variables and CREED_BOT_TOKEN; missing
  variables stop the run with exit 1 naming them, and every printed line
  masks the token as `[masked]`. After an exit 0, a refresh whose
  `refreshed_on` is 7 or more days old runs the refresher again with
  `--touch` and treats that result like a normal run.

- `bin/policy-bot.php run`: after a handled real run the robot now keeps its
  GitLab alert issues in line with the report, one open issue per alert key
  (`held:<component>:<line>:<field>`, `refused:<component>:<line>:<field>`,
  `disagreement:<component>:<line>:<field>` while policy sides with neither
  source, and `upcoming-eol:<component>:<line>` within 60 days of
  `security_until`), each labelled `auto-alert` and titled `[auto-alert]
  <key>`. A key that is still present gets a note on its existing issue; a
  key that is gone is closed with a "Cleared on <date>." note. The client is
  built from CI_API_V4_URL, CI_PROJECT_ID and CREED_BOT_TOKEN; an incomplete
  environment stops the run with exit 1 naming the missing variables. A dry
  run prints the issues it would open and never calls the API.
- New `src/Bot/GitLabClient.php`: a small GitLab API client (list open
  issues, create an issue, add a note, close an issue) over an injectable
  `HttpTransport`, shipped with a dependency-free PHP streams transport
  (`GitLabClient::streamTransport`). The token rides only in the
  `PRIVATE-TOKEN` header, never in a URL, and every error it throws is
  masked, so a failed call can never print the token.
- Fixed: stale capability claims in the site and docs.

## 0.1.2 (2026-10-29)

- `bin/refresh-policy.php`: a released version that loosens a constraint now exits 3 (changes written) with an alert in the report, instead of exit 4.

- Fixed: a version of a known component that is older than the oldest listed
  line (PHP 5.x to 8.0, Laravel 5 to 8, Inertia 0.x) is now `Eol`, with the
  reason `older than the oldest listed line (8.1)` from the new
  `belowOldestLineReason($component, $version)`, instead of being refused as
  an unknown version. Unlisted components and version strings that do not
  parse are still refused, and a version above every listed line is still
  `Active`.

## 0.1.1 (2026-10-29)

- `bin/refresh-policy.php` keeps every support date, patch and new line in the
  policy tied to a canonical source (php.net, the Node.js release schedule,
  endoflife.date, Packagist, npm). Changes are classed tighten, neutral,
  loosen-warning or loosen-fail; a later security date is held until two
  sources agree or 14 days pass; nothing is ever removed. Provenance lives in
  the new `policy/sources.json` (schema and validation included), and the policy
  gains an optional `refreshed_on` date. `refresh-patches.php` keeps working.
- PHPStan now includes Pinstripe's raw preset
  (`vendor/waynestate/pinstripe/phpstan/raw.neon`) instead of carrying a hand
  copy; `phpstan.neon` keeps only this repo's own paths and phpVersion.
  `waynestate/pinstripe` joins require-dev (dev-main until 0.1.0 is tagged)
  and `phpstan/extension-installer` is allowed so the preset's deprecation
  rules load. The suit is off the rack now.
- `handbook/dependencies.md` gains a "Private packages" section: internal-only
  packages install from one GitLab registry per ecosystem, credentials stay
  out of repository URLs and lock files, builds use read-only deploy tokens,
  the private Composer entry is canonical, released versions never move, and
  public code goes to Packagist or npm. PROCTOR checks and the PREFLIGHT
  publish job enforce the rules. One standard, no cover versions.
- Policy lines may be marked `"current": true`: Active on every date, with no
  `security_until`. The schema rejects a current line that also carries a
  `security_until`, and a line that carries neither.
- `stateOf()` resolves a version to its policy line before judging it. A
  version that sorts above every listed line is `Active` (current versions
  are never refused), while a version between listed lines still throws.
- New reader method `isAheadOfPolicy($component, $version)`.
- `line()` reports a fifth field, `current` (true or null).
- The bundled policy lists Vue 3 and Inertia 2 as current lines.
- `bin/refresh-patches.php` reads the endoflife.date Vue feed and proposes new
  Vue lines (a current line, or EOL dates) alongside the patch refresh.
- The README's reader example is now a test: `tests/ReadmeTest.php` runs every
  ```php block that uses the reader against the bundled policy and asserts the
  values printed beside it. A snippet that cannot run as-is is skipped with a
  `<!-- readme-test: skip -->` comment.
- The handbook is now linted for RFC 2119 capitalization. `src/HandbookLinter.php`
  and `bin/lint-handbook.php` flag lowercase `must`, `must not`, `should`,
  `should not` and `may` in any chapter that declares RFC 2119, ignoring code
  spans and blocks; a same-line `<!-- lint: allow -->` excuses a deliberate
  plain-English use. `composer ci` runs the lint as `lint-handbook`.
- Every handbook chapter now declares RFC 2119 and uses capital keywords;
  `handbook/databases.md` gains a "Grace period" section spelling out the 90-day
  `eol_grace_days` window (`Security` on `security_until`, `Eol` for the window,
  `EolGraceExpired` after, no override).

## 0.1.0 (2026-10-27)

- First tagged release.
